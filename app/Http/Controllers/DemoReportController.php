<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;



use Illuminate\Support\Facades\Validator;


class DemoReportController extends Controller
{

/** Return this browser session's demo report summaries as JSON. */
    public function index(Request $request)
    {
        $reports = $request->session()->get('civic_demo_reports', []);

        if (!is_array($reports)) {
            $reports = [];
        }

        return response()->json(array_values(array_filter($reports, 'is_array')));
    }

    /** Validate and save a demo report in the session (no database write). */
    public function store(Request $request)
    {
        $bounds = config('panabo.bounds', [
            'min_lat' => 7.20,
            'max_lat' => 7.42,
            'min_lng' => 125.55,
            'max_lng' => 125.80,
        ]);

        $validator = Validator::make($request->all(), [
            'category' => ['required', 'string', 'in:streetlight,drainage,road,tree,calamity,other'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'barangay' => ['nullable', 'string', 'max:80'],
            'location_details' => ['nullable', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:150'],
            'asset_tag' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9][A-Za-z0-9\-_\/ ]{0,29}$/'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'full_name' => ['nullable', 'string', 'max:100', 'regex:/^[\pL][\pL\pM\s.\'\-]*$/u'],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if ($value === null || trim((string) $value) === '') {
                        return;
                    }

                    $normalized = preg_replace('/[\s\-().]/u', '', (string) $value) ?? '';
                    if (!preg_match('/^(?:\+639|639|09)\d{9}$/D', $normalized)) {
                        $fail('Enter a valid Philippine mobile number.');
                    }
                },
            ],
        ]);

        // Enforce the geofence on the server; client-side map checks are not a security boundary.
        $validator->after(function ($validator) use ($request, $bounds) {
            $lat = $request->input('latitude');
            $lng = $request->input('longitude');

            // Required/numeric rules report missing or malformed coordinates separately.
            if (!is_numeric($lat) || !is_numeric($lng)) {
                return;
            }

            $minLat = $bounds['min_lat'] ?? 7.20;
            $maxLat = $bounds['max_lat'] ?? 7.42;
            $minLng = $bounds['min_lng'] ?? 125.55;
            $maxLng = $bounds['max_lng'] ?? 125.80;

            $inside = (float) $lat >= (float) $minLat
                && (float) $lat <= (float) $maxLat
                && (float) $lng >= (float) $minLng
                && (float) $lng <= (float) $maxLng;

            if (!$inside) {
                $validator->errors()->add(
                    'latitude',
                    'Reports can only be submitted for locations inside the configured Panabo City area.'
                );
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please correct the highlighted fields.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $report = [
            'reference' => 'CP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
            'category' => $data['category'],
            'description' => $data['description'],
            'status' => 'Pending',
            'created_at' => now()->format('M j, Y g:i A'),
            'latitude' => (float) $data['latitude'],
            'longitude' => (float) $data['longitude'],
            'barangay' => $data['barangay'] ?? '',
            'location_details' => $data['location_details'] ?? '',
            'landmark' => $data['landmark'] ?? '',
            'asset_tag' => $data['asset_tag'] ?? '',
        ];

        // This is a deliberately small demo store, scoped to the current session.
        $reports = $request->session()->get('civic_demo_reports', []);
        if (!is_array($reports)) {
            $reports = [];
        }
        array_unshift($reports, $report);
        $request->session()->put('civic_demo_reports', array_slice($reports, 0, 20));

        // Uploaded photos are validated but intentionally not persisted by this demo.
        return response()->json(['reference' => $report['reference']], 201);
    }


    // GET: return the whole session array
}