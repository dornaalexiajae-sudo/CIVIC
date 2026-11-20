<?php

namespace App\Models;

use Database\Factories\ReportNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A staff-only note on a report. Never included in public JSON or the resident tracker. */
class ReportNote extends Model
{
    /** @use HasFactory<ReportNoteFactory> */
    use HasFactory;

    protected $fillable = ['report_id', 'user_id', 'body'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
