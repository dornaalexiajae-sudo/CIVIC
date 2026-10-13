<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TechLoginController extends Controller
{
    public function show()
    {
        return view('auth.techlogin');
    }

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
}
