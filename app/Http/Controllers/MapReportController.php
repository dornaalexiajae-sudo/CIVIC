<?php

namespace App\Http\Controllers;
use App\Models\Report;
use Illuminate\Http\Request;

class MapReportController extends Controller
{
   public function index()
    {
        $reports = Report::query()
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'title', 'status', 'address', 'latitude', 'longitude']);

        return response()->json($reports);
    }
}
