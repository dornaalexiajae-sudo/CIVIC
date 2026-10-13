<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{

    public const BLOCK_REASONS = [
        'no_materials'     => 'Materials or equipment unavailable',
        'access_denied'    => 'Site not accessible',
        'safety_risk'      => 'Unsafe conditions on site',
        'needs_specialist' => 'Needs a specialist or other crew',
        'wrong_location'   => 'Location or hazard not found',
        'other'            => 'Other (explain in details)',
    ];

    protected $fillable = [
        'report_id',
        'technician_id',
        'assigned_by',
        'unit',
        'scheduled_at',
        'completed_at',
        'status',
        'remarks',
        'proof_photo_path',
        'field_log',
        'proof_submitted_at',
        'review_status',
        'review_note',
    ];

    protected $casts = [
        'scheduled_at'       => 'datetime',
        'completed_at'       => 'datetime',
        'proof_submitted_at' => 'datetime',
        'blocked_at'         => 'datetime',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
    public function approveProof(Request $request, WorkOrder $workOrder)
    {
        abort_unless($workOrder->review_status === 'submitted', 422, 'No proof is waiting for review.');

        $workOrder->update(['review_status' => 'approved']);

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
            'status'        => 'in_progress',
            'review_note'   => $data['review_note'],
        ]);

        return back()->with('success', 'Proof rejected. The crew will see it as a redo.');
    }
}
