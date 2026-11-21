<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * "Forgot password" for every account type (admin, barangay official, technician, resident).
 * All of them live in `users` and sign in with an email, so one flow serves them all.
 */
class PasswordResetController extends Controller
{
    /** Same answer whether or not the email exists, so this page cannot be used to find accounts. */
    public const SENT = 'If that email belongs to an active account, we have sent a link to reset its password. The link works for 60 minutes.';

    public const INVALID_LINK = 'This reset link is invalid or has expired. Request a new one.';

    public function showRequest(): View
    {
        return view('auth.password.forgot');
    }

    public function sendLink(ForgotPasswordRequest $request): RedirectResponse
    {
        try {
            Password::sendResetLink([
                'email' => $request->validated('email'),
                'is_active' => true,
            ]);
        } catch (Throwable $exception) {
            // A mail server problem must not show an error only for real accounts (that would reveal them).
            report($exception);
        }

        return back()->with('status', self::SENT);
    }

    public function showReset(string $token): View
    {
        return view('auth.password.reset', [
            'token' => $token,
            'email' => (string) request()->query('email', ''),
        ]);
    }

    public function reset(ResetPasswordRequest $request): RedirectResponse
    {
        $signInRoute = 'resident.login';

        $status = Password::reset(
            $request->validated() + ['is_active' => true],
            function (User $user, string $password) use (&$signInRoute): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                $signInRoute = match ($user->role) {
                    'admin', 'barangay' => 'adminlogin',
                    'technician' => 'techlogin',
                    default => 'resident.login',
                };

                event(new PasswordReset($user));
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => self::INVALID_LINK]);
        }

        return redirect()->route($signInRoute)
            ->with('status', 'Your password was changed. Sign in with the new one.');
    }
}
