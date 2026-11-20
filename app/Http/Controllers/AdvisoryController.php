<?php

namespace App\Http\Controllers;

use App\Models\BarangayAdvisory;
use App\Models\BarangayProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Public page: live advisories from Panabo's barangays, optionally for one barangay with its office details. */
class AdvisoryController extends Controller
{
    public function index(Request $request): View
    {
        $barangay = $request->query('barangay');
        $barangay = is_string($barangay) && in_array($barangay, config('barangays'), true) ? $barangay : null;

        $advisories = BarangayAdvisory::query()
            ->live()
            ->when($barangay, fn ($query) => $query->where('barangay', $barangay))
            ->mostImportantFirst()
            ->limit(50)
            ->get(['id', 'barangay', 'title', 'body', 'severity', 'expires_at', 'created_at']);

        return view('advisories', [
            'barangays' => config('barangays'),
            'selected' => $barangay,
            'advisories' => $advisories,
            'profile' => $barangay ? BarangayProfile::where('barangay', $barangay)->first() : null,
        ]);
    }
}
