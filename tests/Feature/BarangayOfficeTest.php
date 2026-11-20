<?php

namespace Tests\Feature;

use App\Models\BarangayAdvisory;
use App\Models\BarangayProfile;
use App\Models\Report;
use App\Models\ReportNote;
use App\Models\User;
use Database\Seeders\BarangaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The barangay official's own screens: overview, queue tools, map, export, notes, advisories, office details. */
class BarangayOfficeTest extends TestCase
{
    use RefreshDatabase;

    private const HOME = 'Gredu (Poblacion)';

    private const OTHER = 'Cagangohan';

    private User $official;

    protected function setUp(): void
    {
        parent::setUp();

        $this->official = User::factory()->create([
            'role' => 'barangay',
            'barangay' => self::HOME,
            'is_active' => true,
        ]);
    }

    public function test_overview_counts_only_this_barangays_reports(): void
    {
        Report::factory()->count(2)->create(['barangay' => self::HOME]);
        Report::factory()->status('in_progress')->create(['barangay' => self::HOME]);
        Report::factory()->count(5)->create(['barangay' => self::OTHER]);

        $response = $this->actingAs($this->official)->get(route('barangay.dashboard'))->assertOk();

        $response->assertSee('Brgy. '.self::HOME)
            ->assertViewHas('summary', fn (array $summary) => $summary['needsAction'] === 2
                && $summary['inProgress'] === 1
                && $summary['total'] === 3);
    }

    public function test_overview_lists_urgent_reports_first_and_hides_other_barangays(): void
    {
        $normal = Report::factory()->create(['barangay' => self::HOME]);
        $urgent = Report::factory()->create(['barangay' => self::HOME, 'priority' => 'urgent']);
        $elsewhere = Report::factory()->create(['barangay' => self::OTHER, 'priority' => 'urgent']);

        $this->actingAs($this->official)->get(route('barangay.dashboard'))
            ->assertOk()
            ->assertSeeInOrder([$urgent->reference_code, $normal->reference_code])
            ->assertDontSee($elsewhere->reference_code);
    }

    public function test_overview_trend_covers_six_months_and_counts_fixed_reports(): void
    {
        Report::factory()->status('resolved')->create(['barangay' => self::HOME, 'created_at' => now()->subDays(3)]);

        $this->actingAs($this->official)->get(route('barangay.dashboard'))
            ->assertViewHas('trend', fn (array $trend) => count($trend['labels']) === 6
                && array_sum($trend['reported']) === 1
                && array_sum($trend['fixed']) === 1);
    }

    public function test_queue_search_matches_code_and_street_inside_this_barangay_only(): void
    {
        $match = Report::factory()->create(['barangay' => self::HOME, 'location_details' => 'Rizal Street corner Mabini']);
        $other = Report::factory()->create(['barangay' => self::HOME, 'location_details' => 'Quezon Avenue']);
        $elsewhere = Report::factory()->create(['barangay' => self::OTHER, 'location_details' => 'Rizal Street']);

        $this->actingAs($this->official)->get(route('barangay.reports', ['q' => 'Rizal']))
            ->assertOk()
            ->assertSee($match->reference_code)
            ->assertDontSee($other->reference_code)
            ->assertDontSee($elsewhere->reference_code);

        $this->get(route('barangay.reports', ['q' => $other->reference_code]))
            ->assertSee($other->reference_code)
            ->assertDontSee($match->reference_code);
    }

    public function test_queue_category_filter_ignores_unknown_values(): void
    {
        $road = Report::factory()->create(['barangay' => self::HOME, 'category' => 'road']);
        $tree = Report::factory()->create(['barangay' => self::HOME, 'category' => 'tree']);

        $this->actingAs($this->official)->get(route('barangay.reports', ['category' => 'road']))
            ->assertSee($road->reference_code)
            ->assertDontSee($tree->reference_code);

        $this->get(route('barangay.reports', ['category' => 'not-a-category']))
            ->assertSee($road->reference_code)
            ->assertSee($tree->reference_code);
    }

    public function test_search_treats_percent_signs_literally(): void
    {
        $report = Report::factory()->create(['barangay' => self::HOME, 'location_details' => 'Purok 1']);

        $this->actingAs($this->official)->get(route('barangay.reports', ['q' => '%']))
            ->assertOk()
            ->assertDontSee($report->reference_code);
    }

    public function test_map_only_has_pins_from_this_barangay_and_leaves_out_rejected_ones(): void
    {
        $mine = Report::factory()->create(['barangay' => self::HOME]);
        $rejected = Report::factory()->rejected()->create(['barangay' => self::HOME]);
        $elsewhere = Report::factory()->create(['barangay' => self::OTHER]);

        $this->actingAs($this->official)->get(route('barangay.map'))
            ->assertOk()
            ->assertSee($mine->reference_code)
            ->assertDontSee($rejected->reference_code)
            ->assertDontSee($elsewhere->reference_code);
    }

    public function test_csv_export_has_only_this_barangays_reports_and_no_reporter_details(): void
    {
        $mine = Report::factory()->create([
            'barangay' => self::HOME,
            'reporter_name' => 'Maria Santos',
            'reporter_phone' => '09171234567',
            'submitted_ip' => '203.0.113.9',
            'description' => '=HYPERLINK("http://example.test")',
        ]);
        $elsewhere = Report::factory()->create(['barangay' => self::OTHER]);

        $response = $this->actingAs($this->official)->get(route('barangay.reports.export'));

        $response->assertOk()->assertDownload();
        $csv = $response->streamedContent();

        $this->assertStringContainsString($mine->reference_code, $csv);
        $this->assertStringNotContainsString($elsewhere->reference_code, $csv);
        $this->assertStringNotContainsString('Maria Santos', $csv);
        $this->assertStringNotContainsString('09171234567', $csv);
        $this->assertStringNotContainsString('203.0.113.9', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
    }

    public function test_official_adds_a_staff_note_and_sees_it_on_the_report_page(): void
    {
        $report = Report::factory()->create(['barangay' => self::HOME]);

        $this->actingAs($this->official)
            ->post(route('barangay.reports.notes.store', $report), ['body' => 'Called the purok leader.'])
            ->assertRedirect();

        $this->assertDatabaseHas('report_notes', ['report_id' => $report->id, 'user_id' => $this->official->id, 'body' => 'Called the purok leader.']);

        $this->get(route('barangay.reports.show', $report))
            ->assertOk()
            ->assertSee('Called the purok leader.')
            ->assertSee('Staff only');
    }

    public function test_note_needs_text_and_cannot_be_added_to_another_barangays_report(): void
    {
        $mine = Report::factory()->create(['barangay' => self::HOME]);
        $elsewhere = Report::factory()->create(['barangay' => self::OTHER]);

        $this->actingAs($this->official)->post(route('barangay.reports.notes.store', $mine), ['body' => ''])->assertSessionHasErrors('body');
        $this->post(route('barangay.reports.notes.store', $elsewhere), ['body' => 'Sneaky note'])->assertNotFound();

        $this->assertSame(0, ReportNote::count());
    }

    public function test_staff_notes_never_reach_the_public_tracker(): void
    {
        $report = Report::factory()->create(['barangay' => self::HOME]);
        ReportNote::factory()->create(['report_id' => $report->id, 'body' => 'Internal remark XYZ']);

        $this->getJson(route('home.track', $report->reference_code))->assertOk()->assertDontSee('Internal remark XYZ');
    }

    public function test_official_posts_an_advisory_for_their_own_barangay(): void
    {
        $this->actingAs($this->official)->post(route('barangay.advisories.store'), [
            'title' => 'Water interruption Sunday',
            'body' => 'No water from 8 AM to 2 PM while the pipe is repaired.',
            'severity' => 'warning',
            'expires_on' => now()->addDays(3)->toDateString(),
            'is_published' => '1',
            // A forged barangay must be ignored.
            'barangay' => self::OTHER,
        ])->assertRedirect(route('barangay.advisories.index'));

        $advisory = BarangayAdvisory::sole();
        $this->assertSame(self::HOME, $advisory->barangay);
        $this->assertSame($this->official->id, $advisory->user_id);
        $this->assertTrue($advisory->isLive());
    }

    public function test_advisory_is_validated(): void
    {
        $this->actingAs($this->official)->post(route('barangay.advisories.store'), [
            'title' => '',
            'body' => 'short',
            'severity' => 'catastrophic',
            'expires_on' => now()->subDay()->toDateString(),
        ])->assertSessionHasErrors(['title', 'body', 'severity', 'expires_on']);

        $this->assertSame(0, BarangayAdvisory::count());
    }

    public function test_official_edits_takes_down_and_deletes_their_advisory(): void
    {
        $advisory = BarangayAdvisory::factory()->create(['barangay' => self::HOME, 'title' => 'Old title']);

        $this->actingAs($this->official)->put(route('barangay.advisories.update', $advisory), [
            'title' => 'New title',
            'body' => 'Updated details for residents of the barangay.',
            'severity' => 'urgent',
            'is_published' => '1',
        ])->assertRedirect();
        $this->assertSame('New title', $advisory->refresh()->title);
        $this->assertSame('urgent', $advisory->severity);

        $this->post(route('barangay.advisories.toggle', $advisory))->assertRedirect();
        $this->assertFalse($advisory->refresh()->is_published);

        $this->delete(route('barangay.advisories.destroy', $advisory))->assertRedirect();
        $this->assertModelMissing($advisory);
    }

    public function test_official_cannot_touch_another_barangays_advisory(): void
    {
        $theirs = BarangayAdvisory::factory()->create(['barangay' => self::OTHER, 'title' => 'Theirs']);

        $this->actingAs($this->official)->get(route('barangay.advisories.edit', $theirs))->assertNotFound();
        $this->put(route('barangay.advisories.update', $theirs), ['title' => 'Hacked', 'body' => 'Hacked body text here.', 'severity' => 'info'])->assertNotFound();
        $this->post(route('barangay.advisories.toggle', $theirs))->assertNotFound();
        $this->delete(route('barangay.advisories.destroy', $theirs))->assertNotFound();

        $this->assertSame('Theirs', $theirs->refresh()->title);
    }

    public function test_advisory_list_only_shows_this_barangays_advisories(): void
    {
        BarangayAdvisory::factory()->create(['barangay' => self::HOME, 'title' => 'Our notice']);
        BarangayAdvisory::factory()->create(['barangay' => self::OTHER, 'title' => 'Their notice']);

        $this->actingAs($this->official)->get(route('barangay.advisories.index'))
            ->assertOk()
            ->assertSee('Our notice')
            ->assertDontSee('Their notice');
    }

    public function test_public_page_shows_only_live_advisories_and_the_office_details(): void
    {
        BarangayAdvisory::factory()->create(['barangay' => self::HOME, 'title' => 'Live notice']);
        BarangayAdvisory::factory()->draft()->create(['barangay' => self::HOME, 'title' => 'Draft notice']);
        BarangayAdvisory::factory()->expired()->create(['barangay' => self::HOME, 'title' => 'Expired notice']);
        BarangayAdvisory::factory()->create(['barangay' => self::OTHER, 'title' => 'Other barangay notice']);
        BarangayProfile::factory()->create(['barangay' => self::HOME, 'captain_name' => 'Kap. Dela Cruz', 'contact_phone' => '09170000000']);

        $this->get(route('advisories', ['barangay' => self::HOME]))
            ->assertOk()
            ->assertSee('Live notice')
            ->assertSee('Kap. Dela Cruz')
            ->assertDontSee('Draft notice')
            ->assertDontSee('Expired notice')
            ->assertDontSee('Other barangay notice');

        $this->get(route('advisories'))
            ->assertSee('Live notice')
            ->assertSee('Other barangay notice')
            ->assertDontSee('Draft notice');
    }

    public function test_public_page_never_shows_who_wrote_an_advisory(): void
    {
        $author = User::factory()->create(['role' => 'barangay', 'barangay' => self::HOME, 'name' => 'Secret Author Name']);
        BarangayAdvisory::factory()->create(['barangay' => self::HOME, 'user_id' => $author->id]);

        $this->get(route('advisories'))->assertOk()->assertDontSee('Secret Author Name');
    }

    public function test_public_page_escapes_advisory_text(): void
    {
        BarangayAdvisory::factory()->create(['barangay' => self::HOME, 'body' => '<script>alert(1)</script> Bring gloves.']);

        $this->get(route('advisories'))->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertSee('Bring gloves.');
    }

    public function test_official_saves_the_barangay_details_once_per_barangay(): void
    {
        $this->actingAs($this->official)->put(route('barangay.profile.update'), [
            'captain_name' => 'Juan Dela Cruz',
            'contact_phone' => '(084) 822-1234',
            'contact_email' => 'hall@example.test',
            'office_address' => 'Barangay Hall, Gredu',
            'office_hours' => 'Mon-Fri 8-5',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->put(route('barangay.profile.update'), ['captain_name' => 'Juan Dela Cruz II'])->assertRedirect();

        $profile = BarangayProfile::sole();
        $this->assertSame(self::HOME, $profile->barangay);
        $this->assertSame('Juan Dela Cruz II', $profile->captain_name);

        $this->get(route('barangay.profile.edit'))->assertOk()->assertSee('Juan Dela Cruz II');
    }

    public function test_profile_rejects_a_bad_phone_and_email(): void
    {
        $this->actingAs($this->official)->put(route('barangay.profile.update'), [
            'contact_phone' => 'call me maybe',
            'contact_email' => 'not-an-email',
        ])->assertSessionHasErrors(['contact_phone', 'contact_email']);
    }

    public function test_new_screens_are_closed_to_other_roles_and_guests(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $tech = User::factory()->create(['role' => 'technician', 'is_active' => true]);

        foreach (['barangay.map', 'barangay.advisories.index', 'barangay.profile.edit', 'barangay.reports.export'] as $route) {
            $this->actingAs($admin)->get(route($route))->assertForbidden();
            $this->actingAs($tech)->get(route($route))->assertForbidden();
        }

        auth()->logout();
        $this->get(route('barangay.map'))->assertRedirect('/adminlogin');
    }

    public function test_demo_seeder_gives_each_demo_barangay_an_office_and_an_advisory(): void
    {
        $this->seed(BarangaySeeder::class);

        $this->assertSame(count(BarangaySeeder::ACCOUNTS), BarangayProfile::count());
        $this->assertSame(count(BarangaySeeder::ACCOUNTS), BarangayAdvisory::live()->count());
    }

    public function test_sidebar_links_the_new_barangay_screens(): void
    {
        $this->actingAs($this->official)->get(route('barangay.dashboard'))
            ->assertSee(route('barangay.reports'), false)
            ->assertSee(route('barangay.map'), false)
            ->assertSee(route('barangay.advisories.index'), false)
            ->assertSee(route('barangay.profile.edit'), false);
    }
}
