<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AdvisoryController as PublicAdvisoryController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\ResidentAuthController;
use App\Http\Controllers\Auth\TechLoginController;
use App\Http\Controllers\Barangay\AdvisoryController as BarangayAdvisoryController;
use App\Http\Controllers\Barangay\DashboardController as BarangayDashboardController;
use App\Http\Controllers\Barangay\LocalMapController as BarangayMapController;
use App\Http\Controllers\Barangay\OverviewController as BarangayOverviewController;
use App\Http\Controllers\Barangay\ProfileController as BarangayProfileController;
use App\Http\Controllers\Barangay\ReportExportController as BarangayExportController;
use App\Http\Controllers\DispatchSuggestionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\ReportAfterPhotoController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportDetailController;
use App\Http\Controllers\Resident\AccountController as ResidentAccountController;
use App\Http\Controllers\Resident\DashboardController as ResidentDashboardController;
use App\Http\Controllers\TechController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RESIDENT ROUTES (database-backed; residents have no account)
|--------------------------------------------------------------------------
| Report form   GET  /report                 -> ReportController@create
|               POST /reports                -> ReportController@store (JSON {reference, message})
| Tracker       GET  /track?code=CP-XXXXXXXX -> track page, which calls GET /home/track/{reference}
|               GET  /track/{reference}      -> redirects to /track?code=...
| Map           GET  /map                    -> map page
|               GET  /map/data               -> public pins (MapController@data)
|               GET  /map/nearby?latitude=&longitude= -> open reports within 150 m (duplicate hint)
|               GET  /map/place?latitude=&longitude=  -> barangay + street for the pin (report form autofill)
|               GET  /map/search-place?q=    -> where a typed place is (map search bar)
|               GET  /map/reports/{id}       -> one report's photos + public timeline
|
| Public JSON never contains reporter_name, reporter_phone or submitted_ip.
|
| The old session-based demo layer (demo_* session keys) was removed; every page now reads
| the database (see vault ADR-0002).
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);

// Home page data
Route::get('/home/map-data', [HomeController::class, 'mapData'])
    ->middleware('throttle:120,1')->name('home.map');
Route::get('/home/track', [HomeController::class, 'trackRedirect']);
Route::get('/home/track/{reference}', [HomeController::class, 'track'])
    ->middleware('throttle:30,1')->name('home.track');

// Report form
Route::get('/report', [ReportController::class, 'create'])->name('reports.create');

Route::post('/reports', [ReportController::class, 'store'])
    ->middleware('throttle:report-submissions')
    ->name('reports.store');

// Tracker
// Confirmation page after sending a report (bookmarkable; shows only public details).
Route::get('/report/sent/{reference}', [ReportController::class, 'sent'])
    ->where('reference', '[Cc][Pp]-[A-Za-z0-9]{8}')
    ->middleware('throttle:30,1')
    ->name('reports.sent');

Route::get('/track', fn () => view('track'))->name('track.page');

// Short link, e.g. /track/CP-AB12CD34 (any letter case)
Route::get('/track/{reference}', [ReportController::class, 'track'])
    ->middleware('throttle:30,1')
    ->where('reference', '[Cc][Pp]-[A-Za-z0-9]{8}')
    ->name('reports.track');

// Map
Route::view('/map', 'map')->name('map.page');

Route::get('/map/data', [MapController::class, 'data'])
    ->middleware('throttle:120,1')
    ->name('map.data');

Route::get('/map/nearby', [MapController::class, 'nearby'])
    ->middleware('throttle:60,1')
    ->name('map.nearby');

// Report form: barangay + street for the pin (OpenStreetMap reverse lookup, cached)
Route::get('/map/place', [MapController::class, 'place'])
    ->middleware('throttle:30,1')
    ->name('map.place');

// Map search bar: where the typed barangay / street / landmark is (OpenStreetMap lookup, cached)
Route::get('/map/search-place', [MapController::class, 'searchPlace'])
    ->middleware('throttle:30,1')
    ->name('map.search-place');

Route::get('/map/reports/{report}', [ReportDetailController::class, 'show'])
    ->whereNumber('report')
    ->middleware('throttle:120,1')
    ->name('map.report');

Route::get('/about', function () {
    return view('about');
});
// Staff only: add / replace / remove the "after" (proof of repair) photo.
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('/reports/{report}/after-photo', [ReportAfterPhotoController::class, 'store'])
        ->whereNumber('report')->middleware('throttle:30,1')->name('admin.reports.after-photo.store');
    Route::delete('/reports/{report}/after-photo', [ReportAfterPhotoController::class, 'destroy'])
        ->whereNumber('report')->name('admin.reports.after-photo.destroy');
});

Route::get('/portal', function () {
    return view('portal');
});

// Old single-page dashboard is retired; keeps old bookmarks to /admin working.
Route::get('/admin', fn () => redirect()->route('admin.performance'));

// Laravel's "auth" middleware looks for a route named "login".
Route::get('/login', fn () => redirect()->route('adminlogin'))->name('login');

/*
|--------------------------------------------------------------------------
| RESIDENT ACCOUNTS (optional; role "resident")
|--------------------------------------------------------------------------
| Reporting still works without an account. A signed-in resident's reports are linked
| (reports.user_id) and listed on /my-reports.
*/
Route::get('/signin', [ResidentAuthController::class, 'showLogin'])->name('resident.login');
Route::post('/signin', [ResidentAuthController::class, 'login'])->middleware('throttle:5,1,resident-login');
Route::get('/register', [ResidentAuthController::class, 'showRegister'])->name('resident.register');
Route::post('/register', [ResidentAuthController::class, 'register'])->middleware('throttle:5,1,resident-register');

Route::prefix('my-reports')->name('resident.')->middleware(['auth', 'role:resident'])->group(function () {
    Route::get('/', [ResidentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/account', [ResidentAccountController::class, 'edit'])->name('account');
    Route::middleware('throttle:10,1')->group(function () {
        Route::put('/account', [ResidentAccountController::class, 'update'])->name('account.update');
        Route::put('/account/password', [ResidentAccountController::class, 'updatePassword'])->name('account.password');
    });
    Route::post('/logout', [ResidentAuthController::class, 'logout'])->name('logout');
});

Route::get('/faq', function () {
    return view('faq');
});

// Public advisories from the barangays (managed in the barangay portal)
Route::get('/advisories', [PublicAdvisoryController::class, 'index'])->middleware('throttle:60,1')->name('advisories');

/*
|--------------------------------------------------------------------------
| STAFF LOGIN (database: users.role + users.is_active)
|--------------------------------------------------------------------------
*/
Route::get('/adminlogin', [AdminLoginController::class, 'show'])->name('adminlogin');
Route::post('/adminlogin', [AdminLoginController::class, 'login'])->middleware('throttle:5,1,admin-login');

Route::get('/techlogin', [TechLoginController::class, 'show'])->name('techlogin');
Route::post('/techlogin', [TechLoginController::class, 'login'])->middleware('throttle:5,1,tech-login');

// Forgot password: one flow for every account type (resident, technician, barangay, admin).
Route::get('/forgot-password', [PasswordResetController::class, 'showRequest'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1,password-email')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1,password-reset')->name('password.update');

/*
|--------------------------------------------------------------------------
| TECHNICIAN FIELD PORTAL
|--------------------------------------------------------------------------
*/
Route::prefix('tech')->name('tech.')->middleware(['auth', 'role:technician'])->group(function () {
    Route::get('/', [TechController::class, 'overview'])->name('dashboard');
    Route::get('/jobs', [TechController::class, 'index'])->name('jobs');
    Route::get('/calendar', [TechController::class, 'calendarPage'])->name('calendar');
    Route::get('/history', [TechController::class, 'history'])->name('history');
    Route::post('/jobs/{workOrder}/proof', [TechController::class, 'submitProof'])
        ->whereNumber('workOrder')->middleware('throttle:20,1')->name('proof');
    Route::post('/jobs/{workOrder}/block', [TechController::class, 'block'])
        ->whereNumber('workOrder')->middleware('throttle:20,1')->name('block');
    Route::post('/logout', [TechLoginController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN PORTAL
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::get('/performance', [DashboardController::class, 'performance'])->name('performance');
    Route::get('/trends', [DashboardController::class, 'trends'])->name('trends');
    Route::get('/technicians', [DashboardController::class, 'technicians'])->name('technicians');
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/{report}', [DashboardController::class, 'showReport'])->whereNumber('report')->name('reports.show');
    Route::get('/verification', [DashboardController::class, 'verification'])->name('verification');

    Route::middleware('throttle:60,1')->group(function () {
        Route::post('/reports/{report}/verify', [DashboardController::class, 'verifyReport'])->whereNumber('report')->name('reports.verify');
        Route::post('/reports/{report}/reject', [DashboardController::class, 'rejectReport'])->whereNumber('report')->name('reports.reject');
        Route::post('/reports/{report}/merge', [DashboardController::class, 'mergeDuplicate'])->whereNumber('report')->name('reports.merge');
        Route::post('/reports/{report}/not-duplicate', [DashboardController::class, 'dismissDuplicate'])->whereNumber('report')->name('reports.not-duplicate');
        Route::post('/reports/{report}/forward', [DashboardController::class, 'forwardReport'])->whereNumber('report')->name('reports.forward');
        Route::post('/reports/{report}/dispatch', [DashboardController::class, 'dispatchReport'])->whereNumber('report')->name('reports.dispatch');
        Route::get('/reports/{report}/dispatch-suggestion', DispatchSuggestionController::class)->whereNumber('report')->name('reports.dispatch-suggestion');
        Route::post('/reports/{report}/reassign', [DashboardController::class, 'reassignReport'])->whereNumber('report')->name('reports.reassign');

        Route::post('/proofs/{workOrder}/approve', [DashboardController::class, 'approveProof'])->whereNumber('workOrder')->name('proofs.approve');
        Route::post('/proofs/{workOrder}/reject', [DashboardController::class, 'rejectProof'])->whereNumber('workOrder')->name('proofs.reject');

        Route::post('/incidents', [DashboardController::class, 'store'])->name('incidents.store');
    });

    // Staff accounts (admins, barangay officials, technicians)
    Route::get('/accounts', [AdminAccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/create', [AdminAccountController::class, 'create'])->name('accounts.create');
    Route::get('/accounts/{account}/edit', [AdminAccountController::class, 'edit'])->whereNumber('account')->name('accounts.edit');
    Route::middleware('throttle:30,1')->group(function () {
        Route::post('/accounts', [AdminAccountController::class, 'store'])->name('accounts.store');
        Route::put('/accounts/{account}', [AdminAccountController::class, 'update'])->whereNumber('account')->name('accounts.update');
        Route::post('/accounts/{account}/toggle', [AdminAccountController::class, 'toggle'])->whereNumber('account')->name('accounts.toggle');
    });
});

/*
|--------------------------------------------------------------------------
| BARANGAY PORTAL (role barangay; sees only reports in users.barangay)
|--------------------------------------------------------------------------
| Officials sign in on /adminlogin. They verify, reject and dispatch their own crews, and escalate
| to the City LGU what exceeds their equipment or budget; the City admin still checks the crew's proof photo.
*/
Route::prefix('barangay')->name('barangay.')->middleware(['auth', 'role:barangay'])->group(function () {
    Route::get('/', BarangayOverviewController::class)->name('dashboard');
    Route::get('/reports', [BarangayDashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/export', BarangayExportController::class)->middleware('throttle:10,1')->name('reports.export');
    Route::get('/reports/{report}', [BarangayDashboardController::class, 'showReport'])->whereNumber('report')->name('reports.show');
    Route::get('/map', BarangayMapController::class)->name('map');
    Route::get('/advisories', [BarangayAdvisoryController::class, 'index'])->name('advisories.index');
    Route::get('/advisories/create', [BarangayAdvisoryController::class, 'create'])->name('advisories.create');
    Route::get('/advisories/{advisory}/edit', [BarangayAdvisoryController::class, 'edit'])->whereNumber('advisory')->name('advisories.edit');
    Route::get('/profile', [BarangayProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::middleware('throttle:60,1')->group(function () {
        Route::post('/reports/{report}/notes', [BarangayDashboardController::class, 'storeNote'])->whereNumber('report')->name('reports.notes.store');
        Route::post('/advisories', [BarangayAdvisoryController::class, 'store'])->name('advisories.store');
        Route::put('/advisories/{advisory}', [BarangayAdvisoryController::class, 'update'])->whereNumber('advisory')->name('advisories.update');
        Route::post('/advisories/{advisory}/toggle', [BarangayAdvisoryController::class, 'toggle'])->whereNumber('advisory')->name('advisories.toggle');
        Route::delete('/advisories/{advisory}', [BarangayAdvisoryController::class, 'destroy'])->whereNumber('advisory')->name('advisories.destroy');
        Route::put('/profile', [BarangayProfileController::class, 'update'])->name('profile.update');

        Route::post('/reports/{report}/verify', [BarangayDashboardController::class, 'verifyReport'])->whereNumber('report')->name('reports.verify');
        Route::post('/reports/{report}/reject', [BarangayDashboardController::class, 'rejectReport'])->whereNumber('report')->name('reports.reject');
        Route::post('/reports/{report}/merge', [BarangayDashboardController::class, 'mergeDuplicate'])->whereNumber('report')->name('reports.merge');
        Route::post('/reports/{report}/not-duplicate', [BarangayDashboardController::class, 'dismissDuplicate'])->whereNumber('report')->name('reports.not-duplicate');
        Route::post('/reports/{report}/escalate', [BarangayDashboardController::class, 'escalateReport'])->whereNumber('report')->name('reports.escalate');
        Route::post('/reports/{report}/dispatch', [BarangayDashboardController::class, 'dispatchReport'])->whereNumber('report')->name('reports.dispatch');
        Route::get('/reports/{report}/dispatch-suggestion', DispatchSuggestionController::class)->whereNumber('report')->name('reports.dispatch-suggestion');
        Route::post('/reports/{report}/reassign', [BarangayDashboardController::class, 'reassignReport'])->whereNumber('report')->name('reports.reassign');
    });
});

/*
|--------------------------------------------------------------------------
| MY ACCOUNT (any active staff member)
|--------------------------------------------------------------------------
*/
Route::prefix('account')->name('account.')->middleware(['auth', 'role:admin,barangay,technician'])->group(function () {
    Route::get('/', [AccountController::class, 'edit'])->name('edit');
    Route::middleware('throttle:10,1')->group(function () {
        Route::put('/', [AccountController::class, 'update'])->name('update');
        Route::put('/password', [AccountController::class, 'updatePassword'])->name('password');
    });
});
