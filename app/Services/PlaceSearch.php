<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Finds a place typed in a location search bar (barangay, subdivision, street, landmark) with an
 * OpenStreetMap (Nominatim) lookup, limited to Panabo City, so the map can move there and the
 * report form can pick the matching barangay.
 *
 * A hit counts only when it falls inside Panabo's border (bounding box and boundary polygon).
 * Runs only when config('panabo.verify_with_osm') is on (off in tests), and never throws: when the
 * service is slow or down the map simply stays where it is.
 */
class PlaceSearch
{
    /** How many hits to ask for, so a match outside Panabo does not hide a match inside it. */
    private const CANDIDATES = 5;

    public function __construct(
        private readonly BarangayLocator $barangays,
        private readonly PanaboLocationChecker $city,
    ) {}

    /**
     * @return array{label: string, latitude: float, longitude: float, bounds: ?array{0: array{0: float, 1: float}, 1: array{0: float, 1: float}}, barangay: ?string, details: ?string}|null
     */
    public function find(string $query): ?array
    {
        $query = trim((string) preg_replace('/\s+/', ' ', $query));

        if ($query === '' || ! config('panabo.verify_with_osm')) {
            return null;
        }

        $key = 'panabo.search.v2.'.md5(Str::lower($query));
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
     * @return array{label: string, latitude: float, longitude: float, bounds: ?array{0: array{0: float, 1: float}, 1: array{0: float, 1: float}}, barangay: ?string, details: ?string}|null|false
     *                                                                                                                                                                                             false when the service could not be reached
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
                    'addressdetails' => 1,
                    'limit' => self::CANDIDATES,
                ]);

            if (! $response->ok()) {
                return false;
            }

            $hits = (array) $response->json();
        } catch (\Throwable) {
            return false;
        }

        foreach ($hits as $hit) {
            if (is_array($hit) && isset($hit['lat'], $hit['lon'])
                && $this->city->withinBoundary((float) $hit['lat'], (float) $hit['lon'])) {
                return $this->describe($hit, $query);
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $hit
     * @return array{label: string, latitude: float, longitude: float, bounds: ?array{0: array{0: float, 1: float}, 1: array{0: float, 1: float}}, barangay: ?string, details: ?string}
     */
    private function describe(array $hit, string $query): array
    {
        $lat = (float) $hit['lat'];
        $lng = (float) $hit['lon'];

        // Nominatim boundingbox is [south, north, west, east] as strings.
        $box = $hit['boundingbox'] ?? null;
        $placeBounds = (is_array($box) && count($box) === 4)
            ? [[(float) $box[0], (float) $box[2]], [(float) $box[1], (float) $box[3]]]
            : null;

        $address = array_filter((array) ($hit['address'] ?? []), 'is_string');
        $fromAddress = $this->barangays->fromAddress($address);

        // The barangay the place sits in: OSM's address first, then the typed name itself (a barangay
        // search), then the same lookup the map pin uses (OSM reverse, nearest logged report).
        $barangay = $fromAddress['barangay']
            ?? $this->barangays->matchBarangay($query)
            ?? $this->barangays->locate($lat, $lng)['barangay'];

        return [
            'label' => Str::limit((string) ($hit['display_name'] ?? $query), 120),
            'latitude' => $lat,
            'longitude' => $lng,
            'bounds' => $placeBounds,
            'barangay' => $barangay,
            'details' => $fromAddress['details'],
        ];
    }
}
