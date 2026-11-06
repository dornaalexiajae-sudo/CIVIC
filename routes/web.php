<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LocationCheckController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\TechLoginController;
use App\Http\Controllers\TechController;
use App\Http\Controllers\ReportAfterPhotoController;
use App\Http\Controllers\ReportDetailController;
use App\Http\Controllers\MapReportController;
use App\Http\Controllers\DemoMapController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DemoDashboardController;
use App\Http\Middleware\DemoAdminOnly;
use App\Http\Middleware\DemoTechOnly;

/*
|--------------------------------------------------------------------------
| CIVICPATROL DEMO ROUTES (session + arrays, no database)
|--------------------------------------------------------------------------
| Session keys used:
|
|   "civic_demo_reports"   -> home page tracker + sidebar (closures below)
|   "demo_reports"         -> /map page (DemoMapController)
|   "demo_admin"           -> demo admin login
|   "demo_admin_reports"   -> admin Citizen Stream (DemoDashboardController)
|   "demo_admin_proofs"    -> admin Verification Queue (DemoDashboardController)
|   "demo_tech"            -> demo technician login
|   "demo_tech_jobs"       -> technician work orders (TechController)
|
|   GET  /demo/reports              -> all reports (sidebar list + home map)
|   POST /demo/reports              -> submit from the Report page form
|   GET  /demo/track/{reference}    -> one ticket (home tracker)
|   GET  /demo/advance/{reference}  -> move a ticket to its next status
|   GET  /demo/reset                -> wipe all demo session keys back to the seed
|
| After pasting, run:  php artisan optimize:clear
*/

$demoKey = 'civic_demo_reports';

// Returns the session array, seeding it with sample tickets the first time.
$demoStore = function () use ($demoKey) {
    if (!session()->has($demoKey)) {
        $fmt = 'M d, Y h:i A';
        session([$demoKey => [
            [
                'reference'   => 'CVC-2026-003',
                'category'    => 'Damaged Roads',
                'address'     => 'Brgy. San Francisco, Panabo City',
                'description' => 'Large pothole on the main road.',
                'latitude'    => 7.3125,
                'longitude'   => 125.6770,
                'status'      => 'pending',
                'submitted'   => now()->subHours(6)->toIso8601String(),
                'updated'     => now()->subHours(6)->toIso8601String(),
                'resolved'    => null,
                'created_at'  => now()->subHours(6)->format($fmt),
            ],
            [
                'reference'   => 'CVC-2026-002',
                'category'    => 'Drainage / Floods',
                'address'     => 'Brgy. Sto. Niño, Panabo City',
                'description' => 'Clogged canal beside the market.',
                'latitude'    => 7.3052,
                'longitude'   => 125.6890,
                'status'      => 'in_progress',
                'submitted'   => now()->subDays(2)->toIso8601String(),
                'updated'     => now()->subDay()->toIso8601String(),
                'resolved'    => null,
                'created_at'  => now()->subDays(2)->format($fmt),
            ],
            [
                'reference'   => 'CVC-2026-001',
                'category'    => 'Streetlights',
                'address'     => 'Brgy. Gredu, Panabo City',
                'description' => 'Broken streetlight near the corner store.',
                'latitude'    => 7.3101,
                'longitude'   => 125.6812,
                'status'      => 'resolved',
                'submitted'   => now()->subDays(5)->toIso8601String(),
                'updated'     => now()->subDays(3)->toIso8601String(),
                'resolved'    => now()->subDays(3)->toIso8601String(),
                'created_at'  => now()->subDays(5)->format($fmt),
            ],
        ]]);
    }

    return session($demoKey);
};

// Public shape of a report: works for BOTH the sidebar list and the home map.
// (Contact name/phone are intentionally left out.)
$demoPublic = fn($r) => [
    'id'          => $r['reference'],
    'reference'   => $r['reference'],
    'title'       => $r['category'],
    'category'    => $r['category'],
    'address'     => $r['address'] ?? '',
    'description' => $r['description'] ?? '',
    'latitude'    => $r['latitude'],
    'longitude'   => $r['longitude'],
    'status'      => $r['status'],
    'created_at'  => $r['created_at'] ?? '',
    'submitted'   => $r['submitted'] ?? null,
    'updated'     => $r['updated'] ?? null,
    'resolved'    => $r['resolved'] ?? null,
];

// DEMO (session array) - GET: read all reports from the session
Route::get('/demo/reports', function () use ($demoStore, $demoPublic) {
    return response()->json(
        collect($demoStore())->map($demoPublic)->values()
    );
})->name('demo.reports.index');

// DEMO (session array) - POST: save a new report into the session
Route::post('/demo/reports', function (Request $request) use ($demoStore, $demoKey) {
    // The form sends category slugs; the map and tracker show these labels.
    $labels = [
        'streetlight' => 'Streetlights',
        'drainage'    => 'Drainage / Floods',
        'road'        => 'Damaged Roads',
        'tree'        => 'Fallen Trees',
        'calamity'    => 'Natural Calamity Issues',
        'other'       => 'Other Hazards',
    ];

    // Same city bounds the form uses (falls back if config/panabo.php is missing).
    $b      = config('panabo.bounds') ?: [];
    $minLat = (float) ($b['min_lat'] ?? 7.20);
    $maxLat = (float) ($b['max_lat'] ?? 7.42);
    $minLng = (float) ($b['min_lng'] ?? 125.55);
    $maxLng = (float) ($b['max_lng'] ?? 125.80);

    $data = $request->validate([
        'category'         => ['required', Rule::in(array_keys($labels))],
        'latitude'         => ['required', 'numeric', "between:$minLat,$maxLat"],
        'longitude'        => ['required', 'numeric', "between:$minLng,$maxLng"],
        'barangay'         => ['nullable', 'string', 'max:100'],
        'location_details' => ['nullable', 'string', 'max:255'],
        'landmark'         => ['nullable', 'string', 'max:150'],
        'asset_tag'        => ['nullable', 'string', 'max:30'],
        'description'      => ['required', 'string', 'min:10', 'max:1000'],
        'photo'            => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        'full_name'        => ['nullable', 'string', 'max:100'],
        'phone'            => ['nullable', 'string', 'max:20'],
    ], [
        'latitude.between'  => 'The selected location is outside Panabo City. Reports are only accepted inside Panabo City.',
        'longitude.between' => 'The selected location is outside Panabo City. Reports are only accepted inside Panabo City.',
    ]);

    // TEXT check (demo only): location text mentioning places outside Panabo City.
    $outsidePlaces = [
        'davao city', 'tagum', 'mati', 'digos', 'samal', 'island garden', 'igacos',
        'malalag', 'padada', 'sta. cruz', 'santa cruz', 'sulop', 'bukidnon', 'cotabato',
        'agusan', 'surigao', 'bislig', 'mabini', 'maco', 'mawab', 'nabunturan',
        'compostela', 'lupon', 'banaybanay', 'san isidro', 'tarragona',
    ];
    $haystack = strtolower(($data['location_details'] ?? '') . ' ' . ($data['landmark'] ?? ''));
    foreach ($outsidePlaces as $place) {
        if (str_contains($haystack, $place)) {
            return response()->json([
                'message' => 'The location description appears to be outside Panabo City.',
                'errors'  => ['location_details' => ['The location you described seems to be outside Panabo City. Please report issues within Panabo City only.']],
            ], 422);
        }
    }

    $reports = $demoStore();

    // Demo safety cap so the session can never grow without limit.
    if (count($reports) >= 50) {
        return response()->json(['message' => 'Demo limit reached. Open /demo/reset to start over.'], 429);
    }

    $reference = sprintf('CVC-2026-%03d', count($reports) + 1);

    // One readable address line from the optional location fields.
    $address = collect([
        $data['location_details'] ?? null,
        $data['landmark'] ?? null,
        $data['barangay'] ?? null,
    ])->filter()->implode(', ');

    $report = [
        'reference'   => $reference,
        'category'    => $labels[$data['category']],
        'address'     => $address !== '' ? $address : 'Panabo City',
        'description' => $data['description'],
        'latitude'    => (float) $data['latitude'],
        'longitude'   => (float) $data['longitude'],
        'status'      => 'pending',
        'submitted'   => now()->toIso8601String(),
        'updated'     => now()->toIso8601String(),
        'resolved'    => null,
        'created_at'  => now()->format('M d, Y h:i A'),
        // Kept in the session only. The photo itself is NOT stored in demo mode.
        'asset_tag'   => $data['asset_tag'] ?? null,
        'photo_name'  => $request->file('photo')->getClientOriginalName(),
        'contact'     => [
            'name'  => $data['full_name'] ?? null,
            'phone' => $data['phone'] ?? null,
        ],
    ];

    array_unshift($reports, $report); // newest first
    session([$demoKey => $reports]);

    return response()->json(['reference' => $reference, 'report' => $report], 201);
})->middleware('throttle:10,1')->name('demo.reports.store'); // 10 submissions per minute

Route::prefix('demo')->group(function () use ($demoStore, $demoKey) {

    // GET  /demo/track/{reference}  -> one ticket for the tracker
    Route::get('/track/{reference}', function ($reference) use ($demoStore) {
        $report = collect($demoStore())->firstWhere('reference', strtoupper($reference));

        if (!$report) {
            return response()->json(['message' => 'Ticket not found'], 404);
        }

        return response()->json(Arr::only($report, [
            'reference',
            'category',
            'status',
            'submitted',
            'updated',
            'resolved',
        ]));
    });

    // GET  /demo/advance/{reference}  -> push a ticket to its next status (for the demo)
    Route::get('/advance/{reference}', function ($reference) use ($demoStore, $demoKey) {
        $order   = ['pending', 'in_review', 'in_progress', 'resolved'];
        $reports = $demoStore();

        foreach ($reports as $index => $r) {
            if ($r['reference'] === strtoupper($reference)) {
                $i    = array_search($r['status'], $order, true);
                $next = $order[min(($i === false ? 0 : $i) + 1, count($order) - 1)];

                $reports[$index]['status']  = $next;
                $reports[$index]['updated'] = now()->toIso8601String();
                if ($next === 'resolved') {
                    $reports[$index]['resolved'] = now()->toIso8601String();
                }

                session([$demoKey => $reports]);

                return response()->json(['reference' => strtoupper($reference), 'status' => $next]);
            }
        }

        return response()->json(['message' => 'Ticket not found'], 404);
    });

    // GET  /demo/reset  -> clear ALL demo session data and go back to the home page
    // (the demo admin and technician logins are kept, so you stay signed in)
    Route::get('/reset', function () use ($demoKey) {
        session()->forget([$demoKey, 'demo_reports', 'demo_admin_reports', 'demo_admin_proofs', 'demo_tech_jobs']);
        return redirect('/');
    });
});

/*
|--------------------------------------------------------------------------
| MAP PAGE (session demo via DemoMapController)
|--------------------------------------------------------------------------
*/

Route::view('/map', 'map')->name('map.page');

Route::get('/map/data', [DemoMapController::class, 'data'])->name('map.data');                       // GET  -> read session array
Route::get('/map/demo/summary', [DemoMapController::class, 'summary'])->name('map.demo.summary');    // GET  -> area summary (modal)
Route::post('/map/demo/reports', [DemoMapController::class, 'store'])->name('map.demo.store');       // POST -> add a report
Route::post('/map/demo/reports/{id}/status', [DemoMapController::class, 'updateStatus'])
    ->whereNumber('id')->name('map.demo.status');                                                    // POST -> change status
Route::post('/map/demo/reset', [DemoMapController::class, 'reset'])->name('map.demo.reset');         // POST -> restore sample data

// Database-backed map routes (not used by the session demo). Kept, but commented out because
// they use the SAME URLs as the demo routes above and would replace them:
//
// Route::get('/map/data', [MapController::class, 'data'])
//     ->middleware('throttle:120,1')
//     ->name('map.data');
// Route::get('/map/reports/{id}', [MapController::class, 'show'])
//     ->whereNumber('id')
//     ->middleware('throttle:120,1')
//     ->name('map.show');

Route::get('/map/reports', [MapReportController::class, 'index'])->name('map.reports');

// Public: everything the map drawer needs for one report (photos, status, timeline).
// (Three routes shared /map/reports/{x}; only the last one ever ran, so only it is kept.)
Route::get('/map/reports/{report}', [ReportDetailController::class, 'show'])
    ->whereNumber('report')
    ->middleware('throttle:120,1')
    ->name('map.report');

/*
|--------------------------------------------------------------------------
| APP ROUTES (unchanged)
|--------------------------------------------------------------------------
*/

Route::get('/report', [ReportController::class, 'create'])->name('reports.create');

Route::post('/reports', [ReportController::class, 'store'])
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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);

// Home page data (MySQL)
Route::get('/home/map-data', [HomeController::class, 'mapData'])
    ->middleware('throttle:120,1')->name('home.map');
Route::get('/home/track', [HomeController::class, 'trackRedirect']);
Route::get('/home/track/{reference}', [HomeController::class, 'track'])
    ->middleware('throttle:30,1')->name('home.track');

Route::get('/about', function () {
    return view('about');
});
// Staff only: add / replace / remove the "after" (proof of repair) photo.
// (Database-backed; not used by the demo.)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::post('/reports/{report}/after-photo', [ReportAfterPhotoController::class, 'store'])
        ->whereNumber('report')->name('admin.reports.after-photo.store');
    Route::delete('/reports/{report}/after-photo', [ReportAfterPhotoController::class, 'destroy'])
        ->whereNumber('report')->name('admin.reports.after-photo.destroy');
});

Route::get('/portal', function () {
    return view('portal');
});

// Old single-page dashboard is retired — resources/views/admin.blade.php
// can be deleted. This keeps any old bookmarks/links to /admin working.
Route::get('/admin', function () {
    return redirect()->route('adminlogin');
});

// Any leftover "auth" redirect (Laravel looks for a route named "login") lands on the demo login.
Route::get('/login', fn () => redirect()->route('adminlogin'))->name('login');

/*
|--------------------------------------------------------------------------
| ADMIN LOGIN (DEMO: plain array + session, no database)
|--------------------------------------------------------------------------
*/

// ORIGINAL (database login) - commented out for the demo:
// Route::get('/adminlogin', [AdminLoginController::class, 'show'])->name('adminlogin');
//
// Route::post('/adminlogin', [AdminLoginController::class, 'login'])
//     ->middleware('throttle:5,1');

// DEMO admin accounts (plain array, no database)
$demoAdmins = [
    ['name' => 'Demo Admin', 'email' => 'admin@panabocity.gov.ph', 'password' => 'admin123'],
];

// GET: show the login page
Route::get('/adminlogin', fn () => view('auth.adminlogin'))->name('adminlogin');

// POST: check the array, then store the "logged in" admin in the session
Route::post('/adminlogin', function (Request $request) use ($demoAdmins) {
    $data = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    $email    = trim($data['email']);
    $password = trim($data['password']);

    foreach ($demoAdmins as $admin) {
        if (strcasecmp($admin['email'], $email) === 0) {
            if (hash_equals($admin['password'], $password)) {
                $request->session()->regenerate();
                session(['demo_admin' => [
                    'name'         => $admin['name'],
                    'email'        => $admin['email'],
                    'logged_in_at' => now()->format('M d, Y h:i A'),
                ]]);

                return redirect()->route('admin.performance')->with('status', 'Signed in as demo admin.');
            }

            return back()->withErrors(['password' => 'Email found, but the password is wrong. (Demo password: admin123)'])->onlyInput('email');
        }
    }

    return back()->withErrors(['email' => 'No demo admin with that email. Expected: ' . $demoAdmins[0]['email']])->onlyInput('email');
})->middleware('throttle:5,1')->name('demo.adminlogin.submit');

// POST: demo sign out (used by the signed-in panel on the login page)
Route::post('/demo/adminlogout', function (Request $request) {
    $request->session()->forget('demo_admin');
    return redirect()->route('adminlogin')->with('status', 'Signed out of the demo.');
})->name('demo.adminlogout');

/*
|--------------------------------------------------------------------------
| TECHNICIAN (DEMO: plain array + session, no database)
|--------------------------------------------------------------------------
| Demo logins (same password for all five crews):
|   electrical.a@panabocity.gov.ph  -> Electrical Crew A   (has the most sample jobs)
|   electrical.b@panabocity.gov.ph  -> Electrical Crew B
|   drainage@panabocity.gov.ph      -> Drainage & Flood Unit
|   road@panabocity.gov.ph          -> Road Repair Team
|   forestry@panabocity.gov.ph      -> Forestry Response Unit
|   password: Patrol#Tech2026
*/

// ORIGINAL (database technician routes) - commented out for the demo:
// Route::get('/techlogin', [TechLoginController::class, 'show'])->name('techlogin');
// Route::post('/techlogin', [TechLoginController::class, 'login'])->middleware('throttle:5,1');
//
// Route::prefix('tech')->name('tech.')->middleware(['auth', 'role:technician'])->group(function () {
//     Route::get('/', [TechController::class, 'index'])->name('dashboard');
//     Route::post('/jobs/{workOrder}/proof', [TechController::class, 'submitProof'])->name('proof');
//     Route::post('/jobs/{workOrder}/block', [TechController::class, 'block'])->name('block');
//     Route::post('/logout', [TechLoginController::class, 'logout'])->name('logout');
// });

// DEMO technician accounts (plain array, no database)
$demoTechs = [
    ['name' => 'Crew A Lead',     'email' => 'electrical.a@panabocity.gov.ph', 'password' => 'Patrol#Tech2026', 'unit' => 'Electrical Crew A'],
    ['name' => 'Crew B Lead',     'email' => 'electrical.b@panabocity.gov.ph', 'password' => 'Patrol#Tech2026', 'unit' => 'Electrical Crew B'],
    ['name' => 'Drainage Lead',   'email' => 'drainage@panabocity.gov.ph',     'password' => 'Patrol#Tech2026', 'unit' => 'Drainage & Flood Unit'],
    ['name' => 'Road Crew Lead',  'email' => 'road@panabocity.gov.ph',         'password' => 'Patrol#Tech2026', 'unit' => 'Road Repair Team'],
    ['name' => 'Forestry Lead',   'email' => 'forestry@panabocity.gov.ph',     'password' => 'Patrol#Tech2026', 'unit' => 'Forestry Response Unit'],
];

// GET: show the login page (this controller method only returns the view, no database)
Route::get('/techlogin', [TechLoginController::class, 'show'])->name('techlogin');

// POST: check the array, then store the "logged in" technician in the session
// (same /techlogin address as before, so the existing form keeps working)
Route::post('/techlogin', function (Request $request) use ($demoTechs) {
    $data = $request->validate([
        'login'    => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $login    = trim($data['login']);
    $password = trim($data['password']);

    foreach ($demoTechs as $tech) {
        if (strcasecmp($tech['email'], $login) === 0 && hash_equals($tech['password'], $password)) {
            $request->session()->regenerate();
            session(['demo_tech' => [
                'name'         => $tech['name'],
                'email'        => $tech['email'],
                'unit'         => $tech['unit'],
                'logged_in_at' => now()->format('M d, Y h:i A'),
            ]]);

            return redirect()->route('tech.dashboard');
        }
    }

    return back()->withErrors(['login' => 'Invalid credentials or technician account not active.'])->onlyInput('login');
})->middleware('throttle:5,1')->name('demo.techlogin.submit');

// DEMO technician dashboard (session arrays, no database). Guarded by the demo login
// (app/Http/Middleware/DemoTechOnly.php, same idea as DemoAdminOnly).
Route::prefix('tech')->name('tech.')->middleware(DemoTechOnly::class)->group(function () {
    Route::get('/', [TechController::class, 'index'])->name('dashboard');
    Route::post('/jobs/{workOrder}/proof', [TechController::class, 'submitProof'])->whereNumber('workOrder')->name('proof');
    Route::post('/jobs/{workOrder}/block', [TechController::class, 'block'])->whereNumber('workOrder')->name('block');

    Route::post('/logout', function (Request $request) {
        $request->session()->forget('demo_tech');
        return redirect()->route('techlogin')->with('status', 'Signed out of the demo.');
    })->name('logout');
});

Route::get('/faq', function () {
    return view('faq');
});

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

// ORIGINAL (database dashboard) - commented out for the demo:
// Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
//     Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');
//
//     Route::get('/performance', [DashboardController::class, 'performance'])->name('performance');
//     Route::get('/trends', [DashboardController::class, 'trends'])->name('trends');
//     Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
//     Route::post('/reports/{report}/dispatch', [DashboardController::class, 'dispatchReport'])->name('reports.dispatch');
//     Route::get('/verification', [DashboardController::class, 'verification'])->name('verification');
//     Route::post('/proofs/{workOrder}/approve', [DashboardController::class, 'approveProof'])->name('proofs.approve');
//     Route::post('/proofs/{workOrder}/reject',  [DashboardController::class, 'rejectProof'])->name('proofs.reject');
//     Route::get('/technicians', [DashboardController::class, 'technicians'])->name('technicians');
//     Route::post('/reports/{report}/verify', [DashboardController::class, 'verifyReport'])->name('reports.verify');
//     Route::post('/reports/{report}/reject', [DashboardController::class, 'rejectReport'])->name('reports.reject');
//
//     Route::post('/incidents', [DashboardController::class, 'store'])->name('incidents.store');
//
//     // Referenced by the Approve/Reject forms in verification.blade.php
//     Route::post('/verification/{incident}/approve', [DashboardController::class, 'approve'])->name('verification.approve');
//     Route::post('/verification/{incident}/reject', [DashboardController::class, 'reject'])->name('verification.reject');
// });

// DEMO admin dashboard (session arrays, no database). Guarded by the demo login.
Route::prefix('admin')->name('admin.')->middleware(DemoAdminOnly::class)->group(function () {
    Route::post('/logout', [DemoDashboardController::class, 'logout'])->name('logout');

    Route::get('/performance', [DemoDashboardController::class, 'performance'])->name('performance');
    Route::get('/trends', [DemoDashboardController::class, 'trends'])->name('trends');
    Route::get('/technicians', [DemoDashboardController::class, 'technicians'])->name('technicians');
    Route::get('/reports', [DemoDashboardController::class, 'reports'])->name('reports');
    Route::get('/verification', [DemoDashboardController::class, 'verification'])->name('verification');

    Route::post('/reports/{report}/verify', [DemoDashboardController::class, 'verifyReport'])->name('reports.verify');
    Route::post('/reports/{report}/reject', [DemoDashboardController::class, 'rejectReport'])->name('reports.reject');
    Route::post('/reports/{report}/dispatch', [DemoDashboardController::class, 'dispatchReport'])->name('reports.dispatch');

    Route::post('/proofs/{workOrder}/approve', [DemoDashboardController::class, 'approveProof'])->name('proofs.approve');
    Route::post('/proofs/{workOrder}/reject', [DemoDashboardController::class, 'rejectProof'])->name('proofs.reject');

    Route::post('/incidents', [DemoDashboardController::class, 'store'])->name('incidents.store');
});