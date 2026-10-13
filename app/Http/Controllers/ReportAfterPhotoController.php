<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportAfterPhotoController extends Controller
{
  public function store(Request $request, Report $report)
{
    $request->validate([
        'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $path = $request->file('photo')->store("reports/{$report->id}", 'public');

    // Save $path into your after-photo column here
    // $report->update(['after_photo_path' => $path]);

    return back()->with('success', 'Proof of repair uploaded.');
}
}
