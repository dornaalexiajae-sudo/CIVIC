<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Finds a place typed in the public map's search bar (barangay, street, landmark) with an
 * OpenStreetMap (Nominatim) lookup, limited to Panabo City, so the map can move there.
 *
 * Runs only when config('panabo.verify_with_osm') is on (off in tests), and never throws:
 * when the service is slow or down the map simply stays where it is.
 */
class PlaceSearch
{
    /**
     * @return array{label: string, latitude: float, longitude: float, bounds: ?array{0: array{0: float, 1: float}, 1: array{0: float, 1: float}}}|null
     */
    public function find(string $query): ?array
    {
        $query = trim((string) preg_replace('/\s+/', ' ', $query));

        if ($query === '' || ! config('panabo.verify_with_osm')) {
            return null;
        }

        $key = 'panabo.search.'.md5(Str::lower($query));
        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached['place'];
        }

        $place = $this->lookup($query);
        if ($place === false) {
            return null; // service failed: do not remember the miss
        }

        Cache::put($key, ['place' => $place], $place ? now()->addDays(30) : now()->addDay());

        return $place;
    }

    /**
     * @return array{label: string, latitude: float, longitude: float, bounds: ?array{0: array{0: float, 1: float}, 1: array{0: float, 1: float}}}|null|false
     *                                                                                                                                                        false when the service could not be reached
     */
    private function lookup(string $query): array|null|false
    {
        $bounds = (array) config('panabo.bounds');

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    // OpenStreetMap's usage policy asks for an identifying User-Agent (same as BarangayLocator).
                    'User-Agent' => config('app.name', 'CivicPatrol').' ('.(config('panabo.contact_email') ?: 'no-contact-set').')',
                    'Accept-Language' => 'en',
                ])
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'jsonv2',
                    'q' => $query.', Panabo City, Davao del Norte',
                    'countrycodes' => 'ph',
                    // viewbox is left,top,right,bottom; bounded=1 keeps results inside it.
                    'viewbox' => implode(',', [$bounds['min_lng'], $bounds['max_lat'], $bounds['max_lng'], $bounds['min_lat']]),
                    'bounded' => 1,
                    'limit' => 1,
                ]);

            if (! $response->ok()) {
                return false;
            }

            $hit = $response->json('0');
        } catch (\Throwable) {
            return false;
        }

        if (! is_array($hit) || ! isset($hit['lat'], $hit['lon'])) {
            return null;
        }

        $lat = (float) $hit['lat'];
        $lng = (float) $hit['lon'];

        if ($lat < $bounds['min_lat'] || $lat > $bounds['max_lat'] || $lng < $bounds['min_lng'] || $lng > $bounds['max_lng']) {
            return null;
        }

        // Nominatim boundingbox is [south, north, west, east] as strings.
        $box = $hit['boundingbox'] ?? null;
        $placeBounds = (is_array($box) && count($box) === 4)
            ? [[(float) $box[0], (float) $box[2]], [(float) $box[1], (float) $box[3]]]
            : null;

        return [
            'label' => Str::limit((string) ($hit['display_name'] ?? $query), 120),
            'latitude' => $lat,
            'longitude' => $lng,
            'bounds' => $placeBounds,
        ];
    }
}
