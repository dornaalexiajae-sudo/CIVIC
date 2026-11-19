<?php

namespace Tests\Feature;

use App\Http\Controllers\Auth\AdminLoginController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffLoginTest extends TestCase
{
    use RefreshDatabase;

    private function admin(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'email' => 'admin@panabocity.gov.ph',
            'password' => 'admin123',
            'role' => 'admin',
            'is_active' => true,
        ], $overrides));
    }

    public function test_admin_can_log_in_and_reach_the_dashboard(): void
    {
        $admin = $this->admin();

        $this->post('/adminlogin', ['email' => 'admin@panabocity.gov.ph', 'password' => 'admin123'])
            ->assertRedirect(route('admin.performance'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.performance'))->assertOk()->assertSee($admin->email);
    }

    public function test_wrong_password_is_rejected_with_a_generic_message(): void
    {
        $this->admin();

        $this->from('/adminlogin')
            ->post('/adminlogin', ['email' => 'admin@panabocity.gov.ph', 'password' => 'nope'])
            ->assertRedirect('/adminlogin')
            ->assertSessionHasErrors(['email' => AdminLoginController::FAILED]);

        $this->assertGuest();
    }

    public function test_inactive_admin_cannot_log_in(): void
    {
        $this->admin(['is_active' => false]);

        $this->post('/adminlogin', ['email' => 'admin@panabocity.gov.ph', 'password' => 'admin123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_technician_cannot_use_the_admin_login_or_admin_pages(): void
    {
        $tech = User::factory()->create([
            'email' => 'road@panabocity.gov.ph',
            'password' => 'Patrol#Tech2026',
            'role' => 'technician',
            'unit' => 'Road Repair Team',
            'is_active' => true,
        ]);

        $this->post('/adminlogin', ['email' => $tech->email, 'password' => 'Patrol#Tech2026'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($tech)->get(route('admin.reports'))->assertForbidden();
    }

    public function test_guests_are_sent_to_the_right_login_page(): void
    {
        $this->get(route('admin.reports'))->assertRedirect('/adminlogin');
        $this->get(route('tech.dashboard'))->assertRedirect('/techlogin');
    }

    public function test_technician_logs_in_with_the_login_field(): void
    {
        $tech = User::factory()->create([
            'email' => 'road@panabocity.gov.ph',
            'password' => 'Patrol#Tech2026',
            'role' => 'technician',
            'unit' => 'Road Repair Team',
            'is_active' => true,
        ]);

        $this->post('/techlogin', ['login' => 'road@panabocity.gov.ph', 'password' => 'Patrol#Tech2026'])
            ->assertRedirect(route('tech.dashboard'));

        $this->assertAuthenticatedAs($tech);
    }

    public function test_admin_can_log_out(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.logout'))
            ->assertRedirect(route('adminlogin'));

        $this->assertGuest();
    }
}
