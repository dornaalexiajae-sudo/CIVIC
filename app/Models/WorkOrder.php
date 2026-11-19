<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use App\Enums\WorkOrderStatus;
use App\Support\PhotoStore;
use Database\Factories\WorkOrderFactory;
use Illuminate\Database\Eloquent\Builder;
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

    /** The crew flagged a problem and the job is still open (not done, cancelled or waiting on proof review). */
    public function isBlocked(): bool
    {
        return $this->blocked_at !== null
            && ! in_array($this->status, WorkOrderStatus::closedValues(), true)
            && $this->review_status !== ReviewStatus::Submitted->value;
    }

    /** The crew can still submit proof or flag a problem (not closed, not waiting on the City). */
    public function acceptsCrewUpdates(): bool
    {
        return ! in_array($this->status, WorkOrderStatus::closedValues(), true)
            && in_array($this->review_status, ReviewStatus::crewActionableValues(), true);
    }

    /** Same rule as isBlocked(), as a query. */
    public function scopeBlocked(Builder $query): void
    {
        $query->whereNotNull('blocked_at')
            ->whereNotIn('status', WorkOrderStatus::closedValues())
            ->where('review_status', '!=', ReviewStatus::Submitted->value);
    }

    /** Public URL of the crew's after-repair proof photo, or null. */
    public function getProofPhotoUrlAttribute(): ?string
    {
        return PhotoStore::url($this->proof_photo_path);
    }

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
