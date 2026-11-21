<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreIntakeReportRequest;
use App\Http\Requests\Api\UploadUrlRequest;
use App\Jobs\ProcessIncomingReport;
use App\Models\Report;
use App\Services\SpamGuard;
use App\Support\IntakeStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Queued report intake for devices on bad connections:
 *   GET  /api/upload-url          presigned R2 URL, the device uploads the photo straight to storage
 *   POST /api/reports             validate, claim the idempotency key, queue, answer 202
 *   GET  /api/reports/{key}       poll: queued | done (with reference code) | failed (with reason)
 */
class ReportIntakeController extends Controller
{
    public function uploadUrl(UploadUrlRequest $request): JsonResponse
    {
        $extension = UploadUrlRequest::TYPES[$request->validated('content_type')];
        $key = 'incoming/'.now()->format('Y-m-d').'/'.Str::ulid().'.'.$extension;
        $expires = now()->addMinutes((int) config('reports.intake.upload_url_minutes', 10));

        try {
            $signed = Storage::disk(config('reports.intake.staging_disk'))->temporaryUploadUrl(
                $key,
                $expires,
                ['ContentType' => $request->validated('content_type')],
            );
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'Photo upload is unavailable right now. Please try again shortly.'], 503);
        }

        return response()->json([
            'photo_key' => $key,            // send this back in POST /api/reports → photo_keys[]
            'method' => 'PUT',
            'upload_url' => $signed['url'],
            'headers' => $signed['headers'] + ['Content-Type' => $request->validated('content_type')],
            'expires_at' => $expires->toIso8601String(),
        ]);
    }

    public function store(StoreIntakeReportRequest $request, SpamGuard $spamGuard): JsonResponse
    {
        $data = $request->validated();
        $key = $data['idempotency_key'];

        // Retry of a report we already saved (claim expired from the cache): answer from the database.
        $saved = Report::where('idempotency_key', $key)->value('reference_code');
        if ($saved !== null) {
            return response()->json(['status' => IntakeStatus::DONE, 'reference' => $saved], 200);
        }

        // Spam check on the sender's recent reports, before anything is queued.
        $spam = $spamGuard->assess($request->ip(), $data['phone'] ?? null, null, $data['description'], $request->input('website'));
        if ($spam['blocked']) {
            return response()->json(['message' => $spam['message']], 429)
                ->header('Retry-After', (string) max(1, $spam['retry_after']));
        }

        // The first try gave up ("Please send it again"): let the same key queue a fresh attempt.
        if ((IntakeStatus::get($key)['status'] ?? null) === IntakeStatus::FAILED) {
            IntakeStatus::release($key);
        }

        // Retry while the first copy is queued or running: same answer, no second job.
        if (! IntakeStatus::claim($key)) {
            return response()->json(IntakeStatus::get($key) ?? ['status' => IntakeStatus::QUEUED], 202);
        }

        try {
            ProcessIncomingReport::dispatch($data + ['submitted_ip' => $request->ip()])
                ->onQueue(config('reports.intake.queue'));
        } catch (Throwable $e) {
            // Queue (Redis) unreachable: free the claim so the device's retry is accepted later.
            IntakeStatus::release($key);
            report($e);

            return response()->json(['message' => 'We could not accept your report right now. Please try again shortly.'], 503)
                ->header('Retry-After', '30');
        }

        return response()->json([
            'status' => IntakeStatus::QUEUED,
            'idempotency_key' => $key,
            'status_url' => route('api.reports.status', $key),
        ], 202);
    }

    public function status(string $idempotencyKey): JsonResponse
    {
        $state = IntakeStatus::get($idempotencyKey);
        if ($state === null) {
            $reference = Report::where('idempotency_key', $idempotencyKey)->value('reference_code');
            abort_if($reference === null, 404);
            $state = ['status' => IntakeStatus::DONE, 'reference' => $reference];
        }

        return response()->json($state);
    }
}
