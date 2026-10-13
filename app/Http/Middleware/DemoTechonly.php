<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * DEMO ONLY: lets a request through only when a demo technician is signed in
 * (session key "demo_tech", set by POST /techlogin in routes/web.php).
 *
 * It also gives the page a throwaway in-memory user (never saved to the database)
 * so auth()->user()->name / ->unit still work in the Blade views.
 */
class DemoTechOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $tech = session('demo_tech');

        if (!$tech) {
            return redirect()->route('techlogin');
        }

        auth()->setUser((new User)->forceFill([
            'id'    => 9001,
            'name'  => $tech['name'],
            'email' => $tech['email'],
            'unit'  => $tech['unit'],
            'role'  => 'technician',
        ]));

        return $next($request);
    }
}