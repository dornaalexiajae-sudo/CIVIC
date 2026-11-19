<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DuplicateReportsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['panabo.verify_with_osm' => false]);

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'description' => 'Deep pothole in the middle of the road.',
            'photo' => UploadedFile::fake()->image('hazard.jpg', 800, 600),
        ], $overrides);
    }

    private function original(array $attributes = []): Report
    {
        return Report::factory()->create(array_merge([
            'category' => 'road',
            'latitude' => 7.3085,
            'longitude' => 125.6850,
            'barangay' => 'Gredu (Poblacion)',
            'submitted_ip' => '198.51.100.7',
        ], $attributes));
    }

    private function submit(array $overrides = []): Report
    {
        $reference = $this->postJson(route('reports.store'), $this->payload($overrides))->assertCreated()->json('reference');

        return Report::where('reference_code', $reference)->sole();
    }

    public function test_another_residents_report_of_the_same_spot_is_flagged(): void
    {
        $original = $this->original();

        // ~100 m away, still inside the 150 m radius.
        $report = $this->submit(['latitude' => 7.3094]);

        $this->assertSame($original->id, $report->duplicate_of_id);
        $this->assertSame('pending', $report->status);
    }

    public function test_reports_that_do_not_match_are_not_flagged(): void
    {
        $this->original(['category' => 'drainage']);
        $this->original(['latitude' => 7.3120]);           // ~390 m away
        $this->original(['status' => 'resolved', 'resolved_at' => now()]);

        $this->assertNull($this->submit()->duplicate_of_id);
    }

    public function test_a_flag_points_to_the_original_not_to_another_duplicate(): void
    {
        $original = $this->original();
        $this->original(['duplicate_of_id' => $original->id, 'submitted_ip' => '198.51.100.8']);

        $this->assertSame($original->id, $this->submit()->duplicate_of_id);
    }

    public function test_staff_see_the_flag_and_the_resident_count(): void
    {
        $original = $this->original();
        $duplicate = $this->submit();

        $this->actingAs($this->admin)->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('Possible duplicate of')
            ->assertSee('Merge into '.$original->reference_code)
            ->assertSee('Reported by 2 residents')
            ->assertSee(route('admin.reports.merge', $duplicate), false);
    }

    public function test_merging_closes_the_duplicate_and_points_the_resident_to_the_original(): void
    {
        $original = $this->original();
        $duplicate = $this->submit();

        $this->actingAs($this->admin)->post(route('admin.reports.merge', $duplicate))
            ->assertRedirect()
            ->assertSessionHas('success');

        $duplicate->refresh();
        $this->assertSame('rejected', $duplicate->status);
        $this->assertStringContainsString($original->reference_code, $duplicate->rejection_reason);
        $this->assertSame($original->id, $duplicate->duplicate_of_id);
        $this->assertDatabaseHas('report_updates', [
            'report_id' => $duplicate->id,
            'new_status' => 'rejected',
            'user_id' => $this->admin->id,
        ]);
        $this->assertSame('pending', $original->fresh()->status);
    }

    public function test_tracker_points_a_merged_report_to_the_original_by_code_only(): void
    {
        $original = $this->original();
        $duplicate = $this->submit();

        $this->getJson(route('home.track', $duplicate->reference_code))
            ->assertOk()
            ->assertJsonPath('merged_into', null);

        $this->actingAs($this->admin)->post(route('admin.reports.merge', $duplicate));

        $this->getJson(route('home.track', $duplicate->reference_code))
            ->assertOk()
            ->assertJsonPath('status', 'rejected')
            ->assertJsonPath('merged_into', $original->reference_code)
            ->assertJsonMissingPath('duplicate_of_id');
    }

    public function test_not_a_duplicate_clears_the_flag(): void
    {
        $this->original();
        $duplicate = $this->submit();

        $this->actingAs($this->admin)->post(route('admin.reports.not-duplicate', $duplicate))->assertRedirect();

        $duplicate->refresh();
        $this->assertNull($duplicate->duplicate_of_id);
        $this->assertSame('pending', $duplicate->status);
    }

    public function test_an_unflagged_or_dispatched_report_cannot_be_merged(): void
    {
        $plain = $this->original();
        $dispatched = $this->original(['status' => 'in_progress', 'duplicate_of_id' => $plain->id, 'submitted_ip' => '198.51.100.9']);

        $this->actingAs($this->admin);
        $this->post(route('admin.reports.merge', $plain))->assertSessionHasErrors('report');
        $this->post(route('admin.reports.merge', $dispatched))->assertSessionHasErrors('report');

        $this->assertSame('pending', $plain->fresh()->status);
        $this->assertSame('in_progress', $dispatched->fresh()->status);
    }

    public function test_barangay_official_can_merge_only_in_their_barangay(): void
    {
        $official = User::factory()->create(['role' => 'barangay', 'barangay' => 'Gredu (Poblacion)', 'is_active' => true]);
        $original = $this->original();
        $mine = $this->submit();
        $elsewhere = $this->original(['barangay' => 'Cagangohan', 'duplicate_of_id' => $original->id, 'submitted_ip' => '198.51.100.10']);

        $this->actingAs($official);
        $this->post(route('barangay.reports.merge', $elsewhere))->assertNotFound();
        $this->post(route('barangay.reports.merge', $mine))->assertRedirect();

        $this->assertSame('rejected', $mine->fresh()->status);
        $this->assertSame('pending', $elsewhere->fresh()->status);
    }

    public function test_public_responses_do_not_expose_the_link(): void
    {
        $this->original();
        $duplicate = $this->submit();

        $this->getJson(route('map.data'))->assertOk()->assertJsonMissingPath('data.0.duplicate_of_id');
        $this->assertNotNull($duplicate->duplicate_of_id);
    }
}
