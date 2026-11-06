<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReportController extends Controller
{
    private const OUTSIDE_MSG = 'This location is outside Panabo City. Reports can only be filed inside Panabo City, so this report was not saved.';

    /**
     * Show the report submission form view.
     */
    public function create()
    {
        return view('report'); // Adjust this to match your actual blade file name if needed
    }

    public function store(Request $request): JsonResponse
    {
        $b = config('panabo.bounds');

        $data = $request->validate([
            'category'         => ['required', 'in:streetlight,drainage,road,tree,calamity,other'],
            'latitude'         => ['required', 'numeric', "between:{$b['min_lat']},{$b['max_lat']}"],
            'longitude'        => ['required', 'numeric', "between:{$b['min_lng']},{$b['max_lng']}"],
            'barangay'         => ['nullable', 'string', 'max:100'],
            'location_details' => ['nullable', 'string', 'max:255'],
            'landmark'         => ['nullable', 'string', 'max:150'],
            'asset_tag'        => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9][A-Za-z0-9\-_\/ ]{0,29}$/'],
            'description'      => ['required', 'string', 'min:10', 'max:1000'],
            'photo'            => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'full_name'        => ['nullable', 'string', 'min:2', 'max:100', "regex:/^[\\p{L}][\\p{L}\\p{M}\\s.'-]*$/u"],
            'phone'            => ['nullable', 'regex:/^(?:\+639|639|09)\d{9}$/'],
        ], [
            'latitude.between'  => self::OUTSIDE_MSG,
            'longitude.between' => self::OUTSIDE_MSG,
            'phone.regex'       => 'Enter a valid PH mobile number, e.g. 09XX XXX XXXX or +63 9XX XXX XXXX.',
        ]);

        // Second check: ask OpenStreetMap which city this point is in (fails open if unreachable).
        if ($this->isOutsidePanabo((float) $data['latitude'], (float) $data['longitude'])) {
            throw ValidationException::withMessages(['latitude' => self::OUTSIDE_MSG]);
        }

        $reference = $this->makeReference();
        $photoPath = $request->file('photo')->store('reports', 'public');
        $now = now();

        DB::table('reports')->insert([
            'reference_code'   => $reference,
            'category'         => $data['category'],
            'status'           => 'pending',
            'latitude'         => $data['latitude'],
            'longitude'        => $data['longitude'],
            'barangay'         => $data['barangay'] ?? null,
            'location_details' => $data['location_details'] ?? null,
            'landmark'         => $data['landmark'] ?? null,
            'asset_tag'        => $data['category'] === 'streetlight' ? ($data['asset_tag'] ?? null) : null,
            'description'      => $data['description'],
            'photo_path'       => $photoPath,
            'reporter_name'    => $data['full_name'] ?? null,
            'reporter_phone'   => $data['phone'] ?? null,
            'submitted_ip'     => $request->ip(),
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);

        return response()->json([
            'reference' => $reference,
            'message'   => 'Report submitted.',
        ], 201);
    }

    /** True only when OSM clearly says the point is in another city. */
    private function isOutsidePanabo(float $lat, float $lng): bool
    {
        try {
            $res = Http::timeout(4)
                ->withHeaders(['User-Agent' => 'CivicPatrol-Panabo/1.0 (student project)'])
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'jsonv2', 'addressdetails' => 1, 'zoom' => 14,
                    'accept-language' => 'en', 'lat' => $lat, 'lon' => $lng,
                ]);
            if (!$res->ok()) return false;

            $a = $res->json('address') ?? [];
            $city = $a['city'] ?? $a['municipality'] ?? $a['town'] ?? null;
            if (!$city) return false;

            return !Str::contains(Str::lower($city), 'panabo');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function makeReference(): string
    {
        do {
            $ref = 'CVC-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        } while (DB::table('reports')->where('reference_code', $ref)->exists());

        return $ref;
    }
}