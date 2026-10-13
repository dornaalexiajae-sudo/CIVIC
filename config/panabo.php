<?php




return [
    /*
     * DEMO ONLY: a coarse bounding rectangle aligned with the view's fallback.
     * Replace this with the city's authoritative boundary polygon for production.
     */
    'bounds' => [
        'min_lat' => 7.20,
        'max_lat' => 7.42,
        'min_lng' => 125.55,
        'max_lng' => 125.80,
    ],


    'verify_with_osm' => env('PANABO_VERIFY_OSM', true),
    'contact_email'   => env('PANABO_CONTACT_EMAIL'),   // OpenStreetMap asks for a contact in requests
    'boundary'        => null,                          // optional: list of [lat, lng] points tracing Panabo's border

    'outside_places' => ['carmen', 'tagum', 'santo tomas'],
];
