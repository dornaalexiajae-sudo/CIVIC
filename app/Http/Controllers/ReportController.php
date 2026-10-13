<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Report;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    /** Show the report form. */
    public function create()
    {
        return view('report'); // resources/views/report.blade.php
    }

    /** Save a new report. Returns JSON for the fetch() wizard, redirect for plain posts. */
    public function store(StoreReportRequest $request): JsonResponse|RedirectResponse
    {
        $data = $request->validated();

        // Extra server-side checks that keep reports inside Panabo City.
        $extra = $request->validate([
            'barangay'         => ['nullable', 'string', \Illuminate\Validation\Rule::in(array_filter((array) config('barangays'), 'is_string'))],
            'latitude'         => ['required', 'numeric', 'between:' . config('panabo.bounds.min_lat') . ',' . config('panabo.bounds.max_lat')],
            'longitude'        => ['required', 'numeric', 'between:' . config('panabo.bounds.min_lng') . ',' . config('panabo.bounds.max_lng')],
            'location_details' => ['nullable', 'string', 'max:255', new \App\Rules\WithinPanabo],
            'landmark'         => ['nullable', 'string', 'max:150', new \App\Rules\WithinPanabo],
        ], [
            'barangay.in'       => 'Choose a barangay from the list. Only Panabo City barangays are accepted.',
            'latitude.between'  => 'The pin must be inside Panabo City.',
            'longitude.between' => 'The pin must be inside Panabo City.',
        ]);

        $barangay = $extra['barangay'] ?? null;

        // Store the photo on the public disk under reports/YYYY/MM/<hashed-name>
        $photoPath = $request->file('photo')->store('reports/' . now()->format('Y/m'), 'public');

        try {
            $report = Report::create([
                'category'         => $data['category'],
                'latitude'         => $data['latitude'],
                'longitude'        => $data['longitude'],
                'location_details' => $data['location_details'] ?? null,
                'landmark'         => $data['landmark'] ?? null,
                'barangay'         => $barangay,
                // Only keep a pole ID for streetlight reports
                'asset_tag'        => $data['category'] === 'streetlight' ? ($data['asset_tag'] ?? null) : null,
                'description'      => $data['description'],
                'photo_path'       => $photoPath,
                'reporter_name'    => $data['full_name'] ?? null,
                'reporter_phone'   => $data['phone'] ?? null,
                'submitted_ip'     => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            // Don't leave orphaned uploads if the insert fails
            Storage::disk('public')->delete($photoPath);
            report($e);

            $message = 'We could not save your report. Please try again.';
            return $request->expectsJson()
                ? response()->json(['message' => $message], 500)
                : back()->withInput()->withErrors(['server' => $message]);
        }

        // Text the reference code (runs after the response, so the form doesn't wait)
        if ($report->reporter_phone) {
            $phone = $report->reporter_phone;
            $text  = "CivicPatrol Panabo: We received your report. Code: {$report->reference_code}. "
                . "Track it: " . route('track.page') . "?code={$report->reference_code}";

            dispatch(fn() => app(SmsService::class)->send($phone, $text))->afterResponse();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message'   => 'Report submitted.',
                'reference' => $report->reference_code,
            ], 201);
        }

        return redirect()->route('reports.create')
            ->with('reference', $report->reference_code);
    }

    /** Public status lookup by reference code (no contact info is exposed). */
    public function track(string $reference)
    {
        $report = Report::where('reference_code', $reference)->firstOrFail();

        return response()->json([
            'reference' => $report->reference_code,
            'status'    => $report->status,
            'category'  => $report->category_label,
            'submitted' => $report->created_at,
            'updated'   => $report->updated_at,
            'resolved'  => $report->resolved_at,
        ]);
    }
}
