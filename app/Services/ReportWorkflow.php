<?php

namespace App\Services;

use App\Enums\ReportStatus;
use App\Enums\ReviewStatus;
use App\Enums\WorkOrderStatus;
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
    public function __construct(private DispatchScheduler $scheduler) {}

    /** pending -> in_review, recording who verified it. */
    public function verify(Report $report, User $staff): void
    {
        [$title, $note] = $staff->isBarangayOfficial()
            ? ['Verified by your barangay', 'Barangay officials confirmed the hazard.']
            : ['Verified by City', 'A city inspector confirmed the hazard.'];

        DB::transaction(function () use ($report, $staff, $title, $note) {
            $old = $report->status;
            $report->update([
                'status' => ReportStatus::InReview->value,
                'verified_by' => $staff->id,
                'verified_at' => now(),
            ]);
            $this->logUpdate($report, $staff, $title, $note, $old, ReportStatus::InReview->value);
        });
    }

    /** pending|in_review -> rejected, with a reason the resident sees. */
    public function reject(Report $report, User $staff, string $reason): void
    {
        DB::transaction(function () use ($report, $staff, $reason) {
            $old = $report->status;
            $report->update(['status' => ReportStatus::Rejected->value, 'rejection_reason' => $reason]);
            $this->logUpdate($report, $staff, 'Report not accepted', $reason, $old, ReportStatus::Rejected->value);
        });
    }

    /**
     * Possible duplicate -> rejected, pointing the resident to the original report.
     * The duplicate_of_id link stays, so the original keeps counting this resident.
     */
    public function mergeDuplicate(Report $report, User $staff): void
    {
        $code = $report->duplicateOf->reference_code;

        $this->reject($report, $staff, "Same hazard as {$code}, which another resident already reported. Track {$code} for repair updates.");
    }

    /** Staff decided it is a separate hazard: drop the flag and review it as normal. */
    public function dismissDuplicate(Report $report): void
    {
        $report->update(['duplicate_of_id' => null]);
    }

    /** in_review -> in_progress: opens a work order for the crew, scheduled for the given day (default today). */
    public function dispatch(Report $report, User $staff, string $unit, ?string $note, ?string $scheduledFor): WorkOrder
    {
        // No day picked: use the suggested one (urgent -> today, normal -> crew's first open day).
        $scheduledAt = $this->scheduledAt($scheduledFor ?? $this->scheduler->suggest($report, $unit)['date']);

        return DB::transaction(function () use ($report, $staff, $unit, $note, $scheduledAt) {
            $old = $report->status;

            $report->update([
                'assigned_unit' => $unit,
                'status' => ReportStatus::InProgress->value,
                'dispatched_at' => now(),
            ]);

            $workOrder = $this->openWorkOrder($report, $staff, $unit, $note, $scheduledAt);

            $this->logUpdate($report, $staff, 'Crew dispatched', "Assigned to {$unit}, scheduled {$this->when($scheduledAt)}.", $old, ReportStatus::InProgress->value);

            return $workOrder;
        });
    }

    /**
     * A crew flagged the job as blocked: cancel that work order and open a new one for the same
     * or another crew on a new day. The report stays in_progress (no status change, no SMS).
     */
    public function reassign(Report $report, WorkOrder $blocked, User $staff, string $unit, ?string $note, ?string $scheduledFor): WorkOrder
    {
        $scheduledAt = $this->scheduledAt($scheduledFor);

        return DB::transaction(function () use ($report, $blocked, $staff, $unit, $note, $scheduledAt) {
            $blocked->update(['status' => WorkOrderStatus::Cancelled->value]);
            $report->update(['assigned_unit' => $unit]);

            $workOrder = $this->openWorkOrder($report, $staff, $unit, $note, $scheduledAt);

            $this->logUpdate($report, $staff, 'Crew rescheduled', "Assigned to {$unit}, scheduled {$this->when($scheduledAt)}.", $report->status, $report->status);

            return $workOrder;
        });
    }

    /** Proof accepted: close the work order and resolve the report (in_progress -> resolved). */
    public function approveProof(WorkOrder $workOrder, User $staff): void
    {
        $report = $workOrder->report;

        DB::transaction(function () use ($workOrder, $report, $staff) {
            $workOrder->update([
                'review_status' => ReviewStatus::Approved->value,
                'status' => WorkOrderStatus::Completed->value,
                'completed_at' => now(),
            ]);

            $old = $report->status;
            $report->status = ReportStatus::Resolved->value; // resolved_at is stamped by the model
            if (! $report->after_photo_path && $workOrder->proof_photo_path) {
                $report->after_photo_path = $workOrder->proof_photo_path;
            }
            $report->save();

            $this->logUpdate($report, $staff, 'Repair confirmed',
                'The City checked the repair photo and closed this report. Thank you for reporting!', $old, ReportStatus::Resolved->value);
        });
    }

    /** Proof rejected: send the job back to the crew with a note. The report stays in progress. */
    public function rejectProof(WorkOrder $workOrder, User $staff, string $reviewNote): void
    {
        $report = $workOrder->report;

        DB::transaction(function () use ($workOrder, $report, $staff, $reviewNote) {
            $workOrder->update([
                'review_status' => ReviewStatus::Rejected->value,
                'review_note' => $reviewNote,
                'status' => WorkOrderStatus::InProgress->value,
            ]);

            $this->logUpdate($report, $staff, 'Repair needs another look',
                'The City asked the crew to redo or re-photograph the repair.', $report->status, $report->status);
        });
    }

    /**
     * A barangay hands the report up to the City LGU because the fix is beyond its equipment or
     * budget. No status change; from now on only the City can send or reassign a crew. The resident
     * sees a plain "Passed to the City" row; the reason and note stay staff-only.
     */
    public function escalate(Report $report, User $staff, string $reason, ?string $note): void
    {
        DB::transaction(function () use ($report, $staff, $reason, $note) {
            $report->update([
                'escalated_at' => now(),
                'escalated_by' => $staff->id,
                'escalation_reason' => $reason,
                'escalation_note' => $note,
            ]);

            $this->logUpdate($report, $staff, 'Passed to the City',
                "Brgy. {$report->barangay} asked the City government to take over this repair.", $report->status, $report->status);
        });
    }

    /**
     * City admin refers the report to its barangay. No status change; the barangay sees it flagged
     * as referred by the City, with the City's note. The resident sees "Referred to your barangay".
     */
    public function forward(Report $report, User $staff, ?string $note): void
    {
        DB::transaction(function () use ($report, $staff, $note) {
            $report->update([
                'forwarded_at' => now(),
                'forwarded_by' => $staff->id,
                'forward_note' => $note,
            ]);

            $this->logUpdate($report, $staff, 'Referred to your barangay',
                "The City sent this report to Brgy. {$report->barangay} so they can act on it.", $report->status, $report->status);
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

    private function openWorkOrder(Report $report, User $staff, string $unit, ?string $note, Carbon $scheduledAt): WorkOrder
    {
        return WorkOrder::create([
            'report_id' => $report->id,
            'technician_id' => null,
            'unit' => $unit,
            'assigned_by' => $staff->id,
            'scheduled_at' => $scheduledAt,
            'status' => WorkOrderStatus::Assigned->value,
            'review_status' => ReviewStatus::None->value,
            'remarks' => $note,
        ]);
    }

    /** Crew visits start at 8 AM on the chosen day; no day means now. */
    private function scheduledAt(?string $scheduledFor): Carbon
    {
        return $scheduledFor ? Carbon::parse($scheduledFor)->setTime(8, 0) : now();
    }

    private function when(Carbon $scheduledAt): string
    {
        return $scheduledAt->isToday() ? 'today' : 'for '.$scheduledAt->format('M j');
    }
}
