<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function performance()
    {
        // Pass real numbers once you have them; the view falls back
        // to the same static figures the mockup used if you don't.
        return view('admin.performance', [
            // 'totalIncidents' => Incident::count(),
            // 'pendingDispatch' => Incident::where('status', 'pending')->count(),
        ]);
    }

    public function trends()
    {
        return view('admin.trends');
    }

    public function reports()
    {
        return view('admin.reports', [
            // 'incidents' => Incident::latest()->take(20)->get(),
        ]);
    }

    public function verification()
    {
        return view('admin.verification', [
            // 'verificationQueue' => Incident::where('status', 'pending_review')->get(),
            // 'pendingReviews' => Incident::where('status', 'pending_review')->count(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category'    => 'required|string|max:50',
            'barangay'    => 'required|string|max:80',
            'location'    => 'required|string|max:255',
            'priority'    => 'nullable|in:normal,high,urgent',
            'description' => 'required|string|max:2000',
            'photo'       => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('incidents', 'public');
        }

        // Once you have an Incident model + migration:
        // Incident::create($data + ['status' => 'pending', 'source' => 'admin']);

        return back()->with('success', 'Incident logged successfully.');
    }

    public function approve($incident)
    {
        // Incident::findOrFail($incident)->update(['status' => 'resolved']);
        return back()->with('success', 'Incident marked resolved.');
    }

    public function reject($incident)
    {
        // Incident::findOrFail($incident)->update(['status' => 'rejected']);
        return back()->with('success', 'Photo proof rejected.');
    }
    public function technicians()
    {
        return view('admin.technicians');
    }
}
