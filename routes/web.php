<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('home');
});
Route::get('/home', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});

Route::get('/map', function () {
    return view('map');
});
Route::get('/report', function () {
    return view('report');
});
Route::get('/portal', function () {
    return view('portal');
});
// Old single-page dashboard is retired — resources/views/admin.blade.php
// can be deleted. This keeps any old bookmarks/links to /admin working.
Route::get('/admin', function () {
    return redirect()->route('admin.performance');
});
Route::get('/tech', function () {
    return view('tech');
});
Route::get('/adminlogin', function () {
    return view('auth.adminlogin');
})->name('adminlogin');
Route::post('/adminlogin', function (Request $request) {

    return redirect()->route('admin.performance');
});

Route::get('/techlogin', function () {
    return view('auth.techlogin');
})->name('techlogin');
Route::post('/techlogin', function (Request $request) {

    return redirect('/tech');
});
Route::get('/faq', function () {
    return view('faq');
});


// ------------------------------------------------------------
// New multi-page admin dashboard (Performance / Trends /
// Citizen Stream / Verification Queue)
// ------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/performance', [DashboardController::class, 'performance'])->name('performance');
    Route::get('/trends', [DashboardController::class, 'trends'])->name('trends');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/verification', [DashboardController::class, 'verification'])->name('verification');
    Route:: get('/technicians', [DashboardController::class, 'technicians'])->name('technicians');

    Route::post('/incidents', [DashboardController::class, 'store'])->name('incidents.store');

    // Referenced by the Approve/Reject forms in verification.blade.php
    Route::post('/verification/{incident}/approve', [DashboardController::class, 'approve'])->name('verification.approve');
    Route::post('/verification/{incident}/reject', [DashboardController::class, 'reject'])->name('verification.reject');
});