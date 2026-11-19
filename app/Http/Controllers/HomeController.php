<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** GET / and /home: page + "Recently Solved Issues" feed */
    public function index()
    {
        $solved = Report::where('status', ReportStatus::Resolved->value)
            ->whereNotNull('resolved_at')
            ->orderByDesc('resolved_at')
            ->limit(5)
            ->get();

        return view('home', compact('solved'));
    }

    /** GET /home/map-data: JSON for the Leaflet map */
    public function mapData()
    {
        $reports = Report::select(
            'id', 'reference_code', 'category', 'barangay',
            'location_details', 'latitude', 'longitude', 'status'
        )
            ->where('status', '!=', ReportStatus::Rejected->value)
            ->latest()
            ->limit(500)
            ->get()
            ->map(fn (Report $r) => [
                'id' => $r->id,
                'reference' => $r->reference_code,
                'title' => $r->category_label,
                'address' => $r->location_label,
                'latitude' => $r->latitude,
                'longitude' => $r->longitude,
                'status' => $r->status,
                'status_label' => $r->public_status_label,
            ])
            ->values();

        return response()->json($reports);
    }

    /** GET /home/track/{reference}: JSON for the ticket tracker */
    public function track(string $reference)
    {
        $report = Report::where('reference_code', strtoupper(trim($reference)))->first();

        if (! $report) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        // Public timeline only: staff identities and reporter details are never included.
        $timeline = $report->publicTimeline();
        $after = $report->publicAfterPhoto();
        $isRejected = $report->status === ReportStatus::Rejected->value;

        // A merged duplicate points the resident to the original by its public code only, never its id.
        $mergedInto = $isRejected && $report->duplicate_of_id !== null
            ? $report->duplicateOf()->value('reference_code')
            : null;

        return response()->json([
            'reference' => $report->reference_code,
            'category' => $report->category_label,
            'barangay' => $report->barangay,
            'status' => $report->status,
            'status_label' => $report->public_status_label,
            'rejection_reason' => $isRejected ? $report->rejection_reason : null,
            'merged_into' => $mergedInto,
            'submitted' => $report->created_at,
            'updated' => $report->updated_at,
            'resolved' => $report->resolved_at,
            'before_photo_url' => $report->photo_url,
            'after_photo_url' => $after['url'],
            'after_state' => $after['state'],
            'timeline' => $timeline,
        ]);
    }

    /** GET /home/track?ticket_code=XXX: old no-JavaScript link, now opens the tracker page */
    public function trackRedirect(Request $request): RedirectResponse
    {
        $code = (string) ($request->query('code') ?? $request->query('ticket_code'));

        return redirect()->route('track.page', ['code' => strtoupper(trim($code))]);
    }
}
