<?php

return [
    /*
     * Quick first filter: the rectangle around the boundary below (its extent, rounded outward).
     * Request validation and map limits use it; the polygon then decides exactly.
     */
    'bounds' => [
        'min_lat' => 7.220,
        'max_lat' => 7.452,
        'min_lng' => 125.546,
        'max_lng' => 125.740,
    ],

    'verify_with_osm' => env('PANABO_VERIFY_OSM', true),
    'contact_email' => env('PANABO_CONTACT_EMAIL'),   // OpenStreetMap asks for a contact in requests

    /*
     * Panabo City's administrative boundary, [lat, lng] points (OpenStreetMap relation 11768007,
     * simplified to ~30 m; see resources/geo/panabo-boundary.json for the source). Used by
     * PanaboLocationChecker on submit and by the report form on every pin move.
     */
    'boundary' => json_decode((string) file_get_contents(__DIR__.'/../resources/geo/panabo-boundary.json'), true)['points'] ?? null,

    'outside_places' => ['carmen', 'tagum', 'santo tomas'],

    /*
     * Subdivisions whose barangay OpenStreetMap gets wrong or does not know. A pin inside the circle
     * (centre + radius in metres) gets this barangay and subdivision name instead of OSM's answer.
     * Add a line when a resident reports the autofill is wrong for a place.
     */
    'known_places' => [
        ['name' => 'Golden Heights Subdivision', 'barangay' => 'New Visayas', 'lat' => 7.32882, 'lng' => 125.67024, 'radius_m' => 300],
    ],
];
