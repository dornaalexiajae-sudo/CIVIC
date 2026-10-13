<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\WorkOrder;
use App\Support\PhotoStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

/**
 * Public, read-only details for ONE report: what the map drawer shows.
 *
 * Deliberately NOT included: reporter_name, reporter_phone, submitted_ip and the free-text
 * description. Add fields here on purpose, never by returning the whole model.
 */
class ReportDetailController extends Controller
{
     public function show(Report $report)
    {
        // Rejected reports (spam, duplicates) are not public.
        abort_if($report->status === 'rejected', 404);

        $updates = $report->updates()->orderBy('created_at')->orderBy('id')->get();

        // "After" photo = the technician's proof photo, but ONLY after an admin approved it.
        $afterUrl = null;
        $afterState = 'none';   // none | awaiting_verification | verified

        $approved = WorkOrder::where('report_id', $report->id)
            ->where('review_status', 'approved')
            ->whereNotNull('proof_photo_path')
            ->orderByDesc('proof_submitted_at')->orderByDesc('id')
            ->first();

        if ($approved) {
            $afterUrl = PhotoStore::url($approved->proof_photo_path);
            $afterState = $afterUrl ? 'verified' : 'none';
        } elseif (WorkOrder::where('report_id', $report->id)->where('review_status', 'submitted')->exists()) {
            $afterState = 'awaiting_verification';   // proof is in, admin hasn't approved it yet
        }

        // Fallback: a photo attached directly to a resolved report.
        if ($afterUrl === null && $report->status === 'resolved' && $report->after_photo_path) {
            $afterUrl = $report->after_photo_url;
            $afterState = $afterUrl ? 'verified' : $afterState;
        }

         return response()->json([
            'id'               => $report->id,
            'reference_code'   => $report->reference_code ?? ('#' . $report->id),
            'status'           => $report->status,
            'status_label'     => Str::headline($report->status ?? ''),
            'category_label'   => Str::headline($report->category ?? ''),
            'barangay'         => $report->barangay,
            'landmark'         => $report->landmark,
            'location_details' => $report->location_details,
            'asset_tag'        => $report->asset_tag,
            'assigned_unit'    => $report->assigned_unit,
            'reported_at'      => optional($report->created_at)->toIso8601String(),
            'resolved_at'      => optional($report->resolved_at)->toIso8601String(),
            'photos' => [
                'before' => $report->photo_path ? asset('storage/' . $report->photo_path) : null,
                'after'  => null,   // fill in once I know where proof of repair is stored
            ],
            'after_state' => null,  // e.g. 'awaiting_verification' when a proof photo is uploaded but unverified
            'timeline'    => [],    // fill in once I know your updates table
        ]);
    }
}