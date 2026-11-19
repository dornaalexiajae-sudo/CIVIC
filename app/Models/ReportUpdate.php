<?php

namespace App\Models;

use Database\Factories\ReportUpdateFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One entry in a report's timeline. `title`/`note`/`status` are the resident-facing fields;
 * `old_status`/`new_status`/`user_id` record which staff member changed what.
 */
class ReportUpdate extends Model
{
    /** @use HasFactory<ReportUpdateFactory> */
    use HasFactory;

    protected $fillable = ['report_id', 'user_id', 'title', 'note', 'status', 'old_status', 'new_status'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
