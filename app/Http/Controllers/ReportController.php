<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Services\DuplicateReportFinder;
use App\Services\PanaboLocationChecker;
use App\Support\PhotoStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReportController extends Controller
{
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
            'categoryLabel' => $report->category_label,
            'statusLabel' => $report->public_status_label,
        ]);
    }

    public function track(string $reference): RedirectResponse
    {
        return redirect()->route('track.page', ['code' => strtoupper($reference)]);
    }

    public function store(StoreReportRequest $request, PanaboLocationChecker $locationChecker, DuplicateReportFinder $duplicates): JsonResponse
    {
        $data = $request->validated();

        // Signed-in resident: link the report to their account and fill blank contact fields.
        $resident = $request->user()?->isResident() && $request->user()->is_active ? $request->user() : null;
        if ($resident) {
            $data['full_name'] = ($data['full_name'] ?? null) ?: $resident->name;
            $data['phone'] = ($data['phone'] ?? null) ?: $resident->phone;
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

        // Second check: boundary polygon and, when config('panabo.verify_with_osm') is on,
        // an OpenStreetMap lookup (fails open if the service is unreachable).
        $location = $locationChecker->check((float) $data['latitude'], (float) $data['longitude']);
        if (! $location['inside']) {
            throw ValidationException::withMessages(['latitude' => StoreReportRequest::OUTSIDE_MESSAGE]);
        }

        // Another resident's open report of the same hazard nearby: save, but flag it for staff.
        $original = $duplicates->findPossibleOriginal($data['category'], (float) $data['latitude'], (float) $data['longitude']);

        $report = Report::create([
            'user_id' => $resident?->id,
            'duplicate_of_id' => $original?->id,
            'category' => $data['category'],
            'status' => ReportStatus::Pending->value,
            'source' => 'resident',
            'priority' => $request->boolean('urgent') || $data['category'] === 'calamity' ? 'urgent' : 'normal',
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'barangay' => $data['barangay'] ?? null,
            'location_details' => $data['location_details'] ?? null,
            'landmark' => $data['landmark'] ?? null,
            'asset_tag' => $data['category'] === 'streetlight' ? ($data['asset_tag'] ?? null) : null,
            'description' => $data['description'],
            'photo_path' => PhotoStore::save($request->file('photo'), 'reports'),
            'reporter_name' => $data['full_name'] ?? null,
            'reporter_phone' => $data['phone'] ?? null,
            'sms_updates' => $request->boolean('sms_updates') && ! empty($data['phone']),
            'submitted_ip' => $request->ip(),
        ]);

        return response()->json([
            'reference' => $report->reference_code,
            'confirm_url' => route('reports.sent', $report->reference_code),
            'message' => 'Report submitted.',
        ], 201);
    }
}
