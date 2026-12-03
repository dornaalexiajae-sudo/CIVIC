<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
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

        ResetPassword::toMailUsing(function (User $user, string $token): MailMessage {
            $minutes = (int) config('auth.passwords.users.expire', 60);
            $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()]);

            return (new MailMessage)
                ->subject('Reset your CivicPatrol password')
                ->greeting('Hi '.($user->name ?: 'there').',')
                ->line('We got a request to reset the password for your CivicPatrol account.')
                ->action('Set a new password', $resetUrl)
                ->line("This link works for {$minutes} minutes and can only be used once.")
                ->line('If you did not ask for this, you can ignore this email. Your password will not change.')
                ->salutation('— CivicPatrol, Panabo City');
        });
    }
}
