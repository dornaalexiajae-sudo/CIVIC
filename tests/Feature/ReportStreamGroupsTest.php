<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReportStreamGroupsTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_list_is_split_into_urgent_and_date_groups(): void
    {
        // Mid-afternoon in Panabo, so "today" is the same day in UTC and Manila.
        $this->travelTo(Carbon::parse('2026-11-18 15:00', 'Asia/Manila'));

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $urgent = Report::factory()->create(['priority' => 'urgent', 'created_at' => now()->subDays(3)]);
        $today = Report::factory()->create(['priority' => 'normal', 'created_at' => now()->subHour()]);
        $yesterday = Report::factory()->create(['priority' => 'normal', 'created_at' => now()->subDay()]);
        $thisWeek = Report::factory()->create(['priority' => 'normal', 'created_at' => now()->subDays(4)]);
        $older = Report::factory()->create(['priority' => 'normal', 'created_at' => now()->subDays(20)]);

        $this->actingAs($admin)->get(route('admin.reports', ['status' => 'all']))
            ->assertOk()
            ->assertSeeInOrder([
                'ov-group-row', 'Urgent', $urgent->reference_code,
                'ov-group-row', 'Today', $today->reference_code,
                'ov-group-row', 'Yesterday', $yesterday->reference_code,
                'ov-group-row', 'Last 7 days', $thisWeek->reference_code,
                'ov-group-row', 'Older', $older->reference_code,
            ], false);
    }

    public function test_day_boundaries_follow_panabo_time_not_utc(): void
    {
        // 07:30 in Panabo is still the previous day in UTC.
        $this->travelTo(Carbon::parse('2026-11-18 07:30', 'Asia/Manila'));

        // Timestamps are stored in UTC (app.timezone), as real submissions are.
        $earlyToday = Report::factory()->create(['priority' => 'normal', 'created_at' => Carbon::parse('2026-11-18 06:00', 'Asia/Manila')->utc()]);
        $lateYesterday = Report::factory()->create(['priority' => 'normal', 'created_at' => Carbon::parse('2026-11-17 23:00', 'Asia/Manila')->utc()]);

        $this->assertSame('Today', $earlyToday->fresh()->streamGroupLabel());
        $this->assertSame('Yesterday', $lateYesterday->fresh()->streamGroupLabel());
    }
}
