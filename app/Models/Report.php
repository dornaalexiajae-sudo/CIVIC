<?php

namespace App\Models;

use App\Enums\ReportStatus;
use App\Enums\ReviewStatus;
use App\Jobs\SendReportStatusSms;
use App\Rules\MeaningfulDescription;
use App\Support\PhotoStore;
use Carbon\CarbonInterface;
use Database\Factories\ReportFactory;
use Illuminate\Database\Eloquent\Builder;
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

    /** Longest title (characters) taken from the description of an "Other" report. */
    public const OTHER_TITLE_LIMIT = 60;

    /** All status values, in lifecycle order (see App\Enums\ReportStatus). */
    public const STATUSES = [
        ReportStatus::Pending->value,
        ReportStatus::InReview->value,
        ReportStatus::InProgress->value,
        ReportStatus::Resolved->value,
        ReportStatus::Rejected->value,
    ];

    /** Resident-facing wording for each status (tracker, timeline, public map). */
    public const STATUS_LABELS = [
        ReportStatus::Pending->value => 'Received',
        ReportStatus::InReview->value => 'Verified by City',
        ReportStatus::InProgress->value => 'Crew working on it',
        ReportStatus::Resolved->value => 'Fixed',
        ReportStatus::Rejected->value => 'Not accepted',
    ];

    /** Extra Citizen Stream filters on top of the statuses. */
    public const STREAM_FILTERS = ['blocked', 'urgent', 'overdue', 'forwarded', 'escalated'];

    /** Why a barangay hands a report up to the City LGU (staff-only; shown in both portals). */
    public const ESCALATION_REASONS = [
        'equipment' => 'Needs equipment we do not have',
        'budget' => 'Beyond our barangay budget',
        'both' => 'Needs more equipment and budget',
        'other' => 'Other (explain in the note)',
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
        'user_id',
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
        'device_id',
        'resolved_at',
        'dispatched_at',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'source',
        'priority',
        'duplicate_of_id',
        'ai_confidence_score',
        'is_ai_generated',
        'forwarded_at',
        'forwarded_by',
        'forward_note',
        'escalated_at',
        'escalated_by',
        'escalation_reason',
        'escalation_note',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'resolved_at' => 'datetime',
        'dispatched_at' => 'datetime',
        'verified_at' => 'datetime',
        'sms_updates' => 'boolean',
        'ai_confidence_score' => 'float',
        'is_ai_generated' => 'boolean',
        'forwarded_at' => 'datetime',
        'escalated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            $report->status ??= ReportStatus::Pending->value;
            do {
                $code = 'CP-'.strtoupper(Str::random(8));
            } while (static::where('reference_code', $code)->exists());
            $report->reference_code = $code;
        });
        static::created(function (Report $report) {
            $report->updates()->create([
                'title' => 'Report received',
                'note' => 'Your report was logged and is waiting for review.',
                'status' => ReportStatus::Pending->value,
                'new_status' => ReportStatus::Pending->value,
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
            if ($report->status === ReportStatus::Resolved->value && ! $report->resolved_at) {
                $report->resolved_at = now();
            }
            if ($report->status !== ReportStatus::Resolved->value) {
                $report->resolved_at = null;
            }
        });
    }

    /**
     * Queues the "received / status changed" SMS for the resident, when they left a phone number
     * and ticked "Text me when the status changes" (sms_updates).
     *
     * By default the text is sent right after the page responds (dispatch()->afterResponse()), with
     * no queue worker needed. With config('services.sms.queue') on, it goes to the queue so a
     * worker can retry failures (see SendReportStatusSms). Skipped for artisan commands such as
     * db:seed so demo data never texts real numbers; tests still run it.
     */
    public function notifyResident(): void
    {
        if (! $this->reporter_phone || ! $this->sms_updates) {
            return;
        }
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        $pending = SendReportStatusSms::dispatch($this->id, (string) $this->status);
        if (! config('services.sms.queue')) {
            $pending->afterResponse();
        }
    }

    /** The resident account that sent this report (null for guest reports). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Extra resident photos (2 to 4), in the order they were added. The main photo is photo_path. */
    public function photos(): HasMany
    {
        return $this->hasMany(ReportPhoto::class)->orderBy('sort_order');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ReportUpdate::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    /** Staff-only notes (barangay officials write them; never shown to residents). */
    public function notes(): HasMany
    {
        return $this->hasMany(ReportNote::class);
    }

    /** The most recent work order (the one the crew is working on now). */
    public function latestWorkOrder(): HasOne
    {
        return $this->hasOne(WorkOrder::class)->latestOfMany();
    }

    /** The earlier report this one may repeat (set on submit, cleared by "Not a duplicate"). */
    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'duplicate_of_id');
    }

    /** Later reports of the same hazard by other residents (flagged or merged). */
    public function duplicates(): HasMany
    {
        return $this->hasMany(self::class, 'duplicate_of_id');
    }

    /** Flagged as a possible duplicate and still waiting for staff to decide. */
    public function isPossibleDuplicate(): bool
    {
        return $this->duplicate_of_id !== null && $this->canBeRejected();
    }

    /** The City admin who forwarded this report to its barangay. */
    public function forwarder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'forwarded_by');
    }

    /** The City referred this report to its barangay (a flag and a note; it does not gate dispatching). */
    public function isForwarded(): bool
    {
        return $this->forwarded_at !== null;
    }

    /**
     * The City can forward a report that is still open, not yet forwarded or escalated, and pinned to a
     * barangay from config/barangays.php (there must be a barangay to send it to).
     */
    public function canBeForwarded(): bool
    {
        return ! $this->isForwarded()
            && ! $this->isEscalated()
            && in_array($this->status, ReportStatus::activeValues(), true)
            && in_array($this->barangay, config('barangays'), true);
    }

    /** The barangay official who handed this report up to the City LGU. */
    public function escalator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalated_by');
    }

    /** The barangay handed this report up to the City LGU (beyond its equipment or budget). */
    public function isEscalated(): bool
    {
        return $this->escalated_at !== null;
    }

    /** Staff-facing reason text, e.g. "Beyond our barangay budget". */
    public function getEscalationReasonLabelAttribute(): ?string
    {
        return self::ESCALATION_REASONS[$this->escalation_reason] ?? null;
    }

    /**
     * A barangay can escalate a verified report, or a job its crew flagged as blocked, that has not
     * been escalated already. Closed reports and ones still waiting for review cannot.
     */
    public function canBeEscalated(): bool
    {
        if ($this->isEscalated() || ! $this->barangay) {
            return false;
        }

        return $this->status === ReportStatus::InReview->value
            || $this->canBeReassigned();
    }

    /**
     * Who may send a crew: the City admin always; a barangay official until the report is escalated
     * to the City. (The status rules canBeDispatched() / canBeReassigned() still apply on top.)
     */
    public function dispatchAllowedFor(User $user): bool
    {
        return $user->isAdmin() || ($user->isBarangayOfficial() && ! $this->isEscalated());
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /* ------------------------------------------------------------
     | Workflow rules (shared by the City admin and barangay portals)
     * ------------------------------------------------------------ */

    public function canBeVerified(): bool
    {
        return $this->status === ReportStatus::Pending->value;
    }

    /** Only reports that have not been dispatched yet. */
    public function canBeRejected(): bool
    {
        return in_array($this->status, ReportStatus::triageValues(), true);
    }

    public function canBeDispatched(): bool
    {
        return $this->status === ReportStatus::InReview->value;
    }

    /** In progress and the crew's current work order is flagged as blocked. */
    public function canBeReassigned(): bool
    {
        return $this->status === ReportStatus::InProgress->value
            && ($this->latestWorkOrder?->isBlocked() ?? false);
    }

    /**
     * Loads what the staff history page shows: every timeline row with the staff member who wrote
     * it, and every work order with its crew members, oldest first.
     */
    public function loadHistory(): static
    {
        return $this->load([
            'updates' => fn ($query) => $query->oldest()->oldest('id')->with('user:id,name,role'),
            'workOrders' => fn ($query) => $query->oldest('id')->with(['technician:id,name', 'assigner:id,name']),
            'photos',
        ]);
    }

    /* ------------------------------------------------------------
     | Query scopes
     * ------------------------------------------------------------ */

    /** Reports that still need work from the City. */
    public function scopeActive(Builder $query): void
    {
        $query->whereIn('status', ReportStatus::activeValues());
    }

    /** Urgent and still open. */
    public function scopeUrgentOpen(Builder $query): void
    {
        $query->where('priority', 'urgent')->active();
    }

    /** Urgent reports first, then newest. */
    public function scopeUrgentFirst(Builder $query): void
    {
        $query->orderByRaw("CASE WHEN priority = 'urgent' THEN 0 ELSE 1 END")->latest();
    }

    /**
     * Group heading for the admin report list, which is ordered by urgentFirst():
     * urgent reports share one group, the rest are grouped by Panabo-local day.
     */
    public function streamGroupLabel(): string
    {
        if ($this->priority === 'urgent') {
            return 'Urgent';
        }

        $created = $this->created_at->copy()->setTimezone('Asia/Manila')->startOfDay();
        $today = now('Asia/Manila')->startOfDay();

        return match (true) {
            $created->gte($today) => 'Today',
            $created->gte($today->copy()->subDay()) => 'Yesterday',
            $created->gte($today->copy()->subDays(6)) => 'Last 7 days',
            default => 'Older',
        };
    }

    /** Reports whose crew flagged a blocked, still-open work order. */
    public function scopeBlocked(Builder $query): void
    {
        $query->whereHas('workOrders', fn (Builder $workOrders) => $workOrders->blocked());
    }

    /**
     * Waiting longer than config('reports.overdue_days') at one step: still Received, Verified with no
     * crew sent, or a crew's job blocked and not reassigned. Same rules as overdueReason().
     */
    public function scopeOverdue(Builder $query): void
    {
        $limits = config('reports.overdue_days');

        $query->where(fn (Builder $any) => $any
            ->where(fn (Builder $pending) => $pending
                ->where('status', ReportStatus::Pending->value)
                ->where('created_at', '<', now()->subDays($limits['pending'])))
            ->orWhere(fn (Builder $verified) => $verified
                ->where('status', ReportStatus::InReview->value)
                ->whereRaw('COALESCE(verified_at, created_at) < ?', [now()->subDays($limits['in_review'])]))
            ->orWhereHas('workOrders', fn (Builder $workOrders) => $workOrders
                ->blocked()
                ->where('blocked_at', '<', now()->subDays($limits['blocked']))));
    }

    /**
     * Why this report is overdue, for the Citizen Stream row, e.g. "4 days waiting for review";
     * null when it is not overdue. Uses latestWorkOrder (eager-load it on lists).
     */
    public function overdueReason(): ?string
    {
        $limits = config('reports.overdue_days');
        $since = fn (CarbonInterface $at, int $limit): ?int => $at->lt(now()->subDays($limit)) ? (int) $at->diffInDays(now()) : null;
        $days = fn (int $n): string => $n.' '.Str::plural('day', $n);

        if ($this->status === ReportStatus::Pending->value) {
            $n = $since($this->created_at, $limits['pending']);

            return $n === null ? null : $days($n).' waiting for review';
        }

        if ($this->status === ReportStatus::InReview->value) {
            $n = $since($this->verified_at ?? $this->created_at, $limits['in_review']);

            return $n === null ? null : $days($n).' verified, no crew sent';
        }

        $workOrder = $this->latestWorkOrder;
        if ($this->status === ReportStatus::InProgress->value && $workOrder?->isBlocked()) {
            $n = $since($workOrder->blocked_at, $limits['blocked']);

            return $n === null ? null : 'Blocked for '.$days($n);
        }

        return null;
    }

    /**
     * Citizen Stream tab: a status, "blocked", "urgent", "overdue", or null for all.
     * Unknown values are ignored (see normalizeStreamFilter()).
     */
    public function scopeStreamFilter(Builder $query, ?string $filter): void
    {
        match ($filter) {
            null => null,
            'blocked' => $query->blocked(),
            'urgent' => $query->urgentOpen(),
            'overdue' => $query->overdue(),
            'forwarded' => $query->whereNotNull('forwarded_at')->active(),
            'escalated' => $query->whereNotNull('escalated_at')->active(),
            default => $query->where('status', $filter),
        };
    }

    /** Returns the filter if it is a valid Citizen Stream tab, otherwise null. */
    public static function normalizeStreamFilter(mixed $filter): ?string
    {
        return in_array($filter, [...self::STATUSES, ...self::STREAM_FILTERS], true) ? $filter : null;
    }

    /** Resident-facing status wording, e.g. "Crew working on it". */
    public function getPublicStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * The hazard name shown to people. For "Other" it is the reporter's own words (a short title taken
     * from the description) when those read as real words; otherwise the generic category name.
     */
    public function getCategoryLabelAttribute(): string
    {
        if ($this->category === 'other') {
            return $this->otherTitle() ?? self::CATEGORIES['other'];
        }

        return self::CATEGORIES[$this->category] ?? 'Other';
    }

    /** The generic category name, even for "Other" ("Other hazard or concern"). */
    public function getCategoryNameAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Other';
    }

    /** A short title from the reporter's description, or null when it is missing or not real words. */
    private function otherTitle(): ?string
    {
        $description = $this->getAttributes()['description'] ?? null;
        if (! is_string($description)) {
            return null;
        }

        $text = trim(preg_replace('/\s+/u', ' ', $description) ?? '');
        if ($text === '' || MeaningfulDescription::problemCode($text) !== null) {
            return null;
        }

        $sentence = preg_split('/(?<=[.!?])\s/u', $text, 2)[0];
        $title = Str::limit(rtrim($sentence, '.!?,;: '), self::OTHER_TITLE_LIMIT, '…', preserveWords: true);

        return mb_strtoupper(mb_substr($title, 0, 1)).mb_substr($title, 1);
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
            ->where('review_status', ReviewStatus::Approved->value)
            ->whereNotNull('proof_photo_path')
            ->orderByDesc('proof_submitted_at')
            ->orderByDesc('id')
            ->first();

        $url = $approved ? PhotoStore::url($approved->proof_photo_path) : null;

        if ($url === null && $this->status === ReportStatus::Resolved->value) {
            $url = $this->after_photo_url;
        }

        if ($url !== null) {
            return ['url' => $url, 'state' => 'verified'];
        }

        $awaiting = $this->workOrders()->where('review_status', ReviewStatus::Submitted->value)->exists();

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
