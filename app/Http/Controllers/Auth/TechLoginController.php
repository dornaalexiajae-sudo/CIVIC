<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;   // ORIGINAL (database login) - only needed by the commented-out methods below

class TechLoginController extends Controller
{
    // Still used by the demo: GET /techlogin only returns the view (no database).
    public function show()
    {
        return view('auth.techlogin');
    }

    // DEMO NOTE: the demo login (POST /techlogin) and logout (POST /tech/logout) are now
    // closures in routes/web.php, which check the $demoTechs array and the session.
    // The original database methods are kept below, commented out, not deleted.

    /*
    public function login(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required'],
        ]);

        $credentials = [
            'email'     => trim($request->input('login')),
            'password'  => $request->input('password'),
            'role'      => 'technician',
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('tech.dashboard'));
        }

        return back()->withErrors(['login' => 'Invalid credentials.'])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('techlogin');
    }
    */
}