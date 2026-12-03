<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\PasswordResetController;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function roles(): array
    {
        return [
            'admin' => ['admin', 'adminlogin'],
            'barangay official' => ['barangay', 'adminlogin'],
            'technician' => ['technician', 'techlogin'],
            'resident' => ['resident', 'resident.login'],
        ];
    }

    public function test_every_sign_in_page_links_to_forgot_password(): void
    {
        foreach (['adminlogin', 'techlogin', 'resident.login'] as $page) {
            $this->get(route($page))->assertOk()->assertSee(route('password.request'), false);
        }

        $this->get(route('password.request'))->assertOk();
    }

    #[DataProvider('roles')]
    public function test_any_account_can_reset_its_password_from_an_emailed_link(string $role, string $signInRoute): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => $role, 'is_active' => true]);

        $this->post(route('password.email'), ['email' => strtoupper($user->email)])
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use (&$token) {
            $token = $n->token;

            return true;
        });

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewSecret123',
            'password_confirmation' => 'NewSecret123',
        ])->assertRedirect(route($signInRoute));

        $this->assertTrue(Hash::check('NewSecret123', $user->fresh()->password));
    }

    public function test_the_reset_email_is_branded_and_links_to_the_reset_page(): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => 'resident', 'is_active' => true, 'name' => 'Maria Santos']);

        $this->post(route('password.email'), ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $mail = $notification->toMail($user);
            $resetUrl = route('password.reset', ['token' => $notification->token, 'email' => $user->email]);

            $this->assertSame('Reset your CivicPatrol password', $mail->subject);
            $this->assertSame('Hi Maria Santos,', $mail->greeting);
            $this->assertSame($resetUrl, $mail->actionUrl);
            $this->assertStringContainsString('60 minutes', implode(' ', $mail->outroLines));

            return true;
        });
    }

    public function test_an_unknown_email_gets_the_same_answer_and_no_mail(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'nobody@example.com'])
            ->assertSessionHas('status', PasswordResetController::SENT);

        Notification::assertNothingSent();
    }

    public function test_a_deactivated_account_gets_no_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['role' => 'technician', 'is_active' => false]);

        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_a_wrong_token_or_weak_password_does_not_change_anything(): void
    {
        $user = User::factory()->create(['role' => 'resident']);
        $old = $user->password;

        $this->from(route('password.request'))->post(route('password.update'), [
            'token' => 'not-a-real-token',
            'email' => $user->email,
            'password' => 'NewSecret123',
            'password_confirmation' => 'NewSecret123',
        ])->assertSessionHasErrors('email');

        $this->post(route('password.update'), [
            'token' => 'x',
            'email' => $user->email,
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');

        $this->assertSame($old, $user->fresh()->password);
    }
}
