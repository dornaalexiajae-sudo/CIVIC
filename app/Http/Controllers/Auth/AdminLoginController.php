<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLoginController extends Controller
{
    public const FAILED = "Those details don't match an active admin account.";

    /** City admins and barangay officials share this sign-in page. */
    private const ROLES = ['admin', 'barangay'];

    public function show(): View
    {
        return view('auth.adminlogin');
    }

    public function login(AdminLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => trim($request->validated('email')),
            'password' => $request->validated('password'),
            'role' => self::ROLES,
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => self::FAILED])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();

        // A barangay official must never be sent to an admin-only URL they were bounced from.
        return $user->isAdmin()
            ? redirect()->intended($user->homeRoute())
            : redirect()->to($user->homeRoute());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('adminlogin')->with('status', 'You have been signed out.');
    }
}
