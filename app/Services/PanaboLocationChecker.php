<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Decides whether a pinned or GPS location is inside Panabo City.
 *
 * Three layers, strongest last:
 *  1. Bounding box from config('panabo.bounds')                      (always on)
 *  2. Boundary polygon from config('panabo.boundary'), if provided   (optional)
 *  3. OpenStreetMap reverse lookup of the city/municipality name     (config('panabo.verify_with_osm'))
 *
 * Layer 3 never blocks people if the lookup service is down: it only rejects
 * when OpenStreetMap clearly names a different city or municipality.
 */
class PanaboLocationChecker
{
    public const MSG_OUTSIDE = 'That spot is outside Panabo City. Reports are only accepted inside the city.';

    /** @return array{inside: bool, reason: string|null, message: string|null, place: string|null} */
    public function check(float $lat, float $lng): array
    {
        if (! $this->inBounds($lat, $lng)) {
            return $this->reject('outside_bounds', self::MSG_OUTSIDE);
        }

        $polygon = config('panabo.boundary');
        if (is_array($polygon) && count($polygon) >= 3 && ! $this->inPolygon($lat, $lng, $polygon)) {
            return $this->reject('outside_boundary', self::MSG_OUTSIDE);
        }

        if (config('panabo.verify_with_osm', false)) {
            $place = $this->lookupPlace($lat, $lng);

            if ($place && ! $place['is_panabo']) {
                return $this->reject(
                    'other_place',
                    'That spot appears to be in '.$place['name'].', which is outside Panabo City. Reports are only accepted inside Panabo City.',
                    $place['name']
                );
            }
        }

        return ['inside' => true, 'reason' => null, 'message' => null, 'place' => null];
    }

    /** Offline check only (bounding box + boundary polygon): is this point inside Panabo City? */
    public function withinBoundary(float $lat, float $lng): bool
    {
        if (! $this->inBounds($lat, $lng)) {
            return false;
        }

        $polygon = config('panabo.boundary');

        return ! (is_array($polygon) && count($polygon) >= 3) || $this->inPolygon($lat, $lng, $polygon);
    }

    private function reject(string $reason, string $message, ?string $place = null): array
    {
        return ['inside' => false, 'reason' => $reason, 'message' => $message, 'place' => $place];
    }

    private function inBounds(float $lat, float $lng): bool
    {
        $b = (array) config('panabo.bounds', []);

        if (! isset($b['min_lat'], $b['max_lat'], $b['min_lng'], $b['max_lng'])) {
            return false; // no limits configured: refuse rather than accept the whole world
        }

        return $lat >= $b['min_lat'] && $lat <= $b['max_lat']
            && $lng >= $b['min_lng'] && $lng <= $b['max_lng'];
    }

    /** Ray casting. $polygon is a list of [lat, lng] pairs. */
    private function inPolygon(float $lat, float $lng, array $polygon): bool
    {
        $inside = false;
        $n = count($polygon);

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            [$latI, $lngI] = $polygon[$i];
            [$latJ, $lngJ] = $polygon[$j];

            if ((($latI > $lat) !== ($latJ > $lat))
                && ($lng < ($lngJ - $lngI) * ($lat - $latI) / ($latJ - $latI) + $lngI)) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    /** @return array{is_panabo: bool, name: string}|null  null = could not tell */
    private function lookupPlace(float $lat, float $lng): ?array
    {
        $key = 'panabo.geo.'.round($lat, 4).','.round($lng, 4);

        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(4)
                ->withHeaders([
                    // OpenStreetMap's usage policy asks for an identifying User-Agent.
                    'User-Agent' => config('app.name', 'CivicPatrol').' ('.(config('panabo.contact_email') ?: 'no-contact-set').')',
                    'Accept-Language' => 'en',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 12,
                    'addressdetails' => 1,
                ]);

            if (! $response->ok()) {
                return null;
            }

            $address = (array) $response->json('address', []);
        } catch (\Throwable $e) {
            return null; // service down: do not block the report
        }

        $names = array_values(array_filter([
            $address['city'] ?? null,
            $address['municipality'] ?? null,
            $address['town'] ?? null,
        ]));

        if ($names === []) {
            return null; // OpenStreetMap did not name a city here: cannot tell
        }

        $isPanabo = false;
        foreach ($names as $name) {
            if (stripos($name, 'panabo') !== false) {
                $isPanabo = true;
                break;
            }
        }

        $result = ['is_panabo' => $isPanabo, 'name' => $names[0]];
        Cache::put($key, $result, now()->addDays(30));

        return $result;
    }
}
