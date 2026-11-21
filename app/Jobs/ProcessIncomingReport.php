<?php

namespace App\Jobs;

use App\Enums\ReportStatus;
use App\Http\Controllers\ReportController;
use App\Http\Requests\Api\UploadUrlRequest;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Services\AiImageChecker;
use App\Services\DuplicateReportFinder;
use App\Services\PanaboLocationChecker;
use App\Support\BisayaDictionary;
use App\Support\IntakeStatus;
use App\Support\PhotoStore;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Turns a queued POST /api/reports into a saved Report.
 *
 * Photos are pulled from the R2 staging prefix, checked and re-encoded through PhotoStore (EXIF/GPS
 * stripped), then the report row is written. Safe to run twice for the same idempotency key.
 * Temporary trouble (database busy, R2 or Sightengine unreachable) is retried with growing delays;
 * a report that can never be saved (outside Panabo, not an image, clear AI fake) fails at once and
 * the reason is shown on GET /api/reports/{key}.
 *
 * The payload holds the reporter's phone, so the job is encrypted inside Redis.
 */
class ProcessIncomingReport implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    /** Attempts before the job is parked in failed_jobs. */
    public int $tries = 6;

    public int $timeout = 90;

    /**
     * @param  array<string, mixed>  $payload  validated StoreIntakeReportRequest data plus submitted_ip
     */
    public function __construct(public array $payload) {}

    /**
     * Seconds to wait before attempt 2, 3, 4...: 5s, 15s, 45s, 2m, 5m.
     *
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [5, 15, 45, 120, 300];
    }

    public function handle(PanaboLocationChecker $locationChecker, DuplicateReportFinder $duplicates, AiImageChecker $aiImageChecker): void
    {
        $data = $this->payload;
        $key = $data['idempotency_key'];

        // Already saved (this job was redelivered after a crash): just make the status say so.
        if ($existing = Report::where('idempotency_key', $key)->value('reference_code')) {
            IntakeStatus::done($key, $existing);

            return;
        }

        $tempFiles = [];
        $storedPaths = [];

        try {
            if (! $locationChecker->check((float) $data['latitude'], (float) $data['longitude'])['inside']) {
                throw ValidationException::withMessages(['latitude' => StoreReportRequest::OUTSIDE_MESSAGE]);
            }

            $uploads = [];
            foreach ($data['photo_keys'] as $photoKey) {
                $tempFiles[] = $path = $this->downloadToTempFile($photoKey);
                $uploads[] = new UploadedFile($path, basename($photoKey), null, null, true);
            }

            $highestScore = null;
            foreach ($uploads as $upload) {
                $check = $aiImageChecker->check($upload);
                if ($check['status'] === 'ok' && $aiImageChecker->shouldReject($check['score'])) {
                    throw ValidationException::withMessages(['photo' => ReportController::AI_PHOTO_MESSAGE]);
                }
                if ($check['status'] === 'error' && config('reports.ai_check.fail_mode') === 'closed') {
                    throw new RuntimeException('AI photo check unavailable; will retry.');
                }
                if ($check['score'] !== null) {
                    $highestScore = max($highestScore ?? 0.0, (float) $check['score']);
                }
            }

            // Same reading of the description as ReportController::store().
            $understood = BisayaDictionary::understand($data['category'], $data['description']);
            $data['category'] = $understood['category'];

            $original = $duplicates->findPossibleOriginal($data['category'], (float) $data['latitude'], (float) $data['longitude']);

            foreach ($uploads as $upload) {
                $storedPaths[] = PhotoStore::save($upload, 'reports');
            }

            $report = new Report([
                'duplicate_of_id' => $original?->id,
                'category' => $data['category'],
                'status' => ReportStatus::Pending->value,
                'source' => 'resident',
                'priority' => ! empty($data['urgent']) || $data['category'] === 'calamity' || $understood['urgent'] ? 'urgent' : 'normal',
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'barangay' => $data['barangay'] ?? null,
                'location_details' => $data['location_details'] ?? null,
                'landmark' => $data['landmark'] ?? null,
                'asset_tag' => $data['category'] === 'streetlight' ? ($data['asset_tag'] ?? null) : null,
                'description' => $data['description'],
                'photo_path' => $storedPaths[0],
                'ai_confidence_score' => $highestScore,
                'is_ai_generated' => $highestScore !== null && $aiImageChecker->shouldFlag($highestScore),
                'reporter_name' => $data['full_name'] ?? null,
                'reporter_phone' => $data['phone'] ?? null,
                'sms_updates' => ! empty($data['sms_updates']) && ! empty($data['phone']),
                'submitted_ip' => $data['submitted_ip'] ?? null,
            ]);
            $report->idempotency_key = $key; // not mass-assignable on purpose

            try {
                // One transaction: a failure while adding extra photos must not leave a saved report
                // whose photos were just deleted (the retry would then report it as done).
                DB::transaction(function () use ($report, $storedPaths) {
                    $report->save();

                    foreach (array_slice($storedPaths, 1) as $index => $path) {
                        $report->photos()->create(['path' => $path, 'sort_order' => $index + 1]);
                    }
                });
            } catch (UniqueConstraintViolationException) {
                // A parallel worker saved the same key first: drop our copy of the photos and report theirs.
                array_map([PhotoStore::class, 'delete'], $storedPaths);
                IntakeStatus::done($key, (string) Report::where('idempotency_key', $key)->value('reference_code'));
                $this->deleteStaged();

                return;
            }
        } catch (ValidationException $e) {
            // Can never succeed (outside Panabo, not an image, too big, clear AI fake): no retries.
            array_map([PhotoStore::class, 'delete'], $storedPaths);
            $this->failed($e);
            $this->fail($e);

            return;
        } catch (Throwable $e) {
            // Database busy or storage down: remove what this attempt stored so the retry starts clean.
            array_map([PhotoStore::class, 'delete'], $storedPaths);

            throw $e;
        } finally {
            array_map('unlink', array_filter($tempFiles, 'is_file'));
        }

        IntakeStatus::done($key, $report->reference_code);
        $this->deleteStaged();
    }

    /** Called by the queue after the last retry, or right after fail(). */
    public function failed(?Throwable $exception): void
    {
        $message = $exception instanceof ValidationException
            ? (string) collect($exception->errors())->flatten()->first()
            : 'We could not save this report. Please send it again.';

        IntakeStatus::failed($this->payload['idempotency_key'], $message);
    }

    /**
     * Copies one staged object into a temp file, refusing anything over the size cap.
     * A missing object is retried: the device may still be finishing its upload.
     */
    private function downloadToTempFile(string $photoKey): string
    {
        $disk = Storage::disk(config('reports.intake.staging_disk'));
        $stream = $disk->readStream($photoKey);
        if (! is_resource($stream)) {
            throw new RuntimeException("Staged photo {$photoKey} is not there yet.");
        }

        $path = tempnam(sys_get_temp_dir(), 'intake');
        $target = fopen($path, 'wb');
        $copied = stream_copy_to_stream($stream, $target, UploadUrlRequest::MAX_BYTES + 1);
        fclose($target);
        fclose($stream);

        if ($copied > UploadUrlRequest::MAX_BYTES) {
            unlink($path);

            throw ValidationException::withMessages(['photo' => 'The photo must be 10 MB or smaller.']);
        }

        return $path;
    }

    private function deleteStaged(): void
    {
        try {
            Storage::disk(config('reports.intake.staging_disk'))->delete($this->payload['photo_keys']);
        } catch (Throwable $e) {
            report($e); // the R2 lifecycle rule on incoming/ removes leftovers
        }
    }
}
