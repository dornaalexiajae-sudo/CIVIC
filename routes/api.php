<?php

use App\Http\Controllers\Api\ReportIntakeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Queued report intake (stateless, no CSRF; served under /api)
|--------------------------------------------------------------------------
|   GET  /api/upload-url?content_type=&size=   -> presigned R2 PUT URL + photo_key
|   POST /api/reports                          -> 202 {status: queued}, or 200 {status: done, reference}
|   GET  /api/reports/{idempotencyKey}         -> {status: queued|done|failed, reference?, message?}
| Residents stay anonymous: responses never include reporter name, phone or IP.
*/

Route::get('/upload-url', [ReportIntakeController::class, 'uploadUrl'])
    ->middleware('throttle:60,1')
    ->name('api.upload-url');

Route::post('/reports', [ReportIntakeController::class, 'store'])
    ->middleware('throttle:report-submissions')
    ->name('api.reports.store');

Route::get('/reports/{idempotencyKey}', [ReportIntakeController::class, 'status'])
    ->whereUuid('idempotencyKey')
    ->middleware('throttle:120,1')
    ->name('api.reports.status');
