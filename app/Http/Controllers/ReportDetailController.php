<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Models\Report;
use Illuminate\Http\JsonResponse;

/**
 * Public, read-only details for ONE report: what the map details panel shows.
 *
 * Deliberately NOT included: reporter_name, reporter_phone, submitted_ip and the free-text
 * description. Add fields here on purpose, never by returning the whole model.
 */
class ReportDetailController extends Controller
{
    public function show(Report $report): JsonResponse
    {
        // Rejected reports (spam, duplicates) are not public.
        abort_if($report->status === ReportStatus::Rejected->value, 404);

        $after = $report->publicAfterPhoto();

        return response()->json([
            'id' => $report->id,
            'reference_code' => $report->reference_code,
            'status' => $report->status,
            'status_label' => $report->public_status_label,
            'category' => $report->category,
            'category_label' => $report->category_label,
            'barangay' => $report->barangay,
            'landmark' => $report->landmark,
            'location_details' => $report->location_details,
            'asset_tag' => $report->asset_tag,
            'assigned_unit' => $report->assigned_unit,
            'reported_at' => $report->created_at?->toIso8601String(),
            'resolved_at' => $report->resolved_at?->toIso8601String(),
            'photos' => [
                'before' => $report->photo_url,
                'after' => $after['url'],
            ],
            'after_state' => $after['state'],
            'timeline' => $report->publicTimeline(),
        ])->header('Cache-Control', 'no-store');
    }
}
