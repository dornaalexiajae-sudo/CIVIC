<?php

namespace App\Http\Controllers;

use App\Http\Requests\NearbyReportsRequest;
use App\Models\Report;
use Illuminate\Http\JsonResponse;

class MapController extends Controller
{
    /** Distance (metres) within which an open report counts as "already reported nearby". */
    public const NEARBY_RADIUS_M = 150;

    /** Public map data. Only safe fields are selected; no name, phone, IP or photo path. */
    public function data(): JsonResponse
    {
        $reports = Report::query()
            ->where('status', '!=', 'rejected')
            ->latest()
            ->limit(2000)
            ->get([
                'id',
                'reference_code',
                'category',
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
                'meta' => ['generated_at' => now()->toIso8601String(), 'count' => $reports->count()],
            ])
            ->header('Cache-Control', 'no-store');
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
            ->whereIn('status', ['pending', 'in_review', 'in_progress'])
            ->whereBetween('latitude', [$lat - $dLat, $lat + $dLat])
            ->whereBetween('longitude', [$lng - $dLng, $lng + $dLng])
            ->limit(50)
            ->get([
                'id', 'reference_code', 'category', 'status', 'barangay', 'latitude', 'longitude',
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
