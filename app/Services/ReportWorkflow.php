<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Triage steps shared by the City admin portal and the barangay portal:
 * pending --verify--> in_review --dispatch--> in_progress; pending|in_review --reject--> rejected.
 * Every status change writes a ReportUpdate (resident fields + audit fields).
 */
class ReportWorkflow
{
    /** pending -> in_review, recording who verified it. */
    public function verify(Report $report, User $staff): void
    {
        [$title, $note] = $staff->isBarangayOfficial()
            ? ['Verified by your barangay', 'Barangay officials confirmed the hazard.']
            : ['Verified by City', 'A city inspector confirmed the hazard.'];

        DB::transaction(function () use ($report, $staff, $title, $note) {
            $old = $report->status;
            $report->update([
                'status' => 'in_review',
                'verified_by' => $staff->id,
                'verified_at' => now(),
            ]);
            $this->logUpdate($report, $staff, $title, $note, $old, 'in_review');
        });
    }

    /** pending|in_review -> rejected, with a reason the resident sees. */
    public function reject(Report $report, User $staff, string $reason): void
    {
        DB::transaction(function () use ($report, $staff, $reason) {
            $old = $report->status;
            $report->update(['status' => 'rejected', 'rejection_reason' => $reason]);
            $this->logUpdate($report, $staff, 'Report not accepted', $reason, $old, 'rejected');
        });
    }

    /** in_review -> in_progress: opens a work order for the crew, scheduled for the given day (default today). */
    public function dispatch(Report $report, User $staff, string $unit, ?string $note, ?string $scheduledFor): WorkOrder
    {
        $scheduledAt = $scheduledFor ? Carbon::parse($scheduledFor)->setTime(8, 0) : now();

        return DB::transaction(function () use ($report, $staff, $unit, $note, $scheduledAt) {
            $old = $report->status;

            $report->update([
                'assigned_unit' => $unit,
                'status' => 'in_progress',
                'dispatched_at' => now(),
            ]);

            $workOrder = WorkOrder::create([
                'report_id' => $report->id,
                'technician_id' => null,
                'unit' => $unit,
                'assigned_by' => $staff->id,
                'scheduled_at' => $scheduledAt,
                'status' => 'assigned',
                'review_status' => 'none',
                'remarks' => $note,
            ]);

            $when = $scheduledAt->isToday() ? 'today' : 'for '.$scheduledAt->format('M j');
            $this->logUpdate($report, $staff, 'Crew dispatched', "Assigned to {$unit}, scheduled {$when}.", $old, 'in_progress');

            return $workOrder;
        });
    }

    /** One timeline row: resident-facing title/note/status plus the staff audit fields. */
    public function logUpdate(Report $report, User $user, string $title, ?string $note, string $old, string $new): void
    {
        ReportUpdate::create([
            'report_id' => $report->id,
            'user_id' => $user->id,
            'title' => $title,
            'note' => $note,
            'status' => $new,
            'old_status' => $old,
            'new_status' => $new,
        ]);
    }
}
