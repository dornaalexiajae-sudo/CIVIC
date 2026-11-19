<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportAfterPhotoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    public function test_admin_upload_saves_the_path_and_replaces_the_old_file(): void
    {
        Storage::disk('public')->put('reports/after/old.jpg', 'x');
        $report = Report::factory()->create(['after_photo_path' => 'reports/after/old.jpg']);

        $this->actingAs($this->admin)
            ->post(route('admin.reports.after-photo.store', $report), [
                'photo' => UploadedFile::fake()->image('after.jpg', 800, 600),
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $path = $report->refresh()->after_photo_path;
        $this->assertNotNull($path);
        $this->assertNotSame('reports/after/old.jpg', $path);
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertMissing('reports/after/old.jpg');
    }

    public function test_admin_can_remove_the_after_photo(): void
    {
        Storage::disk('public')->put('reports/after/a.jpg', 'x');
        $report = Report::factory()->create(['after_photo_path' => 'reports/after/a.jpg']);

        $this->actingAs($this->admin)
            ->delete(route('admin.reports.after-photo.destroy', $report))
            ->assertRedirect();

        $this->assertNull($report->refresh()->after_photo_path);
        Storage::disk('public')->assertMissing('reports/after/a.jpg');
    }

    public function test_upload_requires_an_image(): void
    {
        $report = Report::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.reports.after-photo.store', $report), [])
            ->assertSessionHasErrors('photo');
    }

    public function test_technicians_and_guests_cannot_change_after_photos(): void
    {
        $report = Report::factory()->create();
        $tech = User::factory()->create(['role' => 'technician', 'unit' => 'Electrical Crew A', 'is_active' => true]);

        $this->post(route('admin.reports.after-photo.store', $report), [
            'photo' => UploadedFile::fake()->image('after.jpg'),
        ])->assertRedirect(route('adminlogin'));

        $this->actingAs($tech)
            ->delete(route('admin.reports.after-photo.destroy', $report))
            ->assertForbidden();
    }
}
