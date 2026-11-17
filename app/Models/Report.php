<?php

namespace App\Models;

use App\Jobs\SendReportStatusSms;
use App\Support\PhotoStore;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Report extends Model
{
    /** @use HasFactory<ReportFactory> */
    use HasFactory;

    public const CATEGORIES = [
        'streetlight' => 'Broken streetlight',
        'drainage' => 'Clogged or damaged drainage',
        'road' => 'Uneven or damaged road / pothole',
        'tree' => 'Fallen or hazardous tree',
        'calamity' => 'Storm, flood, or landslide damage',
        'other' => 'Other hazard or concern',
    ];

    public const STATUSES = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];

    /** Resident-facing wording for each status (tracker, timeline, public map). */
    public const STATUS_LABELS = [
        'pending' => 'Received',
        'in_review' => 'Verified by City',
        'in_progress' => 'Crew working on it',
        'resolved' => 'Fixed',
        'rejected' => 'Not accepted',
    ];

    /** Field crews a report can be dispatched to (also users.unit for technicians). */
    public const UNITS = [
        'Electrical Crew A',
        'Electrical Crew B',
        'Drainage & Flood Unit',
        'Road Repair Team',
        'Forestry Response Unit',
    ];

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
        'sms_updates',
        'submitted_ip',
        'resolved_at',
        'dispatched_at',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'source',
        'priority',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'resolved_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'verified_at' => 'datetime',
        'sms_updates' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            $report->status ??= 'pending';
            do {
                $code = 'CP-'.strtoupper(Str::random(8));
            } while (static::where('reference_code', $code)->exists());
            $report->reference_code = $code;
        });
        static::created(function (Report $report) {
            $report->updates()->create([
                'title' => 'Report received',
                'note' => 'Your report was logged and is waiting for review.',
                'status' => 'pending',
                'new_status' => 'pending',
            ]);
            $report->notifyResident();
        });
        static::updated(function (Report $report) {
            if ($report->wasChanged('status')) {
                $report->notifyResident();
            }
        });

        // Stamp the resolved date automatically when staff mark a report resolved.
        static::saving(function (Report $report) {
            if ($report->status === 'resolved' && ! $report->resolved_at) {
                $report->resolved_at = now();
            }
            if ($report->status !== 'resolved') {
                $report->resolved_at = null;
            }
        });
    }

    /**
     * Queues the "received / status changed" SMS for the resident, when they left a phone number
     * and ticked "Text me when the status changes" (sms_updates).
     *
     * Uses dispatch()->afterResponse() so the text is sent right after the page responds, with no
     * queue worker needed (see SendReportStatusSms). Skipped for artisan commands such as db:seed
     * so demo data never texts real numbers; tests still run it.
     */
    public function notifyResident(): void
    {
        if (! $this->reporter_phone || ! $this->sms_updates) {
            return;
        }
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        SendReportStatusSms::dispatch($this->id, (string) $this->status)->afterResponse();
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    /** The most recent work order (the one the crew is working on now). */
    public function latestWorkOrder(): HasOne
    {
        return $this->hasOne(WorkOrder::class)->latestOfMany();
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** Resident-facing status wording, e.g. "Crew working on it". */
    public function getPublicStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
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

    /**
     * The public "after" photo: a technician's proof photo only once an admin approved it,
     * or a photo attached directly to a resolved report.
     *
     * @return array{url: ?string, state: 'none'|'awaiting_verification'|'verified'}
     */
    public function publicAfterPhoto(): array
    {
        $approved = $this->workOrders()
            ->where('review_status', 'approved')
            ->whereNotNull('proof_photo_path')
            ->orderByDesc('proof_submitted_at')
            ->orderByDesc('id')
            ->first();

        $url = $approved ? PhotoStore::url($approved->proof_photo_path) : null;

        if ($url === null && $this->status === 'resolved') {
            $url = $this->after_photo_url;
        }

        if ($url !== null) {
            return ['url' => $url, 'state' => 'verified'];
        }

        $awaiting = $this->workOrders()->where('review_status', 'submitted')->exists();

        return ['url' => null, 'state' => $awaiting ? 'awaiting_verification' : 'none'];
    }

    /**
     * Public timeline rows: title, note, status and time only (no staff identities).
     *
     * @return Collection<int, array{title: string, note: ?string, status: ?string, created_at: mixed}>
     */
    public function publicTimeline(): Collection
    {
        return $this->updates()
            ->oldest()
            ->oldest('id')
            ->get(['title', 'note', 'status', 'new_status', 'created_at'])
            ->map(fn ($update) => [
                'title' => $update->title ?? (self::STATUS_LABELS[$update->new_status] ?? 'Status updated'),
                'note' => $update->note,
                'status' => $update->status ?? $update->new_status,
                'created_at' => $update->created_at,
            ])
            ->values()
            ->toBase();
    }

    public function getStatusLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    public function getLocationLabelAttribute(): string
    {
        $barangay = $this->barangay ? 'Brgy. '.$this->barangay : 'Unknown barangay';

        return $this->location_details ? "$barangay ({$this->location_details})" : $barangay;
    }
}
