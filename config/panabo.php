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
];
