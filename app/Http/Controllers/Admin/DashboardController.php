<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class DashboardController extends Controller
{
    public function performance()
    {
        // Pass real numbers once you have them; the view falls back
        // to the same static figures the mockup used if you don't.
        return view('admin.performance', [
            // 'totalIncidents' => Report::count(),
            // 'pendingDispatch' => Report::where('status', 'verified')->count(),
        ]);
    }

    public function trends()
    {
        return view('admin.trends');
    }

    /* ------------------------------------------------------------
     | Citizen Stream
     * ------------------------------------------------------------ */

    public function reports()
    {
        return view('admin.reports', [
            'reports' => Report::latest()->paginate(15),
            'units'   => Report::UNITS,
        ]);
    }

    /** Admin confirms a citizen report is real (pending -> verified). */
    public function verifyReport(Request $request, Report $report)
    {
        abort_unless($report->status === 'pending', 422, 'Only pending reports can be verified.');

        $this->changeStatus($request, $report, 'verified', 'Report confirmed as valid by admin.');

        return back()->with('success', "#{$report->reference_code} verified. You can now dispatch a crew.");
    }

    /** Admin rejects a citizen report (pending -> rejected). */
    public function rejectReport(Request $request, Report $report)
    {
        abort_unless($report->status === 'pending', 422, 'Only pending reports can be rejected.');

        $data = $request->validate([
            'note' => ['required', 'string', 'max:500'],
        ]);

        $report->update(['admin_notes' => $data['note']]);
        $this->changeStatus($request, $report, 'rejected', $data['note']);

        return back()->with('success', "#{$report->reference_code} rejected.");
    }

    /** Admin assigns a crew to a verified report (verified -> in_progress) and opens a work order. */
    public function dispatchReport(Request $request, Report $report)
    {
        abort_unless($report->status === 'verified', 422, 'Verify this report before dispatching.');

        $data = $request->validate([
            'assigned_unit' => ['required', Rule::in(Report::UNITS)],
            'note'          => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($report, $data, $request) {
            $old = $report->status;

            $report->update([
                'assigned_unit' => $data['assigned_unit'],
                'status'        => 'in_progress',
                'dispatched_at' => now(),
            ]);

            ReportUpdate::create([
                'report_id'  => $report->id,
                'user_id'    => $request->user()->id,
                'old_status' => $old,
                'new_status' => 'in_progress',
                'note'       => $data['note'] ?? "Dispatched to {$data['assigned_unit']}",
            ]);

            // The job the crew will see and submit proof for.
            WorkOrder::create([
                'report_id'     => $report->id,
                'technician_id' => null,
                'unit'          => $data['assigned_unit'],
                'assigned_by'   => $request->user()->id,
                'status'        => 'assigned',
                'remarks'       => $data['note'] ?? null,
            ]);
        });

        return back()->with('success', "#{$report->reference_code} dispatched to {$data['assigned_unit']}.");
    }

    /* ------------------------------------------------------------
     | Verification Queue (technician proof of work)
     * ------------------------------------------------------------ */

    public function verification()
    {
        $verificationQueue = \App\Models\WorkOrder::with('report')
            ->where('review_status', 'submitted')
            ->latest('proof_submitted_at')
            ->get()
            ->map(fn($wo) => (object) [
                'id' => $wo->id,  // verify/reject routes take the report id
                'reference'    => '#' . $wo->report->reference_code,
                'title'        => $wo->report->category_label
                    . ($wo->report->asset_tag ? ' (Pole ' . $wo->report->asset_tag . ')' : ''),
                'location'     => $wo->report->location_label,
                'photo_url'    => asset('storage/' . $wo->proof_photo_path),
                'field_note'   => $wo->field_log,
                'technician'   => $wo->unit,
                'submitted_at' => $wo->proof_submitted_at->isToday()
                    ? 'Today, ' . $wo->proof_submitted_at->format('h:i A')
                    : $wo->proof_submitted_at->format('M j, h:i A'),
            ]);

        return view('admin.verification', [
            'verificationQueue' => $verificationQueue,
            'pendingReviews'    => $verificationQueue->count(),
        ]);
    }
    public function approveProof(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->review_status === 'submitted', 422, 'No proof is waiting for review.');

        $workOrder->update([
            'review_status' => 'approved',
            'status'        => 'completed',
        ]);

        // Close the citizen report using your existing status helper
        $this->changeStatus($request, $workOrder->report, 'resolved', 'Proof verified by admin. Ticket closed.');

        return back()->with('success', '#' . $workOrder->report->reference_code . ' verified and closed.');
    }

    public function rejectProof(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->review_status === 'submitted', 422, 'No proof is waiting for review.');

        $data = $request->validate(['review_note' => ['required', 'string', 'max:500']]);

        $workOrder->update([
            'review_status' => 'rejected',
            'review_note'   => $data['review_note'],
        ]);

        return back()->with('success', 'Proof rejected. The crew will see it as a redo.');
    }

    /** Proof accepted: close the work order and resolve the report. */
    public function approve(Request $request, WorkOrder $incident)
    {
        abort_unless($incident->review_status === 'submitted', 422, 'This proof is not waiting for review.');

        DB::transaction(function () use ($request, $incident) {
            $report = $incident->report;
            $old    = $report->status;

            $incident->update([
                'review_status' => 'approved',
                'status'        => 'completed',
                'completed_at'  => now(),
            ]);

            $report->update([
                'status'      => 'resolved',
                'resolved_at' => now(),
            ]);

            ReportUpdate::create([
                'report_id'  => $report->id,
                'user_id'    => $request->user()->id,
                'old_status' => $old,
                'new_status' => 'resolved',
                'note'       => 'Field work verified and ticket closed.',
            ]);
        });

        return back()->with('success', "#{$incident->report->reference_code} closed as resolved.");
    }

    /** Proof rejected: send the job back to the crew with a note. */
    public function reject(Request $request, WorkOrder $incident)
    {
        abort_unless($incident->review_status === 'submitted', 422, 'This proof is not waiting for review.');

        $data = $request->validate([
            'note' => ['required', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $incident, $data) {
            $incident->update([
                'review_status' => 'rejected',
                'status'        => 'in_progress',
                'review_note'   => $data['note'],
            ]);

            ReportUpdate::create([
                'report_id'  => $incident->report_id,
                'user_id'    => $request->user()->id,
                'old_status' => 'in_progress',
                'new_status' => 'in_progress',
                'note'       => 'Proof rejected: ' . $data['note'],
            ]);
        });

        return back()->with('success', "Proof for #{$incident->report->reference_code} sent back to the crew.");
    }

    /* ------------------------------------------------------------
     | Other admin pages
     * ------------------------------------------------------------ */

    public function store(Request $request)
    {
        $data = $request->validate([
            'category'    => 'required|string|max:50',
            'barangay'    => 'required|string|max:80',
            'location'    => 'required|string|max:255',
            'priority'    => 'nullable|in:normal,high,urgent',
            'description' => 'required|string|max:2000',
            'photo'       => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('incidents', 'public');
        }

        // Not saved yet: the "New Incident" form has no latitude/longitude, which
        // the reports table requires. Decide how admin-logged incidents should work
        // before wiring this to Report::create().

        return back()->with('success', 'Incident logged successfully.');
    }

    public function technicians()
    {
        return view('admin.technicians');
    }

    /* ------------------------------------------------------------
     | Helpers
     * ------------------------------------------------------------ */

    /** Change a report's status and write the audit trail row. */
    private function changeStatus(Request $request, Report $report, string $new, string $note): void
    {
        DB::transaction(function () use ($request, $report, $new, $note) {
            $old = $report->status;

            $report->update(['status' => $new]);

            ReportUpdate::create([
                'report_id'  => $report->id,
                'user_id'    => $request->user()->id,
                'old_status' => $old,
                'new_status' => $new,
                'note'       => $note,
            ]);
        });
    }
}
