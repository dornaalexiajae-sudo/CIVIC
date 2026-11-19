<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\StoreAfterPhotoRequest;
use App\Models\Report;
use App\Support\PhotoStore;
use Illuminate\Http\RedirectResponse;

/**
 * Staff-only: add, replace or remove a report's public "after" (proof of repair) photo.
 */
class ReportAfterPhotoController extends Controller
{
    public function store(StoreAfterPhotoRequest $request, Report $report): RedirectResponse
    {
        $oldPath = $report->after_photo_path;
        $newPath = PhotoStore::save($request->file('photo'), 'reports/after');

        $report->update(['after_photo_path' => $newPath]);

        // The work order may still point at the old file (approveProof copies it), so only
        // delete a file that no work order references.
        if ($oldPath && ! $report->workOrders()->where('proof_photo_path', $oldPath)->exists()) {
            PhotoStore::delete($oldPath);
        }

        return back()->with('success', 'After-repair photo saved.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        $oldPath = $report->after_photo_path;
        $report->update(['after_photo_path' => null]);

        if ($oldPath && ! $report->workOrders()->where('proof_photo_path', $oldPath)->exists()) {
            PhotoStore::delete($oldPath);
        }

        return back()->with('success', 'After-repair photo removed.');
    }
}
