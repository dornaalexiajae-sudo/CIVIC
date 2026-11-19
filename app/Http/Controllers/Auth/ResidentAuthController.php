<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResidentRegisterRequest;
use App\Http\Requests\Auth\TechLoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Resident accounts are optional. Anyone can still report without one; signing in only
 * keeps a resident's reports together on /my-reports and fills in their contact details.
 */
class ResidentAuthController extends Controller
{
    public const FAILED = "Those details don't match a resident account.";

    public function showLogin(): View|RedirectResponse
    {
        return $this->alreadySignedIn() ?? view('auth.residentlogin');
    }

    /** The form posts `login` (email) and `password`, same shape as the crew form. */
    public function login(TechLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'email' => strtolower(trim($request->validated('login'))),
            'password' => $request->validated('password'),
            'role' => User::RESIDENT,
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['login' => self::FAILED])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('resident.dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        return $this->alreadySignedIn() ?? view('auth.residentregister');
    }

    public function register(ResidentRegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => User::RESIDENT,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('resident.dashboard')
            ->with('status', 'Welcome, '.$user->name.'! Your account is ready.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('resident.login')->with('status', 'You have been signed out.');
    }

    /** A signed-in user opening the sign-in / sign-up page goes to their own dashboard. */
    private function alreadySignedIn(): ?RedirectResponse
    {
        $user = Auth::user();

        return $user && $user->is_active ? redirect()->to($user->homeRoute()) : null;
    }
}
