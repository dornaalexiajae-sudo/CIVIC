<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\DispatchSuggestionRequest;
use App\Models\Report;
use App\Services\DispatchScheduler;
use Illuminate\Http\JsonResponse;

/**
 * Suggested crew visit date for the dispatch window, for the City admin and barangay portals.
 */
class DispatchSuggestionController extends Controller
{
    public function __invoke(DispatchSuggestionRequest $request, Report $report, DispatchScheduler $scheduler): JsonResponse
    {
        // Barangay officials only see reports from their own barangay.
        $user = $request->user();
        abort_if($user->isBarangayOfficial() && (! $user->barangay || $report->barangay !== $user->barangay), 404);

        return response()->json($scheduler->suggest($report, (string) $request->validated('unit')));
    }
}
