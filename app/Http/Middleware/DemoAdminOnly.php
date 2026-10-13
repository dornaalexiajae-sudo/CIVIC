<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoAdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('demo_admin')) {
            return redirect()->route('adminlogin')->with('status', 'Please sign in to continue.');
        }

        return $next($request);
    }
}