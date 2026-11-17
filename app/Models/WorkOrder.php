<?php

namespace App\Models;

use Database\Factories\WorkOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrder extends Model
{
    /** @use HasFactory<WorkOrderFactory> */
    use HasFactory;

    public const BLOCK_REASONS = [
        'no_materials' => 'Materials or equipment unavailable',
        'access_denied' => 'Site not accessible',
        'safety_risk' => 'Unsafe conditions on site',
        'needs_specialist' => 'Needs a specialist or other crew',
        'wrong_location' => 'Location or hazard not found',
        'other' => 'Other (explain in details)',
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
        'blocked_at',
        'blocked_reason',
        'blocked_note',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
        'proof_submitted_at' => 'datetime',
        'blocked_at' => 'datetime',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
