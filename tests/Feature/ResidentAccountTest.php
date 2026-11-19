<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResidentAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);
    }

    private function resident(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => User::RESIDENT,
            'is_active' => true,
            'phone' => '09175550101',
        ], $overrides));
    }

    public function test_resident_can_register_and_lands_on_dashboard(): void
    {
        $this->post(route('resident.register'), [
            'name' => 'Maria Santos',
            'email' => 'Maria@Example.com',
            'phone' => '0917 555 0101',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('resident.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'maria@example.com',
            'role' => 'resident',
            'phone' => '09175550101',
        ]);
    }

    public function test_resident_can_sign_in_but_staff_cannot_use_the_resident_form(): void
    {
        $resident = $this->resident();

        $this->post(route('resident.login'), ['login' => $resident->email, 'password' => 'password'])
            ->assertRedirect(route('resident.dashboard'));
        $this->assertAuthenticatedAs($resident);

        auth()->logout();

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->post(route('resident.login'), ['login' => $admin->email, 'password' => 'password'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_resident_cannot_sign_in_on_staff_pages_or_open_admin(): void
    {
        $resident = $this->resident();

        $this->post('/adminlogin', ['email' => $resident->email, 'password' => 'password']);
        $this->assertGuest();

        $this->actingAs($resident)->get(route('admin.performance'))->assertForbidden();
    }

    public function test_guest_is_sent_to_resident_sign_in(): void
    {
        $this->get(route('resident.dashboard'))->assertRedirect('/signin');
    }

    public function test_report_sent_while_signed_in_is_linked_and_listed(): void
    {
        $resident = $this->resident(['name' => 'Juan Dela Cruz']);
        $other = $this->resident();
        Report::factory()->create(['user_id' => $other->id, 'description' => 'Someone else report text']);

        $response = $this->actingAs($resident)->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'description' => 'Deep pothole in the middle of the road near the school.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ])->assertCreated();

        $report = Report::where('reference_code', $response->json('reference'))->firstOrFail();
        $this->assertSame($resident->id, $report->user_id);
        $this->assertSame('Juan Dela Cruz', $report->reporter_name);
        $this->assertSame('09175550101', $report->reporter_phone);

        $this->actingAs($resident)->get(route('resident.dashboard'))
            ->assertOk()
            ->assertSee($report->reference_code)
            ->assertDontSee('Someone else report text');
    }

    public function test_guest_reports_have_no_owner(): void
    {
        $response = $this->postJson(route('reports.store'), [
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'description' => 'Deep pothole in the middle of the road near the school.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ])->assertCreated();

        $this->assertNull(Report::where('reference_code', $response->json('reference'))->value('user_id'));
    }
}
