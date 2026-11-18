<?php

namespace App\Services;

use App\Models\Report;

/**
 * Finds an open report the same resident already filed for the same hazard, so a
 * resend points them to their existing ticket instead of opening a new one.
 *
 * "Same resident" means the same IP address or the same mobile number. Reports of
 * the same spot from other residents are not matched here; they are let through.
 */
class DuplicateReportFinder
{
    /** Two pins this close (metres) count as the same spot. */
    public const RADIUS_M = 50;

    /** How far back (hours) a resend is still treated as the same report. */
    public const WINDOW_HOURS = 24;

    public function findFromSameReporter(string $category, float $latitude, float $longitude, ?string $ip, ?string $phone): ?Report
    {
        $phoneTail = $phone ? substr(preg_replace('/\D/', '', $phone), -10) : null;

        if (! $ip && ! $phoneTail) {
            return null;
        }

        // Cheap bounding box first (1 degree latitude ~ 111 km), exact distance after.
        $dLat = self::RADIUS_M / 111_000;
        $dLng = $dLat / max(cos(deg2rad($latitude)), 0.01);

        return Report::query()
            ->active()
            ->where('category', $category)
            ->where('created_at', '>=', now()->subHours(self::WINDOW_HOURS))
            ->whereBetween('latitude', [$latitude - $dLat, $latitude + $dLat])
            ->whereBetween('longitude', [$longitude - $dLng, $longitude + $dLng])
            ->where(function ($query) use ($ip, $phoneTail): void {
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
            ->first(fn (Report $report) => $this->distanceInMetres(
                $latitude, $longitude, (float) $report->latitude, (float) $report->longitude
            ) <= self::RADIUS_M);
    }

    private function distanceInMetres(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6_371_000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earthRadius * asin(min(1, sqrt($a)));
    }
}
