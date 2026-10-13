<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    public const UNITS = [
        'Electrical Crew A',
        'Electrical Crew B',
        'Road Repair Team',
        'Drainage & Flood Unit',
        'Forestry Response Unit',
    ];

    public const CATEGORIES = [
    'streetlight' => 'Streetlight',
    'drainage'    => 'Drainage / Flood',
    'road'        => 'Road Damage / Pothole',
    'tree'        => 'Fallen Trees',
    'calamity'    => 'Storm / Flood / Landslide',
    'other'       => 'Other',
];

    protected $fillable = [
        'reference_code',
        'category',
        'status',
        'assigned_unit',
        'dispatched_at',
        'latitude',
        'longitude',
        'barangay',
        'location_details',
        'landmark',
        'asset_tag',
        'description',
        'photo_path',
        'reporter_name',
        'reporter_phone',
        'admin_notes',
        'resolved_at',
        'submitted_ip',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'latitude'      => 'float',
        'longitude'     => 'float',
        'resolved_at'   => 'datetime',
        'dispatched_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            if (empty($report->reference_code)) {
                do {
                    $code = sprintf('CVC-%s-%04d', now()->year, random_int(0, 9999));
                } while (static::where('reference_code', $code)->exists());

                $report->reference_code = $code;
            }
        });
    }

    public function updates()
    {
        return $this->hasMany(ReportUpdate::class);
    }
    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function getCategoryLabelAttribute(): string
    {
     return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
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
