<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\ReportUpdate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportUpdate>
 */
class ReportUpdateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'report_id' => Report::factory(),
            'title' => Report::STATUS_LABELS['in_review'],
            'note' => fake()->sentence(),
            'status' => 'in_review',
            'old_status' => 'pending',
            'new_status' => 'in_review',
        ];
    }
}
