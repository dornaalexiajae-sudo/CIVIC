<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Services\AiImageChecker;
use App\Services\BarangayLocator;
use App\Services\DuplicateReportFinder;
use App\Services\PanaboLocationChecker;
use App\Services\PhotoLocationMatcher;
use App\Services\SpamGuard;
use App\Support\BisayaDictionary;
use App\Support\PhotoStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReportController extends Controller
{
    /** Random id kept in the resident's browser so the spam guard can tell one device from another. */
    public const DEVICE_COOKIE = 'cp_device';

    public const PHOTO_OUTSIDE_MESSAGE = 'This photo was taken outside Panabo City, so the report was not saved. Take the photo at the hazard.';

    public const AI_PHOTO_MESSAGE = 'This photo looks AI-generated or edited. Please upload a real photo you took of the hazard.';

    /**
     * Show the report submission form view.
     */
    public function create(): View
    {
        return view('report');
    }

    /**
     * GET /track/{reference}: short shareable link, opens the tracker page for that code.
     */
    /** GET /report/sent/{reference}: the confirmation page residents land on after sending. */
    public function sent(string $reference): View
    {
        $report = Report::where('reference_code', strtoupper($reference))->firstOrFail();

        return view('report-sent', [
            'reference' => $report->reference_code,
            'categoryLabel' => $report->category_name,
            'statusLabel' => $report->public_status_label,
            // Signed-in resident looking at their own report: offer a link to My reports.
            'ownReport' => $report->user_id !== null && $report->user_id === auth()->id(),
        ]);
    }

    public function track(string $reference): RedirectResponse
    {
        return redirect()->route('track.page', ['code' => strtoupper($reference)]);
    }

    public function store(StoreReportRequest $request, PanaboLocationChecker $locationChecker, DuplicateReportFinder $duplicates, AiImageChecker $aiImageChecker, SpamGuard $spamGuard, PhotoLocationMatcher $photoLocation, BarangayLocator $barangayLocator): JsonResponse
    {
        $data = $request->validated();

        // Read the description (Bisaya, Filipino or English): "Other" reports that name a known hazard
        // are filed under it, and words like "nasamdan" (injured) raise the priority.
        $understood = BisayaDictionary::understand($data['category'], $data['description']);
        $data['category'] = $understood['category'];

        // Signed-in resident: link the report to their account and fill blank contact fields.
        $resident = $request->user()?->isResident() && $request->user()->is_active ? $request->user() : null;
        if ($resident) {
            $data['full_name'] = ($data['full_name'] ?? null) ?: $resident->name;
            $data['phone'] = ($data['phone'] ?? null) ?: $resident->phone;
        }

        // The photo decides where the hazard is: a pin that is not where the photo was taken is disregarded,
        // and the barangay and place name follow the photo's location.
        $match = $photoLocation->reconcile(
            (float) $data['latitude'], (float) $data['longitude'],
            isset($data['photo_latitude']) ? (float) $data['photo_latitude'] : null,
            isset($data['photo_longitude']) ? (float) $data['photo_longitude'] : null,
        );
        if ($match['overridden']) {
            if (! $locationChecker->check($match['latitude'], $match['longitude'])['inside']) {
                throw ValidationException::withMessages(['photo' => self::PHOTO_OUTSIDE_MESSAGE]);
            }
            $data['latitude'] = $match['latitude'];
            $data['longitude'] = $match['longitude'];

            $place = $barangayLocator->locate($match['latitude'], $match['longitude']);
            $data['barangay'] = $place['barangay'] ?? $data['barangay'];
            $data['location_details'] = $place['details'] ?? $data['location_details'] ?? null;
        }

        // Same resident, same hazard, same spot, still open: point them to the ticket they already have.
        $existing = $duplicates->findFromSameReporter(
            $data['category'], (float) $data['latitude'], (float) $data['longitude'], $request->ip(), $data['phone'] ?? null
        );
        if ($existing) {
            return response()->json([
                'message' => "You already reported this. Track it with code {$existing->reference_code}.",
                'reference' => $existing->reference_code,
                'track_url' => route('track.page', ['code' => $existing->reference_code]),
                'duplicate' => true,
            ], 409);
        }

        // Spam check on the sender's recent reports (too fast, bursts, copy-pasted text, bots).
        // The device is the browser's "cp_device" cookie; a first visit has none and is given one when saved.
        $cookieId = $request->cookie(self::DEVICE_COOKIE);
        $deviceId = is_string($cookieId) && Str::isUuid($cookieId) ? $cookieId : null;

        $spam = $spamGuard->assess($request->ip(), $data['phone'] ?? null, $resident?->id, $data['description'], $request->input('website'), $deviceId);
        if ($spam['blocked']) {
            return response()->json(['message' => $spam['message']], 429)
                ->header('Retry-After', (string) max(1, $spam['retry_after']));
        }

        // Second check: boundary polygon and, when config('panabo.verify_with_osm') is on,
        // an OpenStreetMap lookup (fails open if the service is unreachable).
        $location = $locationChecker->check((float) $data['latitude'], (float) $data['longitude']);
        if (! $location['inside']) {
            throw ValidationException::withMessages(['latitude' => StoreReportRequest::OUTSIDE_MESSAGE]);
        }

        // AI-generated photo check (Sightengine) on every photo: refuse clear fakes, flag doubtful
        // ones for staff. The report keeps the highest score so one doubtful photo flags it.
        $extraPhotos = array_values((array) $request->file('photos', []));
        $highestScore = null;
        foreach (['photo' => $request->file('photo')] + $extraPhotos as $key => $file) {
            $photoCheck = $aiImageChecker->check($file);
            if ($photoCheck['status'] === 'ok' && $aiImageChecker->shouldReject($photoCheck['score'])) {
                throw ValidationException::withMessages([
                    $key === 'photo' ? 'photo' : "photos.{$key}" => self::AI_PHOTO_MESSAGE,
                ]);
            }
            if ($photoCheck['status'] === 'error' && config('reports.ai_check.fail_mode') === 'closed') {
                return response()->json(['message' => 'We could not check your photo right now. Please try again in a few minutes.'], 503);
            }
            if ($photoCheck['score'] !== null) {
                $highestScore = max($highestScore ?? 0.0, (float) $photoCheck['score']);
            }
        }

        // Another resident's open report of the same hazard nearby: save, but flag it for staff.
        $original = $duplicates->findPossibleOriginal($data['category'], (float) $data['latitude'], (float) $data['longitude']);

        $mainPhotoPath = PhotoStore::save($request->file('photo'), 'reports');
        $extraPhotoPaths = array_map(fn (UploadedFile $file) => PhotoStore::save($file, 'reports'), $extraPhotos);

        $report = Report::create([
            'user_id' => $resident?->id,
            'duplicate_of_id' => $original?->id,
            'category' => $data['category'],
            'status' => ReportStatus::Pending->value,
            'source' => 'resident',
            'priority' => $request->boolean('urgent') || $data['category'] === 'calamity' || $understood['urgent'] ? 'urgent' : 'normal',
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'barangay' => $data['barangay'] ?? null,
            'location_details' => $data['location_details'] ?? null,
            'landmark' => $data['landmark'] ?? null,
            'asset_tag' => $data['category'] === 'streetlight' ? ($data['asset_tag'] ?? null) : null,
            'description' => $data['description'],
            'photo_path' => $mainPhotoPath,
            'ai_confidence_score' => $highestScore,
            'is_ai_generated' => $highestScore !== null && $aiImageChecker->shouldFlag($highestScore),
            'reporter_name' => $data['full_name'] ?? null,
            'reporter_phone' => $data['phone'] ?? null,
            'sms_updates' => $request->boolean('sms_updates') && ! empty($data['phone']),
            'submitted_ip' => $request->ip(),
            'device_id' => $deviceId ??= (string) Str::uuid(),
        ]);
        Cookie::queue(self::DEVICE_COOKIE, $deviceId, 60 * 24 * 365);

        foreach ($extraPhotoPaths as $index => $path) {
            $report->photos()->create(['path' => $path, 'sort_order' => $index + 1]);
        }

        return response()->json([
            'reference' => $report->reference_code,
            'confirm_url' => route('reports.sent', $report->reference_code),
            'message' => 'Report submitted.',
        ], 201);
    }
}
