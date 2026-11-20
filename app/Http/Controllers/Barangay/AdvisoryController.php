<?php

namespace App\Http\Controllers\Barangay;

use App\Http\Controllers\Controller;
use App\Http\Requests\Barangay\AdvisoryRequest;
use App\Models\BarangayAdvisory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** An official manages the public advisories of their own barangay. Others' advisories are a 404. */
class AdvisoryController extends Controller
{
    public function index(Request $request): View
    {
        $advisories = BarangayAdvisory::query()
            ->where('barangay', $request->user()->barangay)
            ->with('author:id,name')
            ->latest()
            ->paginate(10);

        return view('barangay.advisories.index', [
            'barangayName' => $request->user()->barangay,
            'advisories' => $advisories,
        ]);
    }

    public function create(Request $request): View
    {
        return view('barangay.advisories.form', [
            'barangayName' => $request->user()->barangay,
            'advisory' => new BarangayAdvisory(['severity' => 'info', 'is_published' => true]),
        ]);
    }

    public function store(AdvisoryRequest $request): RedirectResponse
    {
        $advisory = BarangayAdvisory::create([
            ...$request->advisoryData(),
            'barangay' => $request->user()->barangay,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('barangay.advisories.index')
            ->with('success', $advisory->is_published ? 'Advisory posted. Residents can see it now.' : 'Advisory saved as a draft. Residents cannot see it yet.');
    }

    public function edit(Request $request, BarangayAdvisory $advisory): View
    {
        $this->ensureOwn($request, $advisory);

        return view('barangay.advisories.form', [
            'barangayName' => $request->user()->barangay,
            'advisory' => $advisory,
        ]);
    }

    public function update(AdvisoryRequest $request, BarangayAdvisory $advisory): RedirectResponse
    {
        $this->ensureOwn($request, $advisory);

        $advisory->update($request->advisoryData());

        return redirect()->route('barangay.advisories.index')->with('success', 'Advisory updated.');
    }

    /** Publish a draft, or take a posted advisory down without deleting it. */
    public function toggle(Request $request, BarangayAdvisory $advisory): RedirectResponse
    {
        $this->ensureOwn($request, $advisory);

        $advisory->update(['is_published' => ! $advisory->is_published]);

        return back()->with('success', $advisory->is_published ? 'Advisory posted. Residents can see it now.' : 'Advisory taken down. It is saved as a draft.');
    }

    public function destroy(Request $request, BarangayAdvisory $advisory): RedirectResponse
    {
        $this->ensureOwn($request, $advisory);

        $advisory->delete();

        return redirect()->route('barangay.advisories.index')->with('success', 'Advisory deleted.');
    }

    private function ensureOwn(Request $request, BarangayAdvisory $advisory): void
    {
        $barangay = $request->user()->barangay;

        abort_if(! $barangay || $advisory->barangay !== $barangay, 404);
    }
}
