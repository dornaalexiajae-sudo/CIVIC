<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LocationCheckController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\TechLoginController;
use App\Http\Controllers\TechController;

Route::get('/report', [ReportController::class, 'create'])->name('reports.create');

Route::post('/report', [ReportController::class, 'store'])
    ->middleware('throttle:report-submissions')
    ->name('reports.store');

Route::get('/track', fn() => view('track'))->name('track.page');

// Accepts codes like CVC-2026-003
Route::get('/track/{reference}', [ReportController::class, 'track'])
    ->middleware('throttle:30,1')
    ->where('reference', 'CVC-[0-9]{4}-[0-9]{3,}')
    ->name('reports.track');
Route::get('/location/check', LocationCheckController::class)
    ->middleware('throttle:60,1')
    ->name('location.check');

Route::get('/', function () {
    return view('home');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});



Route::get('/map/data', [MapController::class, 'data'])->name('map.data');
Route::get('/map', [MapController::class, 'index'])->name('map');

Route::get('/portal', function () {
    return view('portal');
});
// Old single-page dashboard is retired — resources/views/admin.blade.php
// can be deleted. This keeps any old bookmarks/links to /admin working.
Route::get('/admin', function () {
    return redirect()->route('admin.performance');
});


Route::get('/adminlogin', [AdminLoginController::class, 'show'])->name('adminlogin');

Route::post('/adminlogin', [AdminLoginController::class, 'login'])
    ->middleware('throttle:5,1');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // ...your existing admin routes...
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
});

Route::get('/techlogin', [TechLoginController::class, 'show'])->name('techlogin');
Route::post('/techlogin', [TechLoginController::class, 'login'])->middleware('throttle:5,1');

Route::prefix('tech')->name('tech.')->middleware(['auth', 'role:technician'])->group(function () {
    Route::get('/', [TechController::class, 'index'])->name('dashboard');
    Route::post('/jobs/{workOrder}/proof', [TechController::class, 'submitProof'])->name('proof');
    Route::post('/jobs/{workOrder}/block', [TechController::class, 'block'])->name('block');
    Route::post('/logout', [TechLoginController::class, 'logout'])->name('logout');
});

Route::get('/faq', function () {
    return view('faq');
});

// ------------------------------------------------------------
// New multi-page admin dashboard (Performance / Trends /
// Citizen Stream / Verification Queue)
// ------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/performance', [DashboardController::class, 'performance'])->name('performance');
    Route::get('/trends', [DashboardController::class, 'trends'])->name('trends');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::post('/reports/{report}/dispatch', [DashboardController::class, 'dispatchReport'])->name('reports.dispatch');
    Route::get('/verification', [DashboardController::class, 'verification'])->name('verification');
    Route::post('/proofs/{workOrder}/approve', [DashboardController::class, 'approveProof'])->name('proofs.approve');
    Route::post('/proofs/{workOrder}/reject',  [DashboardController::class, 'rejectProof'])->name('proofs.reject');
    Route::get('/technicians', [DashboardController::class, 'technicians'])->name('technicians');
    Route::post('/reports/{report}/verify', [DashboardController::class, 'verifyReport'])->name('reports.verify');
    Route::post('/reports/{report}/reject', [DashboardController::class, 'rejectReport'])->name('reports.reject');

    Route::post('/incidents', [DashboardController::class, 'store'])->name('incidents.store');

    // Referenced by the Approve/Reject forms in verification.blade.php
    Route::post('/verification/{incident}/approve', [DashboardController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{incident}/reject', [DashboardController::class, 'reject'])->name('verification.reject');
});
