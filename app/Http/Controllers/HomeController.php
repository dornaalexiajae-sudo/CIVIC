<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** GET / and /home: page + "Recently Solved Issues" feed */
    public function index()
    {
        $solved = Report::where('status', 'resolved')
            ->whereNotNull('resolved_at')
            ->orderByDesc('resolved_at')
            ->limit(5)
            ->get();

        return view('home', compact('solved'));
    }

    /** GET /home/map-data: JSON for the Leaflet map */
    public function mapData()
    {
        $reports = Report::select(
                'id', 'reference_code', 'category', 'barangay',
                'location_details', 'latitude', 'longitude', 'status'
            )
            ->where('status', '!=', 'rejected')
            ->latest()
            ->limit(500)
            ->get()
            ->map(fn (Report $r) => [
                'id'        => $r->id,
                'reference' => $r->reference_code,
                'title'     => $r->category_label,
                'address'   => $r->location_label,
                'latitude'  => $r->latitude,
                'longitude' => $r->longitude,
                'status'    => $r->status,
            ])
            ->values();

        return response()->json($reports);
    }

    /** GET /home/track/{reference}: JSON for the ticket tracker */
    public function track(string $reference)
    {
        $report = Report::where('reference_code', strtoupper(trim($reference)))->first();

        if (!$report) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        return response()->json([
            'reference' => $report->reference_code,
            'category'  => $report->category_label,
            'status'    => $report->status,
            'submitted' => $report->created_at,
            'updated'   => $report->updated_at,
            'resolved'  => $report->resolved_at,
        ]);
    }

    /** GET /home/track?ticket_code=XXX: fallback if JavaScript is off */
    public function trackRedirect(Request $request)
    {
        return redirect('/?code=' . urlencode((string) $request->query('ticket_code')) . '#tracking-section');
    }
}