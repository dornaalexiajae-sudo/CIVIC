<?php

namespace App\Http\Controllers;

use App\Enums\ReportStatus;
use App\Http\Requests\MapDataRequest;
use App\Http\Requests\NearbyReportsRequest;
use App\Http\Requests\PlaceSearchRequest;
use App\Models\Report;
use App\Services\BarangayLocator;
use App\Services\PlaceSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class MapController extends Controller
{
    /** Distance (metres) within which an open report counts as "already reported nearby". */
    public const NEARBY_RADIUS_M = 150;

    /** Most pins the map draws in one response. */
    public const MAX_PINS = 2000;

    /** Most search words used; extra words are ignored. */
    public const MAX_SEARCH_TOKENS = 8;

    /**
     * Public map data, filtered by barangay, category, status group and search text.
     * Only safe fields are selected; no name, phone, IP or photo path.
     *
     * Counts let the page label each option with what it would show: status counts ignore the
     * status filter, category counts ignore the category filter, barangay counts ignore the barangay.
     */
    public function data(MapDataRequest $request): JsonResponse
    {
        $filters = $request->filters();
        $tokens = $this->searchTokens($filters['q']);

        $reports = $this->filteredQuery($filters, $tokens)
            ->latest()
            ->limit(self::MAX_PINS)
            ->get([
                'id',
                'reference_code',
                'category',
                'description', // only read to title "Other" reports; never in the JSON
                'status',
                'barangay',
                'latitude',
                'longitude',
                'location_details',
                'landmark',
                'created_at',
                'resolved_at',
            ])
            ->map(fn (Report $report) => $this->publicRow($report));

        return response()
            ->json([
                'data' => $reports,
                'meta' => [
                    'generated_at' => now()->toIso8601String(),
                    'count' => $reports->count(),
                    'filters' => $filters,
                    'counts' => [
                        'status' => $this->statusCounts($filters, $tokens),
                        'category' => $this->categoryCounts($filters, $tokens),
                        'barangay' => $this->barangayCounts($filters, $tokens),
                    ],
                ],
            ])
            ->header('Cache-Control', 'no-store');
    }

    /**
     * Public (not rejected) reports inside Panabo that match the filters, minus any filter named in $ignore.
     *
     * @param  array{barangay: ?string, category: ?string, status: string, q: string}  $filters
     * @param  list<string>  $tokens
     * @param  list<string>  $ignore  'barangay', 'category' and/or 'status'
     * @return Builder<Report>
     */
    private function filteredQuery(array $filters, array $tokens, array $ignore = []): Builder
    {
        $bounds = (array) config('panabo.bounds');

        $query = Report::query()
            ->where('status', '!=', ReportStatus::Rejected->value)
            ->whereBetween('latitude', [$bounds['min_lat'], $bounds['max_lat']])
            ->whereBetween('longitude', [$bounds['min_lng'], $bounds['max_lng']]);

        if ($filters['barangay'] !== null && ! in_array('barangay', $ignore, true)) {
            if ($filters['barangay'] === MapDataRequest::NO_BARANGAY) {
                $query->where(fn (Builder $q) => $q->whereNull('barangay')->orWhere('barangay', ''));
            } else {
                $query->where('barangay', $filters['barangay']);
            }
        }

        if ($filters['category'] !== null && ! in_array('category', $ignore, true)) {
            $query->where('category', $filters['category']);
        }

        if ($filters['status'] !== 'all' && ! in_array('status', $ignore, true)) {
            $query->when(
                $filters['status'] === 'solved',
                fn (Builder $q) => $q->where('status', ReportStatus::Resolved->value),
                fn (Builder $q) => $q->where('status', '!=', ReportStatus::Resolved->value),
            );
        }

        foreach ($tokens as $token) {
            $this->applySearchToken($query, $token);
        }

        return $query;
    }

    /**
     * One search word must match the barangay, street details, landmark, reference code,
     * category or resident status wording. "jplaurel" also matches "J.P. Laurel".
     *
     * @param  Builder<Report>  $query
     */
    private function applySearchToken(Builder $query, string $token): void
    {
        $like = '%'.$token.'%'; // tokens are [a-z0-9] only, so no LIKE wildcards can slip in

        $categories = array_keys(array_filter(
            Report::CATEGORIES,
            fn (string $label, string $key) => str_contains($key.' '.$this->normalizeText($label), $token),
            ARRAY_FILTER_USE_BOTH,
        ));

        $statuses = array_keys(array_filter(
            Report::STATUS_LABELS,
            fn (string $label) => str_contains($this->normalizeText($label), $token),
        ));

        $query->where(function (Builder $q) use ($like, $categories, $statuses) {
            foreach (['barangay', 'location_details', 'landmark', 'reference_code'] as $column) {
                $q->orWhere($column, 'like', $like)
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(LOWER({$column}), '.', ''), ' ', ''), '-', '') LIKE ?", [$like]);
            }

            if ($categories !== []) {
                $q->orWhereIn('category', $categories);
            }

            if ($statuses !== []) {
                $q->orWhereIn('status', $statuses);
            }
        });
    }

    /**
     * Search text split into lowercase ASCII words ("J.P. Laurel, Niño" -> ["j", "p", "laurel", "nino"]).
     *
     * @return list<string>
     */
    private function searchTokens(string $text): array
    {
        $words = array_values(array_filter(explode(' ', $this->normalizeText($text))));

        return array_slice(array_values(array_unique($words)), 0, self::MAX_SEARCH_TOKENS);
    }

    private function normalizeText(string $text): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii($text))));
    }

    /**
     * @param  array{barangay: ?string, category: ?string, status: string, q: string}  $filters
     * @param  list<string>  $tokens
     * @return array{all: int, unrepaired: int, solved: int}
     */
    private function statusCounts(array $filters, array $tokens): array
    {
        $row = $this->filteredQuery($filters, $tokens, ['status'])
            ->toBase()
            ->selectRaw('COUNT(*) AS total, COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) AS solved', [
                ReportStatus::Resolved->value,
            ])
            ->first();

        $total = (int) ($row->total ?? 0);
        $solved = (int) ($row->solved ?? 0);

        return ['all' => $total, 'unrepaired' => $total - $solved, 'solved' => $solved];
    }

    /**
     * Reports per category key, every category present (0 when none), plus 'all'.
     *
     * @param  array{barangay: ?string, category: ?string, status: string, q: string}  $filters
     * @param  list<string>  $tokens
     * @return array<string, int>
     */
    private function categoryCounts(array $filters, array $tokens): array
    {
        $found = $this->filteredQuery($filters, $tokens, ['category'])
            ->toBase()
            ->selectRaw('category, COUNT(*) AS total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $counts = ['all' => (int) $found->sum()];
        foreach (array_keys(Report::CATEGORIES) as $key) {
            $counts[$key] = (int) ($found[$key] ?? 0);
        }

        return $counts;
    }

    /**
     * Reports per barangay name; reports with no barangay are counted under NO_BARANGAY.
     *
     * @param  array{barangay: ?string, category: ?string, status: string, q: string}  $filters
     * @param  list<string>  $tokens
     * @return array<string, int>
     */
    private function barangayCounts(array $filters, array $tokens): array
    {
        $counts = [];

        $this->filteredQuery($filters, $tokens, ['barangay'])
            ->toBase()
            ->selectRaw('barangay, COUNT(*) AS total')
            ->groupBy('barangay')
            ->get()
            ->each(function (object $row) use (&$counts) {
                $name = trim((string) $row->barangay) === '' ? MapDataRequest::NO_BARANGAY : (string) $row->barangay;
                $counts[$name] = ($counts[$name] ?? 0) + (int) $row->total;
            });

        return $counts;
    }

    /** Barangay and street for a map pin, so the report form can fill them in (nulls when unknown). */
    public function place(NearbyReportsRequest $request, BarangayLocator $locator): JsonResponse
    {
        return response()->json($locator->locate(
            (float) $request->validated('latitude'),
            (float) $request->validated('longitude'),
        ));
    }

    /** Where a place typed in the map's search bar is, inside Panabo ('place' is null when not found). */
    public function searchPlace(PlaceSearchRequest $request, PlaceSearch $places): JsonResponse
    {
        return response()->json(['place' => $places->find((string) $request->validated('q'))]);
    }

    /** Open (not resolved, not rejected) reports within NEARBY_RADIUS_M of a point, nearest first. */
    public function nearby(NearbyReportsRequest $request): JsonResponse
    {
        $lat = (float) $request->validated('latitude');
        $lng = (float) $request->validated('longitude');

        // Cheap bounding box first (1 degree latitude ~ 111 km), exact distance after.
        $dLat = self::NEARBY_RADIUS_M / 111_000;
        $dLng = $dLat / max(cos(deg2rad($lat)), 0.01);

        $reports = Report::query()
            ->active()
            ->whereBetween('latitude', [$lat - $dLat, $lat + $dLat])
            ->whereBetween('longitude', [$lng - $dLng, $lng + $dLng])
            ->limit(50)
            ->get([
                'id', 'reference_code', 'category', 'description', 'status', 'barangay', 'latitude', 'longitude',
                'location_details', 'landmark', 'created_at', 'resolved_at',
            ])
            ->map(fn (Report $report) => $this->publicRow($report) + [
                'distance_m' => (int) round($this->distanceInMetres($lat, $lng, $report->latitude, $report->longitude)),
            ])
            ->filter(fn (array $row) => $row['distance_m'] <= self::NEARBY_RADIUS_M)
            ->sortBy('distance_m')
            ->take(5)
            ->values();

        return response()->json(['data' => $reports, 'radius_m' => self::NEARBY_RADIUS_M]);
    }

    /**
     * @return array<string, mixed>
     */
    private function publicRow(Report $report): array
    {
        return [
            'id' => $report->id,
            'reference_code' => $report->reference_code,
            'category' => $report->category,
            'category_label' => $report->category_label,
            'status' => $report->status,
            'status_label' => $report->public_status_label,
            'barangay' => $report->barangay,
            'landmark' => $report->landmark,
            'location_details' => $report->location_details,
            'latitude' => $report->latitude,
            'longitude' => $report->longitude,
            'created_at' => $report->created_at?->toIso8601String(),
            'resolved_at' => $report->resolved_at?->toIso8601String(),
        ];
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
