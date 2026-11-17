<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StaffAccountsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true, 'password' => 'admin-pass-123']);
    }

    public function test_admin_sees_the_staff_list(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);

        $this->actingAs($this->admin)->get(route('admin.accounts.index'))
            ->assertOk()
            ->assertSee($tech->name)
            ->assertSee('Road Repair Team');
    }

    public function test_admin_creates_a_barangay_official(): void
    {
        $this->actingAs($this->admin)->post(route('admin.accounts.store'), [
            'name' => 'Kasilak Desk',
            'email' => 'Kasilak@PanaboCity.gov.ph',
            'phone' => '09171234567',
            'role' => 'barangay',
            'barangay' => 'Kasilak',
            'unit' => 'Road Repair Team', // ignored for a barangay official
            'password' => 'Brgy#Pass2026',
            'password_confirmation' => 'Brgy#Pass2026',
        ])->assertRedirect(route('admin.accounts.index'));

        $account = User::where('email', 'kasilak@panabocity.gov.ph')->sole();
        $this->assertSame('barangay', $account->role);
        $this->assertSame('Kasilak', $account->barangay);
        $this->assertNull($account->unit);
        $this->assertTrue($account->is_active);
        $this->assertTrue(Hash::check('Brgy#Pass2026', $account->password));
    }

    public function test_technician_needs_a_crew_and_barangay_official_needs_a_barangay(): void
    {
        $this->actingAs($this->admin)->post(route('admin.accounts.store'), [
            'name' => 'No Crew',
            'email' => 'nocrew@panabocity.gov.ph',
            'role' => 'technician',
            'password' => 'Tech#Pass2026',
            'password_confirmation' => 'Tech#Pass2026',
        ])->assertSessionHasErrors('unit');

        $this->post(route('admin.accounts.store'), [
            'name' => 'No Barangay',
            'email' => 'nobrgy@panabocity.gov.ph',
            'role' => 'barangay',
            'barangay' => 'Not A Real Place',
            'password' => 'Brgy#Pass2026',
            'password_confirmation' => 'Brgy#Pass2026',
        ])->assertSessionHasErrors('barangay');
    }

    public function test_admin_edits_an_account_and_keeps_the_password_when_blank(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'password' => 'Old#Pass2026']);

        $this->actingAs($this->admin)->put(route('admin.accounts.update', $tech), [
            'name' => 'Road Crew Lead',
            'email' => $tech->email,
            'role' => 'technician',
            'unit' => 'Drainage & Flood Unit',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.accounts.index'));

        $tech->refresh();
        $this->assertSame('Drainage & Flood Unit', $tech->unit);
        $this->assertTrue(Hash::check('Old#Pass2026', $tech->password));
    }

    public function test_deactivated_staff_cannot_sign_in(): void
    {
        $tech = User::factory()->create([
            'role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true,
            'email' => 'road@panabocity.gov.ph', 'password' => 'Patrol#Tech2026',
        ]);

        $this->actingAs($this->admin)->post(route('admin.accounts.toggle', $tech))->assertRedirect();
        $this->assertFalse($tech->refresh()->is_active);

        auth()->logout();
        $this->post('/techlogin', ['login' => 'road@panabocity.gov.ph', 'password' => 'Patrol#Tech2026'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_admin_cannot_deactivate_or_demote_themselves(): void
    {
        $this->actingAs($this->admin)->post(route('admin.accounts.toggle', $this->admin))->assertSessionHasErrors('account');
        $this->assertTrue($this->admin->refresh()->is_active);

        $this->put(route('admin.accounts.update', $this->admin), [
            'name' => $this->admin->name,
            'email' => $this->admin->email,
            'role' => 'technician',
            'unit' => 'Road Repair Team',
        ])->assertSessionHasErrors('role');
        $this->assertSame('admin', $this->admin->refresh()->role);
    }

    public function test_non_admins_cannot_manage_accounts(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true]);

        $this->actingAs($tech)->get(route('admin.accounts.index'))->assertForbidden();
        $this->actingAs($tech)->post(route('admin.accounts.store'), [])->assertForbidden();
    }

    public function test_staff_update_their_own_details_and_password(): void
    {
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Road Repair Team', 'is_active' => true, 'password' => 'Old#Pass2026']);

        $this->actingAs($tech)->get(route('account.edit'))->assertOk()->assertSee('Road Repair Team');

        $this->put(route('account.update'), ['name' => 'New Name', 'email' => $tech->email, 'phone' => '09181234567'])
            ->assertSessionHasNoErrors();
        $this->assertSame('New Name', $tech->refresh()->name);
        $this->assertSame('09181234567', $tech->phone);

        $this->put(route('account.password'), [
            'current_password' => 'wrong-password',
            'password' => 'New#Pass2026',
            'password_confirmation' => 'New#Pass2026',
        ])->assertSessionHasErrors('current_password');

        $this->put(route('account.password'), [
            'current_password' => 'Old#Pass2026',
            'password' => 'New#Pass2026',
            'password_confirmation' => 'New#Pass2026',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('New#Pass2026', $tech->refresh()->password));
    }

    public function test_guests_cannot_open_my_account(): void
    {
        $this->get(route('account.edit'))->assertRedirect('/adminlogin');
    }
}
