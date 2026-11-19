<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrunePersonalDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_erases_old_ips_and_contact_details_of_long_closed_reports(): void
    {
        $oldOpen = Report::factory()->create(['created_at' => now()->subDays(100)]);
        $recentOpen = Report::factory()->create(['created_at' => now()->subDays(10)]);
        $oldResolved = Report::factory()->status('resolved')->create();
        $oldResolved->forceFill(['resolved_at' => now()->subDays(40)])->saveQuietly();
        $recentResolved = Report::factory()->status('resolved')->create();
        $oldRejected = Report::factory()->rejected()->create();
        $oldRejected->forceFill(['updated_at' => now()->subDays(40)])->saveQuietly();

        $this->artisan('reports:prune-personal-data')->assertSuccessful();

        $oldOpen->refresh();
        $this->assertNull($oldOpen->submitted_ip);
        $this->assertNotNull($oldOpen->reporter_phone); // still open: the City may need to call back

        $recentOpen->refresh();
        $this->assertNotNull($recentOpen->submitted_ip);
        $this->assertNotNull($recentOpen->reporter_name);

        foreach ([$oldResolved, $oldRejected] as $report) {
            $report->refresh();
            $this->assertNull($report->reporter_name);
            $this->assertNull($report->reporter_phone);
        }

        $this->assertNotNull($recentResolved->refresh()->reporter_phone);
    }

    public function test_it_is_scheduled_daily(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn ($event) => str_contains((string) $event->command, 'reports:prune-personal-data'));

        $this->assertNotNull($event);
        $this->assertSame('0 0 * * *', $event->expression);
    }
}
