<?php

namespace App\Http\Controllers\Barangay;

use App\Http\Controllers\Controller;
use App\Http\Requests\Barangay\UpdateProfileRequest;
use App\Models\BarangayProfile;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** The barangay office details residents see beside advisories (one row per barangay). */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $barangay = (string) $request->user()->barangay;

        return view('barangay.profile', [
            'barangayName' => $barangay,
            'profile' => BarangayProfile::firstOrNew(['barangay' => $barangay]),
            'officials' => User::query()
                ->where('role', 'barangay')->where('barangay', $barangay)->where('is_active', true)
                ->orderBy('name')->get(['id', 'name', 'email']),
            'reportTotal' => Report::query()->where('barangay', $barangay)->count(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $barangay = (string) $request->user()->barangay;

        BarangayProfile::updateOrCreate(['barangay' => $barangay], $request->validated());

        return back()->with('success', 'Barangay details saved.');
    }
}
