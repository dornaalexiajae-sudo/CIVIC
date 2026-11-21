<?php

namespace App\Services;

use App\Models\Report;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Turns a map pin into the report form's Barangay and Location details, using an OpenStreetMap
 * (Nominatim) reverse lookup. The barangay is only returned when it matches a name in
 * config/barangays.php, so the form never gets a value the server would reject.
 *
 * Runs only when config('panabo.verify_with_osm') is on (off in tests), and never throws: when the
 * service is slow or down the form simply stays as the resident left it.
 */
class BarangayLocator
{
    /** OSM address parts that can hold a barangay name, most specific first. */
    private const AREA_KEYS = ['village', 'suburb', 'quarter', 'city_district', 'neighbourhood', 'hamlet', 'residential'];

    /** OSM address parts that name a place someone would recognise (a school, market, shop...), most specific first. */
    private const LANDMARK_KEYS = [
        'amenity', 'shop', 'tourism', 'leisure', 'office', 'healthcare', 'school', 'college', 'university',
        'hospital', 'place_of_worship', 'marketplace',
    ];

    /**
     * @return array{barangay: ?string, details: ?string, landmark: ?string}
     */
    public function locate(float $lat, float $lng): array
    {
        $empty = ['barangay' => null, 'details' => null, 'landmark' => null];
        $known = $this->knownPlace($lat, $lng);

        if (! config('panabo.verify_with_osm')) {
            return $known === null ? $empty : $this->withKnownPlace($empty, $known);
        }

        $address = $this->reverse($lat, $lng);
        $place = $address === null ? $empty : $this->fromAddress($address);

        if ($known !== null) {
            return $this->withKnownPlace($place, $known);
        }

        // OpenStreetMap is slow, down, or does not name a barangay here: use the closest logged report's.
        $place['barangay'] ??= $this->nearestReportBarangay($lat, $lng);

        return $place;
    }

    /**
     * The configured subdivision (config/panabo.php 'known_places') the pin is inside, nearest centre first.
     *
     * @return array{name: string, barangay: string}|null
     */
    private function knownPlace(float $lat, float $lng): ?array
    {
        $best = null;
        $bestDistance = INF;

        foreach ((array) config('panabo.known_places', []) as $candidate) {
            $dLat = deg2rad($candidate['lat'] - $lat);
            $dLng = deg2rad($candidate['lng'] - $lng);
            $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat)) * cos(deg2rad($candidate['lat'])) * sin($dLng / 2) ** 2;
            $metres = 6_371_000 * 2 * asin(min(1, sqrt($a)));

            if ($metres <= $candidate['radius_m'] && $metres < $bestDistance) {
                $best = $candidate;
                $bestDistance = $metres;
            }
        }

        return $best === null ? null : ['name' => $best['name'], 'barangay' => $best['barangay']];
    }

    /**
     * @param  array{barangay: ?string, details: ?string, landmark: ?string}  $place
     * @param  array{name: string, barangay: string}  $known
     * @return array{barangay: ?string, details: ?string, landmark: ?string}
     */
    private function withKnownPlace(array $place, array $known): array
    {
        $place['barangay'] = $known['barangay'];
        $place['details'] = Str::limit(implode(', ', array_filter([$place['details'], $known['name']])), 255, '');

        return $place;
    }

    /** Barangay of the closest report within about 1 km of the pin, or null when there is none. */
    private function nearestReportBarangay(float $lat, float $lng): ?string
    {
        $span = 0.009; // ~1 km of latitude; longitude is close enough at Panabo's latitude for a fallback

        $nearest = Report::query()
            ->whereNotNull('barangay')
            ->whereIn('barangay', config('barangays'))
            ->whereBetween('latitude', [$lat - $span, $lat + $span])
            ->whereBetween('longitude', [$lng - $span, $lng + $span])
            ->get(['barangay', 'latitude', 'longitude'])
            ->sortBy(fn (Report $report) => ($report->latitude - $lat) ** 2 + ($report->longitude - $lng) ** 2)
            ->first();

        return $nearest?->barangay;
    }

    /**
     * Reads a Nominatim address block. Public so the matching can be tested without the network.
     *
     * @param  array<string, string>  $address
     * @return array{barangay: ?string, details: ?string, landmark: ?string}
     */
    public function fromAddress(array $address): array
    {
        $barangay = null;
        foreach (self::AREA_KEYS as $key) {
            if (isset($address[$key]) && ($barangay = $this->matchBarangay($address[$key]))) {
                break;
            }
        }

        // Street first, then the purok / sitio / subdivision if OSM names one that is not the barangay itself.
        $parts = [];
        if (! empty($address['road'])) {
            $parts[] = trim(($address['house_number'] ?? '').' '.$address['road']);
        }
        foreach (['hamlet', 'neighbourhood', 'residential', 'quarter'] as $key) {
            $name = $address[$key] ?? null;
            if ($name && ! $this->matchBarangay($name) && ! in_array($name, $parts, true)) {
                $parts[] = $name;
                break;
            }
        }

        $details = $parts === [] ? null : Str::limit(implode(', ', $parts), 255, '');

        $landmark = null;
        foreach (self::LANDMARK_KEYS as $key) {
            $name = trim((string) ($address[$key] ?? ''));
            // A real name starts with a capital; OSM tag values ("yes", "school") are lower case.
            if ($name !== '' && ctype_upper($name[0])) {
                $landmark = Str::limit($name, 150, '');
                break;
            }
        }

        return ['barangay' => $barangay, 'details' => $details, 'landmark' => $landmark];
    }

    /** The official barangay name (config/barangays.php) an OSM place name refers to, or null. */
    public function matchBarangay(string $name): ?string
    {
        $wanted = $this->normalise($name);
        if ($wanted === '') {
            return null;
        }

        foreach (config('barangays') as $official) {
            if (in_array($wanted, $this->keysFor($official), true)) {
                return $official;
            }
        }

        return null;
    }

    /**
     * Ways OSM may spell an official name: "New Malaga (Dalisay)" matches "New Malaga" and "Dalisay";
     * "Gredu (Poblacion)" matches "Gredu" (and "Poblacion" alone is too vague to match anything).
     *
     * @return list<string>
     */
    private function keysFor(string $official): array
    {
        $keys = [$this->normalise($official), $this->normalise(preg_replace('/\s*\(.*\)\s*/', ' ', $official))];

        if (preg_match('/\(([^)]+)\)/', $official, $m) && ! Str::contains(Str::lower($m[1]), 'poblacion')) {
            $keys[] = $this->normalise($m[1]);
        }

        return array_values(array_unique(array_filter($keys)));
    }

    /** Lower case, accents off, "Sto."/"Sta." spelled out, "Barangay"/"Brgy." and punctuation dropped. */
    private function normalise(string $name): string
    {
        $name = Str::lower(Str::ascii($name));
        $name = preg_replace('/\b(barangay|brgy)\b\.?/', ' ', $name);
        $name = preg_replace(['/\bsto\b\.?/', '/\bsta\b\.?/'], ['santo', 'santa'], $name);

        return preg_replace('/[^a-z0-9]+/', '', $name) ?? '';
    }

    /**
     * @return array<string, string>|null
     */
    private function reverse(float $lat, float $lng): ?array
    {
        // ~11 m cells: neighbours on the same street share one lookup.
        $key = 'panabo.place.'.round($lat, 4).','.round($lng, 4);

        $cached = Cache::get($key);
        if (is_array($cached)) {
            return $cached;
        }

        try {
            $response = Http::timeout(4)
                ->withHeaders([
                    // OpenStreetMap's usage policy asks for an identifying User-Agent (same as PanaboLocationChecker).
                    'User-Agent' => config('app.name', 'CivicPatrol').' ('.(config('panabo.contact_email') ?: 'no-contact-set').')',
                    'Accept-Language' => 'en',
                ])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2',
                    'lat' => $lat,
                    'lon' => $lng,
                    'zoom' => 18,
                    'addressdetails' => 1,
                ]);

            if (! $response->ok()) {
                return null;
            }

            $address = array_filter((array) $response->json('address', []), 'is_string');
        } catch (\Throwable) {
            return null;
        }

        Cache::put($key, $address, now()->addDays(30));

        return $address;
    }
}
