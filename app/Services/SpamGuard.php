<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Scores a report that is about to be saved against the sender's own recent reports
 * (same IP, mobile number or account) and says whether to refuse it.
 *
 * Signals add points (see config/reports.php, "spam"); a total of block_at or more is refused.
 * One odd signal alone (say, two reports a few minutes apart) passes; several together do not.
 */
class SpamGuard
{
    public const MESSAGE_TOO_FAST = 'You are sending reports too quickly. Please wait a moment and try again.';

    public const MESSAGE_REPEATED = 'This looks like a report you already sent. If it is a different hazard, describe what is different and try again.';

    public const MESSAGE_BOT = 'We could not accept this report. Please reload the page and try again.';

    public const MESSAGE_DAILY = 'You have reached the daily limit for reports from this device. Please try again tomorrow, or call the city office for an emergency.';

    public const MESSAGE_BANNED = 'Reports from this device are paused because of too many attempts. Please try again later.';

    /**
     * @param  ?string  $deviceId  the "cp_device" cookie the browser sent, or null when it had none
     * @return array{blocked: bool, score: int, reasons: array<int, string>, message: ?string, retry_after: int}
     */
    public function assess(?string $ip, ?string $phone, ?int $userId, string $description, ?string $honeypot = null, ?string $deviceId = null): array
    {
        if (! config('reports.spam.enabled')) {
            return $this->verdict(0, [], null, 0);
        }

        // Already banned: refuse straight away, without counting it as another strike.
        $banLeft = $this->banSecondsLeft($ip, $deviceId);
        if ($banLeft > 0) {
            return $this->verdict(100, ['banned'], self::MESSAGE_BANNED, $banLeft);
        }

        $score = 0;
        $reasons = [];
        $retryAfter = 0;
        $message = null;

        if (trim((string) $honeypot) !== '') {
            return $this->finish(100, ['honeypot'], self::MESSAGE_BOT, 0, $ip, $deviceId);
        }

        $recent = $this->recentReports($ip, $phone, $userId, $deviceId);
        $now = now()->timestamp;
        $ages = $recent->map(fn (Report $report) => max(0, $now - $report->created_at->timestamp))->values();

        $cooldown = (int) config('reports.spam.cooldown_seconds');
        if ($ages->isNotEmpty() && $ages->min() < $cooldown) {
            $score += 100;
            $reasons[] = 'cooldown';
            $retryAfter = max($retryAfter, $cooldown - $ages->min());
            $message = self::MESSAGE_TOO_FAST;
        }

        $window = (int) config('reports.spam.burst_window_seconds');
        $burstMax = (int) config('reports.spam.burst_max');
        $inWindow = $ages->filter(fn (int $age) => $age <= $window)->sort()->values();
        $burstPoints = match (true) {
            $inWindow->count() >= $burstMax => 100,
            $inWindow->count() === 3 => 50,
            $inWindow->count() === 2 => 20,
            default => 0,
        };
        if ($burstPoints > 0) {
            $score += $burstPoints;
            $reasons[] = 'burst';
            if ($burstPoints >= 100) {
                // Free again once enough of the oldest reports have left the window.
                $retryAfter = max($retryAfter, $window - $inWindow[$burstMax - 1]);
                $message ??= self::MESSAGE_TOO_FAST;
            }
        }

        if ($recent->count() >= (int) config('reports.spam.daily_max')) {
            $score += 100;
            $reasons[] = 'daily_limit';
            $retryAfter = max($retryAfter, 3600);
            $message ??= self::MESSAGE_DAILY;
        }

        $similar = $recent->filter(fn (Report $report) => $this->similarity($description, (string) $report->description) >= (float) config('reports.spam.similar_text'))->count();
        if ($similar > 0) {
            $score += $similar >= 2 ? 100 : 60;
            $reasons[] = 'repeated_text';
            $message ??= self::MESSAGE_REPEATED;
        }

        return $this->finish($score, $reasons, $message, $retryAfter, $ip, $deviceId);
    }

    /**
     * Share of words two descriptions have in common, 0 to 1 (case, punctuation and order ignored).
     */
    public function similarity(string $a, string $b): float
    {
        $first = $this->words($a);
        $second = $this->words($b);

        if ($first === [] || $second === []) {
            return 0.0;
        }

        return count(array_intersect($first, $second)) / count(array_unique(array_merge($first, $second)));
    }

    /**
     * @return array<int, string>
     */
    private function words(string $text): array
    {
        preg_match_all('/[\p{L}\p{N}]+/u', mb_strtolower($text), $matches);

        return array_values(array_unique($matches[0]));
    }

    /**
     * @return Collection<int, Report>
     */
    private function recentReports(?string $ip, ?string $phone, ?int $userId, ?string $deviceId): Collection
    {
        $phoneTail = $phone ? substr(preg_replace('/\D/', '', $phone), -10) : null;

        if (! $ip && ! $phoneTail && ! $userId && ! $deviceId) {
            return collect();
        }

        return Report::query()
            ->where('created_at', '>=', now()->subHours((int) config('reports.spam.lookback_hours')))
            ->where(function ($query) use ($ip, $phoneTail, $userId, $deviceId): void {
                if ($ip) {
                    $query->orWhere('submitted_ip', $ip);
                }
                if ($deviceId) {
                    $query->orWhere('device_id', $deviceId);
                }
                if ($phoneTail) {
                    $query->orWhere('reporter_phone', 'like', '%'.$phoneTail);
                }
                if ($userId) {
                    $query->orWhere('user_id', $userId);
                }
            })
            ->latest()
            ->limit(30)
            ->get(['id', 'description', 'created_at']);
    }

    /**
     * @param  array<int, string>  $reasons
     * @return array{blocked: bool, score: int, reasons: array<int, string>, message: ?string, retry_after: int}
     */
    private function finish(int $score, array $reasons, ?string $message, int $retryAfter, ?string $ip, ?string $deviceId): array
    {
        $verdict = $this->verdict($score, $reasons, $message, $retryAfter);

        if ($verdict['blocked']) {
            Log::info('Report refused by spam guard', ['score' => $score, 'reasons' => $reasons, 'ip' => $ip]);
            $this->recordStrike($ip, $deviceId);
        }

        return $verdict;
    }

    /**
     * Who a refusal is held against: the device when it sent its cookie, otherwise the IP.
     * A cookie-less sender is judged by IP, so clearing cookies does not escape a ban.
     */
    private function senderKey(?string $ip, ?string $deviceId): ?string
    {
        return $deviceId ? 'device:'.$deviceId : ($ip ? 'ip:'.$ip : null);
    }

    private function banSecondsLeft(?string $ip, ?string $deviceId): int
    {
        $key = $this->senderKey($ip, $deviceId);

        return $key === null ? 0 : max(0, (int) Cache::get("spam:ban:{$key}", 0) - now()->timestamp);
    }

    /**
     * Counts a refusal; enough of them inside the strike window start a ban that grows each time.
     * A banned device is also banned by IP, which only affects senders that arrive without a device cookie.
     */
    private function recordStrike(?string $ip, ?string $deviceId): void
    {
        $key = $this->senderKey($ip, $deviceId);
        if ($key === null) {
            return;
        }

        $strikes = "spam:strikes:{$key}";
        Cache::add($strikes, 0, now()->addMinutes((int) config('reports.spam.strike_window_minutes')));
        if ((int) Cache::increment($strikes) < (int) config('reports.spam.strikes_to_ban')) {
            return;
        }
        Cache::forget($strikes);

        $levelKey = "spam:level:{$key}";
        Cache::add($levelKey, 0, now()->addDays(7));
        $level = (int) Cache::increment($levelKey) - 1;

        $steps = array_values((array) config('reports.spam.ban_minutes'));
        $minutes = (int) $steps[min($level, count($steps) - 1)];
        $until = now()->addMinutes($minutes)->timestamp;

        foreach (array_unique(array_filter(["spam:ban:{$key}", $ip ? "spam:ban:ip:{$ip}" : null])) as $banKey) {
            Cache::put($banKey, $until, $minutes * 60);
        }

        Log::warning('Sender banned by spam guard', ['key' => $key, 'minutes' => $minutes, 'level' => $level + 1]);
    }

    /**
     * @param  array<int, string>  $reasons
     * @return array{blocked: bool, score: int, reasons: array<int, string>, message: ?string, retry_after: int}
     */
    private function verdict(int $score, array $reasons, ?string $message, int $retryAfter): array
    {
        return [
            'blocked' => $score >= (int) config('reports.spam.block_at'),
            'score' => $score,
            'reasons' => $reasons,
            'message' => $message,
            'retry_after' => $retryAfter,
        ];
    }
}
