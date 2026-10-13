<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;

class MapController extends Controller
{
    // Statuses shown on the public map. Rejected reports stay hidden.
    private const PUBLIC_STATUSES = ['pending', 'in_review', 'in_progress', 'resolved'];

    public function index()
    {
        return view('map');
    }

    public function data(): JsonResponse
    {
        // Same Panabo City box the report form uses (config/panabo.php).
        $b = (array) config('panabo.bounds', []);

        $reports = Report::query()
            ->whereIn('status', self::PUBLIC_STATUSES)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->when(isset($b['min_lat'], $b['max_lat'], $b['min_lng'], $b['max_lng']), fn ($q) => $q
                ->whereBetween('latitude', [$b['min_lat'], $b['max_lat']])
                ->whereBetween('longitude', [$b['min_lng'], $b['max_lng']]))
            ->latest()
            ->limit(1000)
            ->get([
                'id', 'category', 'status', 'barangay',
                'latitude', 'longitude', 'location_details', 'landmark',
                'created_at', 'resolved_at',
            ]);

        // No description, contact details, photo or reference code leaves the server.
        return response()
            ->json([
                'data' => $reports,
                'meta' => ['count' => $reports->count(), 'generated_at' => now()->toIso8601String()],
            ])
            ->header('Cache-Control', 'no-store');
    }
}