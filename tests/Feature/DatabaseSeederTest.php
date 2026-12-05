<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_build_a_demo_ready_database(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', config('app.admin_email'))->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('admin123', $admin->password));

        $technicianUnits = User::where('role', 'technician')->pluck('unit')->sort()->values()->all();
        $this->assertSame(collect(Report::UNITS)->sort()->values()->all(), $technicianUnits);
        $this->assertTrue(Hash::check('Patrol#Tech2026', User::where('email', 'electrical.a@panabocity.gov.ph')->value('password')));

        foreach (Report::STATUSES as $status) {
            $this->assertTrue(Report::where('status', $status)->exists(), "No seeded report is {$status}.");
        }
        $this->assertSame(0, Report::where('status', 'resolved')->whereNull('resolved_at')->count());
        $this->assertSame(0, Report::whereDoesntHave('updates')->count());
        $this->assertSame(0, Report::where('reference_code', 'not like', 'CP-%')->count());

        $this->assertTrue(WorkOrder::where('review_status', 'submitted')->exists());
        $this->assertTrue(WorkOrder::where('review_status', 'rejected')->exists());
        $this->assertTrue(WorkOrder::whereNotNull('blocked_at')->exists());
        $this->assertSame(
            0,
            Report::whereIn('status', ['in_progress', 'resolved'])->whereDoesntHave('workOrders')->count()
        );
    }
}
