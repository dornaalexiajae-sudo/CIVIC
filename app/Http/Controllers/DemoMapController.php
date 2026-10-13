<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * DEMO ONLY: reports live in the PHP session as a plain array.
 * Nothing here touches the database.
 */
class DemoMapController extends Controller
{
    private const KEY = 'demo_reports';

    private const CATEGORIES = ['streetlight', 'drainage', 'road', 'tree', 'calamity', 'other'];
    private const STATUSES   = ['pending', 'in_review', 'in_progress', 'resolved', 'rejected'];

    // Names shown in the "View Details" modal.
    private const LABELS = [
        'streetlight' => 'Streetlight',
        'drainage'    => 'Drainage',
        'road'        => 'Road',
        'tree'        => 'Tree',
        'calamity'    => 'Calamity',
        'other'       => 'Other',
    ];

    // Demo crew that "fixed" each kind of report.
    private const CREWS = [
        'streetlight' => 'Electrical Crew A',
        'drainage'    => 'Drainage & Flood Unit',
        'road'        => 'Road Repair Team',
        'tree'        => 'Forestry Response Unit',
        'calamity'    => 'City Response Team',
        'other'       => 'City Response Team',
    ];

    /** Sample reports shown the first time the page is opened. */
    private function seed(): array
    {
        $now = now();
        return [
            ['id' => 1, 'category' => 'streetlight', 'status' => 'pending',     'barangay' => 'Cacao',         'latitude' => 7.3085, 'longitude' => 125.6850, 'location_details' => 'Lamp post is flickering all night', 'landmark' => 'City Hall',        'created_at' => $now->copy()->subDays(1)->toIso8601String(), 'resolved_at' => null],
            ['id' => 2, 'category' => 'drainage',    'status' => 'in_review',   'barangay' => 'J.P. Laurel',   'latitude' => 7.3040, 'longitude' => 125.6800, 'location_details' => 'Clogged canal, floods when it rains', 'landmark' => 'Public Market',     'created_at' => $now->copy()->subDays(2)->toIso8601String(), 'resolved_at' => null],
            ['id' => 3, 'category' => 'road',        'status' => 'in_progress', 'barangay' => 'Gredu',         'latitude' => 7.3120, 'longitude' => 125.6900, 'location_details' => 'Large pothole on the highway',      'landmark' => 'Gas Station',      'created_at' => $now->copy()->subDays(4)->toIso8601String(), 'resolved_at' => null],
            ['id' => 4, 'category' => 'tree',        'status' => 'resolved',    'barangay' => 'New Pandan',    'latitude' => 7.2990, 'longitude' => 125.6770, 'location_details' => 'Fallen branch blocking sidewalk',   'landmark' => 'Elementary School','created_at' => $now->copy()->subDays(7)->toIso8601String(), 'resolved_at' => $now->copy()->subDays(5)->toIso8601String()],
            ['id' => 5, 'category' => 'calamity',    'status' => 'pending',     'barangay' => 'San Francisco', 'latitude' => 7.3150, 'longitude' => 125.6700, 'location_details' => 'Riverbank erosion after heavy rain', 'landmark' => 'Bridge',           'created_at' => $now->copy()->subHours(5)->toIso8601String(), 'resolved_at' => null],
        ];
    }

    private function all(Request $request): array
    {
        if (!$request->session()->has(self::KEY)) {
            $request->session()->put(self::KEY, $this->seed());
        }
        return $request->session()->get(self::KEY, []);
    }

    /**
     * Adds the "View Details" extras to one report: a before photo, an after photo (only when
     * the report is resolved), the crew and a note. These are built on the fly and are NOT saved
     * in the session, so when a report is moved to "Resolved" the after photo appears by itself.
     */
    private function withDetails(array $r): array
    {
        $cat      = $r['category'] ?? 'other';
        $label    = self::LABELS[$cat] ?? 'Other';
        $place    = trim((string) ($r['location_details'] ?? '')) ?: 'Panabo City';
        $resolved = ($r['status'] ?? '') === 'resolved';

        $r['assigned_unit'] = self::CREWS[$cat] ?? 'City Response Team';
        // Real photos: drop files into public/images/demo/ (see demoImage() below).
        // If a file is missing, the generated placeholder picture is used instead.
        $r['before_photo']  = $this->demoImage('before', $cat)
            ?? $this->photoSvg('BEFORE', $label . ' problem', $place, ['#efe4e4', '#dcc6c6'], '#b42318');
        $r['after_photo']   = $resolved
            ? ($this->demoImage('after', $cat)
                ?? $this->photoSvg('AFTER', $label . ' fixed', $place, ['#e4f3e8', '#c9e8d3'], '#16804a'))
            : null;
        $r['field_note']    = $resolved ? 'Repair finished and checked on site by the crew.' : null;

        return $r;
    }

    /**
     * Looks for a real photo in public/images/demo/ and returns its URL (or null if there is none).
     * It tries the category file first, then a general one:
     *   before-streetlight.jpg, then before.jpg   (same for after-...)
     * Allowed endings: .jpg .jpeg .png .webp
     */
    private function demoImage(string $kind, string $category): ?string
    {
        foreach (["{$kind}-{$category}", $kind] as $name) {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $file = "images/demo/{$name}.{$ext}";
                if (file_exists(public_path($file))) {
                    return asset($file);
                }
            }
        }

        return null;
    }

    /** Makes a simple demo "photo" (an SVG picture) and returns it as a data: URL. */
    private function photoSvg(string $tag, string $title, string $subtitle, array $bg, string $accent): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="420" viewBox="0 0 640 420">'
            . '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1">'
            . '<stop offset="0" stop-color="' . $bg[0] . '"/><stop offset="1" stop-color="' . $bg[1] . '"/>'
            . '</linearGradient></defs>'
            . '<rect width="640" height="420" fill="url(#g)"/>'
            . '<rect x="24" y="24" rx="14" width="150" height="44" fill="' . $accent . '"/>'
            . '<text x="99" y="54" font-family="Arial, sans-serif" font-size="22" font-weight="700" fill="#ffffff" text-anchor="middle">' . e($tag) . '</text>'
            . '<text x="320" y="210" font-family="Arial, sans-serif" font-size="34" font-weight="700" fill="#14271e" text-anchor="middle">' . e($title) . '</text>'
            . '<text x="320" y="252" font-family="Arial, sans-serif" font-size="20" fill="#35493d" text-anchor="middle">' . e($subtitle) . '</text>'
            . '<text x="320" y="388" font-family="Arial, sans-serif" font-size="14" fill="#4b5f52" text-anchor="middle">Demo placeholder photo</text>'
            . '</svg>';

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($svg);
    }

    /** GET /map/data */
    public function data(Request $request): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn ($r) => $this->withDetails($r), array_values($this->all($request))),
            'meta' => ['generated_at' => now()->toIso8601String(), 'source' => 'session-demo'],
        ]);
    }

    /** POST /map/demo/reports */
    public function store(Request $request): JsonResponse
    {
        $b = (array) config('panabo.bounds', []);

        $v = $request->validate([
            'category'         => ['required', 'in:' . implode(',', self::CATEGORIES)],
            'barangay'         => ['nullable', 'string', 'max:100'],
            'landmark'         => ['nullable', 'string', 'max:150'],
            'location_details' => ['nullable', 'string', 'max:255'],
            'latitude'         => ['required', 'numeric', 'between:' . ($b['min_lat'] ?? 7.18) . ',' . ($b['max_lat'] ?? 7.42)],
            'longitude'        => ['required', 'numeric', 'between:' . ($b['min_lng'] ?? 125.52) . ',' . ($b['max_lng'] ?? 125.80)],
        ], [
            'latitude.between'  => 'The pin must be inside Panabo City.',
            'longitude.between' => 'The pin must be inside Panabo City.',
        ]);

        $reports = $this->all($request);
        $nextId  = $reports ? max(array_column($reports, 'id')) + 1 : 1;

        $report = [
            'id'               => $nextId,
            'category'         => $v['category'],
            'status'           => 'pending',
            'barangay'         => trim($v['barangay'] ?? ''),
            'latitude'         => (float) $v['latitude'],
            'longitude'        => (float) $v['longitude'],
            'location_details' => trim($v['location_details'] ?? ''),
            'landmark'         => trim($v['landmark'] ?? ''),
            'created_at'       => now()->toIso8601String(),
            'resolved_at'      => null,
        ];

        $reports[] = $report;
        $request->session()->put(self::KEY, $reports);

        return response()->json(['message' => 'Report added (demo).', 'data' => $report], 201);
    }

    /** POST /map/demo/reports/{id}/status */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $v = $request->validate(['status' => ['required', 'in:' . implode(',', self::STATUSES)]]);

        $reports = $this->all($request);
        $found = false;
        foreach ($reports as &$r) {
            if ((int) $r['id'] === $id) {
                $r['status']      = $v['status'];
                $r['resolved_at'] = $v['status'] === 'resolved' ? now()->toIso8601String() : null;
                $found = true;
                break;
            }
        }
        unset($r);

        if (!$found) {
            return response()->json(['message' => 'Report not found.'], 404);
        }

        $request->session()->put(self::KEY, $reports);
        return response()->json(['message' => 'Status updated (demo).']);
    }

    /** POST /map/demo/reset */
    public function reset(Request $request): JsonResponse
    {
        $request->session()->put(self::KEY, $this->seed());
        return response()->json(['message' => 'Demo data reset.']);
    }

    /**
     * GET /map/demo/summary
     *   ?barangay=Cacao                    -> everything in that barangay
     *   ?barangay=__none__                 -> reports with no barangay
     *   ?lat=7.30&lng=125.68&radius=500    -> everything within radius (metres)
     */
    public function summary(Request $request): JsonResponse
    {
        $q = $request->validate([
            'barangay' => ['nullable', 'string', 'max:100'],
            'lat'      => ['nullable', 'numeric', 'between:-90,90'],
            'lng'      => ['nullable', 'numeric', 'between:-180,180'],
            'radius'   => ['nullable', 'numeric', 'between:50,5000'],
        ]);

        $rows = $this->all($request);

        if (!empty($q['barangay'])) {
            $b = $q['barangay'];
            if ($b === '__none__') {
                $rows   = array_filter($rows, fn ($r) => trim((string) ($r['barangay'] ?? '')) === '');
                $label  = 'Barangay not specified';
                $phrase = 'Among reports with no barangay set';
            } else {
                $rows   = array_filter($rows, fn ($r) => ($r['barangay'] ?? '') === $b);
                $label  = 'Barangay ' . $b;
                $phrase = 'In Barangay ' . $b;
            }
        } elseif (isset($q['lat'], $q['lng'])) {
            $radius = (float) ($q['radius'] ?? 500);
            $rows   = array_filter($rows, fn ($r) => $this->distanceM(
                (float) $q['lat'], (float) $q['lng'], (float) $r['latitude'], (float) $r['longitude']
            ) <= $radius);
            $label  = 'Around this spot';
            $phrase = 'Within ' . (int) $radius . ' m of this spot';
        } else {
            return response()->json(['message' => 'Give a barangay or a lat/lng.'], 422);
        }

        $rows = array_values($rows);

        $counts = array_fill_keys(self::STATUSES, 0);
        foreach ($rows as $r) {
            $counts[$r['status']] = ($counts[$r['status']] ?? 0) + 1;
        }

        usort($rows, fn ($a, $b) => strcmp((string) $b['created_at'], (string) $a['created_at']));

        return response()->json([
            'scope_label'  => $label,
            'scope_phrase' => $phrase,
            'total'        => count($rows),
            'resolved'     => $counts['resolved'],
            'unresolved'   => $counts['pending'] + $counts['in_review'] + $counts['in_progress'],
            'counts'       => $counts,
            'items'        => array_map(fn ($r) => [
                'id'       => $r['id'],
                'category' => $r['category'],
                'status'   => $r['status'],
                'barangay' => $r['barangay'] ?? '',
                'landmark' => $r['landmark'] ?? '',
            ], array_slice($rows, 0, 5)),
        ]);
    }

    /** Distance in metres between two lat/lng points (haversine). */
    private function distanceM(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r    = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a    = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $r * asin(min(1, sqrt($a)));
    }
}