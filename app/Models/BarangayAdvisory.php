<?php

namespace App\Models;

use Database\Factories\BarangayAdvisoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A public notice from one barangay. Residents see it on /advisories while it is published and not expired. */
class BarangayAdvisory extends Model
{
    /** @use HasFactory<BarangayAdvisoryFactory> */
    use HasFactory;

    /** @var array<string, string> severity key => label */
    public const SEVERITIES = [
        'info' => 'Notice',
        'warning' => 'Heads up',
        'urgent' => 'Urgent',
    ];

    protected $fillable = ['barangay', 'user_id', 'title', 'body', 'severity', 'is_published', 'expires_at'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Published and not past its end date: what residents can see. */
    public function scopeLive(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    /** Urgent first, then warnings, then notices; newest first inside each. */
    public function scopeMostImportantFirst(Builder $query): void
    {
        $query->orderByRaw("CASE severity WHEN 'urgent' THEN 0 WHEN 'warning' THEN 1 ELSE 2 END")->latest();
    }

    public function isLive(): bool
    {
        return $this->is_published && ($this->expires_at === null || $this->expires_at->isFuture());
    }

    public function getSeverityLabelAttribute(): string
    {
        return self::SEVERITIES[$this->severity] ?? self::SEVERITIES['info'];
    }
}
