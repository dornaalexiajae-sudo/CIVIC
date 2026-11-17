<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Pins the numbers on the admin Performance and Trends pages, so the queries behind them can
 * change without the charts changing. "Now" is Tuesday 2026-11-17 10:00.
 */
class AdminStatsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-11-17 10:00:00'));
        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->report('2026-11-17 08:00', 'pending', 'Cacao', 'road');
        $this->report('2026-11-15 09:00', 'in_progress', 'Cacao', 'road', dispatched: '2026-11-15 12:00');
        $this->report('2026-11-10 10:00', 'resolved', 'Gredu (Poblacion)', 'streetlight', resolved: '2026-11-16 10:00');
        $this->report('2026-10-01 10:00', 'resolved', 'Gredu (Poblacion)', 'drainage', resolved: '2026-10-02 10:00');
        $this->report('2025-12-01 10:00', 'rejected', 'Cacao', 'tree');
        $this->report('2024-01-01 10:00', 'resolved', 'Cacao', 'tree', resolved: '2024-01-02 10:00');
    }

    private function report(string $created, string $status, string $barangay, string $category, ?string $dispatched = null, ?string $resolved = null): void
    {
        Report::factory()->create([
            'created_at' => $created,
            'updated_at' => $created,
            'status' => $status,
            'barangay' => $barangay,
            'category' => $category,
            'dispatched_at' => $dispatched,
            'resolved_at' => $resolved,
        ]);
    }

    public function test_performance_page_numbers(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.performance'))->assertOk();

        // Response time: 3h (dispatch), 144h and 24h (resolved, never dispatched); the 2024 one is 24h too.
        $response->assertViewHas('avgResponseHours', 48.8);
        $response->assertViewHas('responseSample', 4);

        $daily = $response->viewData('daily');
        $this->assertCount(30, $daily['labels']);
        $this->assertSame('Oct 19', $daily['labels'][0]);
        $this->assertSame('Nov 17', $daily['labels'][29]);
        $this->assertSame([22 => 1, 27 => 1, 29 => 1], array_filter($daily['reported']));
        $this->assertSame([28 => 1], array_filter($daily['resolved']));

        $response->assertViewHas('week', ['reported' => 2, 'reportedPrev' => 1, 'resolved' => 1, 'resolvedPrev' => 0]);
    }

    public function test_trends_page_numbers(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.trends'))->assertOk();

        $trend = $response->viewData('trendData');

        $this->assertSame([0, 0, 0, 0, 1, 0, 1], $trend['week']['reported']->all());
        $this->assertSame([0, 0, 0, 0, 0, 1, 0], $trend['week']['resolved']->all());
        $this->assertEquals(0.1, $trend['week']['prevAvgReported']);
        $this->assertEquals(0, $trend['week']['prevAvgResolved']);

        $this->assertSame([0, 0, 1, 2], $trend['month']['reported']->all());
        $this->assertSame([0, 0, 0, 1], $trend['month']['resolved']->all());

        $this->assertSame('Dec', $trend['year']['labels'][0]);
        $this->assertSame([1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 3], $trend['year']['reported']->all());
        $this->assertSame([0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1], $trend['year']['resolved']->all());
        $this->assertEquals(0, $trend['year']['prevAvgReported']);

        $barangays = $response->viewData('barangayData');

        $this->assertSame(['Cacao'], $barangays['week']['labels']->all());
        $this->assertSame([2], $barangays['week']['categories']['road']->all());
        $this->assertSame([0], $barangays['week']['categories']['tree']->all());

        $this->assertSame(['Cacao', 'Gredu (Poblacion)'], $barangays['year']['labels']->all());
        $this->assertSame([2, 0], $barangays['year']['categories']['road']->all());
        $this->assertSame([1, 0], $barangays['year']['categories']['tree']->all());
        $this->assertSame([0, 1], $barangays['year']['categories']['streetlight']->all());
        $this->assertSame([0, 1], $barangays['year']['categories']['drainage']->all());
    }
}
