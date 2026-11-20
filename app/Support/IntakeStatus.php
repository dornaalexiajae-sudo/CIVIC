<?php

namespace App\Support;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/**
 * Where a queued report (POST /api/reports) stands, keyed by the client's idempotency key.
 *
 * The same entry doubles as the idempotency claim: the first request to add it wins and only that
 * request queues a job. Never holds reporter details, only state, the public reference and a message.
 */
class IntakeStatus
{
    public const QUEUED = 'queued';

    public const DONE = 'done';

    public const FAILED = 'failed';

    private static function store(): Repository
    {
        return Cache::store(config('reports.intake.cache_store'));
    }

    private static function cacheKey(string $idempotencyKey): string
    {
        return 'report-intake:'.$idempotencyKey;
    }

    /** True for the first caller with this key; false when the key was already claimed. */
    public static function claim(string $idempotencyKey): bool
    {
        return self::store()->add(
            self::cacheKey($idempotencyKey),
            ['status' => self::QUEUED],
            now()->addHours((int) config('reports.intake.claim_hours', 24)),
        );
    }

    public static function release(string $idempotencyKey): void
    {
        self::store()->forget(self::cacheKey($idempotencyKey));
    }

    /** @return array{status: string, reference?: string, message?: string}|null */
    public static function get(string $idempotencyKey): ?array
    {
        return self::store()->get(self::cacheKey($idempotencyKey));
    }

    public static function done(string $idempotencyKey, string $reference): void
    {
        self::put($idempotencyKey, ['status' => self::DONE, 'reference' => $reference]);
    }

    public static function failed(string $idempotencyKey, string $message): void
    {
        self::put($idempotencyKey, ['status' => self::FAILED, 'message' => $message]);
    }

    /** @param array{status: string, reference?: string, message?: string} $state */
    private static function put(string $idempotencyKey, array $state): void
    {
        self::store()->put(
            self::cacheKey($idempotencyKey),
            $state,
            now()->addHours((int) config('reports.intake.claim_hours', 24)),
        );
    }
}
