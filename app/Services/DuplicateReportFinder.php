<?php

namespace App\Services;

use App\Http\Controllers\MapController;
use App\Models\Report;
use Illuminate\Database\Eloquent\Builder;

/**
 * Finds earlier open reports of the same hazard.
 *
 * - findFromSameReporter(): the same resident (same IP or mobile number) sending it
 *   again. The submit is refused and they are pointed to their existing ticket.
 * - findPossibleOriginal(): another resident's report of the same spot. The new
 *   report is saved but flagged so staff can merge it.
 */
class DuplicateReportFinder
{
    /** Two pins this close (metres) from the same resident count as the same spot. */
    public const RADIUS_M = 50;

    /** How far back (hours) a resend is still treated as the same report. */
    public const WINDOW_HOURS = 24;

    public function findFromSameReporter(string $category, float $latitude, float $longitude, ?string $ip, ?string $phone): ?Report
    {
        $phoneTail = $phone ? substr(preg_replace('/\D/', '', $phone), -10) : null;

        if (! $ip && ! $phoneTail) {
            return null;
        }

        return $this->openNearby($category, $latitude, $longitude, self::RADIUS_M)
            ->where('created_at', '>=', now()->subHours(self::WINDOW_HOURS))
            ->where(function (Builder $query) use ($ip, $phoneTail): void {
                if ($ip) {
                    $query->orWhere('submitted_ip', $ip);
                }
                if ($phoneTail) {
                    $query->orWhere('reporter_phone', 'like', '%'.$phoneTail);
                }
            })
            ->latest()
            ->limit(10)
            ->get()
            ->first(fn (Report $report) => $this->distanceTo($report, $latitude, $longitude) <= self::RADIUS_M);
    }

    /**
     * The nearest open original (never another flagged duplicate) of the same hazard
     * within the public "already reported nearby" radius.
     */
    public function findPossibleOriginal(string $category, float $latitude, float $longitude): ?Report
    {
        $radius = MapController::NEARBY_RADIUS_M;

        return $this->openNearby($category, $latitude, $longitude, $radius)
            ->whereNull('duplicate_of_id')
            ->limit(20)
            ->get()
            ->filter(fn (Report $report) => $this->distanceTo($report, $latitude, $longitude) <= $radius)
            ->sortBy(fn (Report $report) => $this->distanceTo($report, $latitude, $longitude))
            ->first();
    }

    /**
     * Open reports of one category inside a bounding box around the point
     * (1 degree latitude ~ 111 km); callers check the exact distance after.
     *
     * @return Builder<Report>
     */
    private function openNearby(string $category, float $latitude, float $longitude, int $radiusMetres): Builder
    {
        $dLat = $radiusMetres / 111_000;
        $dLng = $dLat / max(cos(deg2rad($latitude)), 0.01);

        return Report::query()
            ->active()
            ->where('category', $category)
            ->whereBetween('latitude', [$latitude - $dLat, $latitude + $dLat])
            ->whereBetween('longitude', [$longitude - $dLng, $longitude + $dLng]);
    }

    private function distanceTo(Report $report, float $latitude, float $longitude): float
    {
        $earthRadius = 6_371_000;
        $dLat = deg2rad((float) $report->latitude - $latitude);
        $dLng = deg2rad((float) $report->longitude - $longitude);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($latitude)) * cos(deg2rad((float) $report->latitude)) * sin($dLng / 2) ** 2;

        return 2 * $earthRadius * asin(min(1, sqrt($a)));
    }
}
