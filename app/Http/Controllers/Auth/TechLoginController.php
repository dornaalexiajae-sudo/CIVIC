<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\TechLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TechLoginController extends Controller
{
    public const FAILED = "Those details don't match an active technician account.";

    public function show(): View
    {
        return view('auth.techlogin');
    }

    /** The form field is called `login`; it holds the crew email. */
    public function login(TechLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => trim($request->validated('login')),
            'password' => $request->validated('password'),
            'role' => 'technician',
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['login' => self::FAILED])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('tech.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('techlogin')->with('status', 'You have been signed out.');
    }
}
