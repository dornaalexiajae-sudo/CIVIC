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
        // Max 5 reports per hour per IP (stops spam and photo-upload abuse)
        RateLimiter::for('report-submissions', function (Request $request) {
            return Limit::perHour(5)->by($request->ip());
        });
    }
}