<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkOrder>
 */
class WorkOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'report_id' => Report::factory()->status('in_progress'),
            'technician_id' => null,
            'assigned_by' => User::factory()->state(['role' => 'admin']),
            'unit' => fake()->randomElement(Report::UNITS),
            'status' => 'assigned',
            'review_status' => 'none',
        ];
    }

    public function proofSubmitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'review_status' => 'submitted',
            'field_log' => 'Repair finished and tested on site.',
            'proof_submitted_at' => now(),
        ]);
    }

    public function blocked(string $reason = 'no_materials'): static
    {
        return $this->state(fn (array $attributes) => [
            'blocked_at' => now(),
            'blocked_reason' => $reason,
            'blocked_note' => 'Waiting for parts.',
        ]);
    }
}
