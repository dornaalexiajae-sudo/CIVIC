<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class MapController extends Controller
{
    /** Public map data. Only safe fields are selected; no name, phone, IP or photo path. */
    public function data(): JsonResponse
    {
        $reports = Report::query()
            ->where('status', '!=', 'rejected')
            ->latest()
            ->limit(2000)
            ->get([
                'id',
                'category',
                'status',
                'barangay',
                'latitude',
                'longitude',
                'location_details',
                'landmark',
                'created_at',
                'resolved_at',
            ]);

        return response()
            ->json([
                'data' => $reports,
                'meta' => ['generated_at' => now()->toIso8601String(), 'count' => $reports->count()],
            ])
            ->header('Cache-Control', 'no-store');
    }
    public function show(int $id): JsonResponse
    {
        $r = Report::with(['updates' => fn($q) => $q->oldest()])
            ->where('status', '!=', 'rejected')
            ->findOrFail($id);

        return response()->json([
            'id'            => $r->id,
            'ticket'        => sprintf('CP-%06d', $r->id), // display number, not the tracking code
            'status'        => $r->status,
            'category'      => $r->category,
            'category_label' => $r->category_label,
            'barangay'      => $r->barangay,
            'location'      => $r->location_details,
            'landmark'      => $r->landmark,
            'description'   => $r->description,
            'assigned_unit' => $r->assigned_unit,
            'reported_at'   => $r->created_at,
            'resolved_at'   => $r->resolved_at,
            'before_photo' => $r->photo_path ? asset('storage/' . $r->photo_path) : null,
            'after_photo'  => $r->after_photo_path ? asset('storage/' . $r->after_photo_path) : null,
            'timeline'      => $r->updates->map(fn($u) => [
                'title' => $u->title,
                'note'  => $u->note,
                'at'    => $u->created_at,
            ]),
        ])->header('Cache-Control', 'no-store');
    }
}
