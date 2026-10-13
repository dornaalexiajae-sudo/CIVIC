<?php

use App\Http\Controllers\DemoReportController;
use Illuminate\Support\Facades\Route;

// Include this file from routes/web.php so Laravel's web/session middleware applies.
Route::get('/demo/report-issue', function () {
    return view('reports.create-panabo-demo');
})->name('demo.reports.create');

Route::get('/demo/reports', [DemoReportController::class, 'index'])
    ->name('demo.reports.index');

Route::post('/demo/reports', [DemoReportController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('demo.reports.store');
