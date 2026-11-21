<?php

namespace App\Services;

/**
 * Compares the pin a resident set with where the photo was actually taken.
 * When they are farther apart than config('reports.photo_location.tolerance_m'), the photo's
 * location is the one that counts and the pin is disregarded.
 */
class PhotoLocationMatcher
{
    /**
     * @return array{latitude: float, longitude: float, overridden: bool}
     */
    public function reconcile(float $pinLat, float $pinLng, ?float $photoLat, ?float $photoLng): array
    {
        if ($photoLat === null || $photoLng === null || $this->metresBetween($pinLat, $pinLng, $photoLat, $photoLng) <= $this->tolerance()) {
            return ['latitude' => $pinLat, 'longitude' => $pinLng, 'overridden' => false];
        }

        return ['latitude' => $photoLat, 'longitude' => $photoLng, 'overridden' => true];
    }

    public function metresBetween(float $latA, float $lngA, float $latB, float $lngB): float
    {
        $dLat = deg2rad($latB - $latA);
        $dLng = deg2rad($lngB - $lngA);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($latA)) * cos(deg2rad($latB)) * sin($dLng / 2) ** 2;

        return 2 * 6_371_000 * asin(min(1, sqrt($a)));
    }

    private function tolerance(): int
    {
        return (int) config('reports.photo_location.tolerance_m');
    }
}
