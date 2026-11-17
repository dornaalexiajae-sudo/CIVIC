<?php

namespace App\Http\Controllers;

use App\Services\PanaboLocationChecker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationCheckController extends Controller
{
    /** GET /location/check?lat=..&lng=..  ->  {"inside":true|false,"message":...} */
    public function __invoke(Request $request, PanaboLocationChecker $checker): JsonResponse
    {
        $v = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        return response()->json($checker->check((float) $v['lat'], (float) $v['lng']));
    }
}
