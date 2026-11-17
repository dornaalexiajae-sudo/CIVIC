<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Max 20 reports per hour per IP: stops spam and photo-upload abuse, but leaves room for
        // several residents behind one shared barangay/mobile-carrier IP during a calamity.
        RateLimiter::for('report-submissions', function (Request $request) {
            return Limit::perHour(20)->by($request->ip());
        });
    }
}
