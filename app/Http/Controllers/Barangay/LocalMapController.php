<?php

namespace App\Http\Controllers\Barangay;

use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pins for every report in the official's own barangay (rejected ones left out). Staff view: links go to the history page. */
class LocalMapController extends Controller
{
    /** Most pins drawn at once; newest first. */
    private const MAX_PINS = 500;

    public function __invoke(Request $request): View
    {
        $barangay = (string) $request->user()->barangay;

        $pins = Report::query()
            ->where('barangay', $barangay)
            ->where('status', '!=', ReportStatus::Rejected->value)
            ->latest()
            ->limit(self::MAX_PINS)
            ->get(['id', 'reference_code', 'category', 'description', 'status', 'priority', 'latitude', 'longitude', 'location_details', 'created_at'])
            ->map(fn (Report $report) => [
                'ref' => $report->reference_code,
                'categoryLabel' => $report->category_label,
                'status' => $report->status,
                'statusLabel' => Report::STATUS_LABELS[$report->status] ?? $report->status,
                'urgent' => $report->priority === 'urgent',
                'lat' => $report->latitude,
                'lng' => $report->longitude,
                'place' => $report->location_details,
                'when' => $report->created_at->diffForHumans(short: true),
                'url' => route('barangay.reports.show', $report),
            ])
            ->values();

        return view('barangay.map', [
            'barangayName' => $barangay,
            'pins' => $pins,
            'bounds' => config('panabo.bounds'),
        ]);
    }
}
