<?php

namespace App\Models;

use App\Support\PhotoStore;
use Database\Factories\ReportPhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An extra resident photo of a report (photos 2 to 4; the main photo is reports.photo_path).
 */
class ReportPhoto extends Model
{
    /** @use HasFactory<ReportPhotoFactory> */
    use HasFactory;

    protected $fillable = ['report_id', 'path', 'sort_order'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /** Public URL of the photo, or null when the file is missing. */
    public function getUrlAttribute(): ?string
    {
        return PhotoStore::url($this->path);
    }
}
