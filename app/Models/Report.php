<?php

namespace App\Models;

use App\Support\PhotoStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Report extends Model
{
    public const CATEGORIES = [
        'streetlight' => 'Broken streetlight',
        'drainage'    => 'Clogged or damaged drainage',
        'road'        => 'Uneven or damaged road / pothole',
        'tree'        => 'Fallen or hazardous tree',
        'calamity'    => 'Storm, flood, or landslide damage',
        'other'       => 'Other hazard or concern',
    ];

    public const STATUSES = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];

    protected $fillable = [
        'category',
        'status',
        'latitude',
        'longitude',
        'barangay',
        'location_details',
        'landmark',
        'asset_tag',
        'description',
        'photo_path',
        'assigned_unit',
        'after_photo_path',
        'reporter_name',
        'reporter_phone',
        'submitted_ip',
        'resolved_at',
    ];

    protected $casts = [
        'latitude'    => 'float',
        'longitude'   => 'float',
        'resolved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            $report->status ??= 'pending';
            do {
                $code = 'CP-' . strtoupper(Str::random(8));
            } while (static::where('reference_code', $code)->exists());
            $report->reference_code = $code;
        });
        static::created(function (Report $report) {
            $report->updates()->create([
                'title'  => 'Report received',
                'note'   => 'Your report was logged and is waiting for review.',
                'status' => 'pending',
            ]);
        });

        // Stamp the resolved date automatically when staff mark a report resolved.
        static::saving(function (Report $report) {
            if ($report->status === 'resolved' && !$report->resolved_at) {
                $report->resolved_at = now();
            }
            if ($report->status !== 'resolved') {
                $report->resolved_at = null;
            }
        });
    }

    public function updates()
    {
        return $this->hasMany(ReportUpdate::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Other';
    }

    /** Public URL of the resident's report photo ("before"), or null. NEW */
    public function getPhotoUrlAttribute(): ?string
    {
        return PhotoStore::url($this->photo_path);
    }

    /** Public URL of the staff proof-of-repair photo ("after"), or null. NEW */
    public function getAfterPhotoUrlAttribute(): ?string
    {
        return PhotoStore::url($this->after_photo_path);
    }

    public function getStatusLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'in_progress' => 'bg-success-subtle text-success border border-success-subtle',
            'resolved'    => 'bg-success text-white',
            'rejected'    => 'bg-danger-subtle text-danger border border-danger-subtle',
            default       => 'bg-light text-dark border',
        };
    }

    public function getLocationLabelAttribute(): string
    {
        $barangay = $this->barangay ? 'Brgy. ' . $this->barangay : 'Unknown barangay';
        return $this->location_details ? "$barangay ({$this->location_details})" : $barangay;
    }
}