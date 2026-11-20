<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\ReportNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportNote>
 */
class ReportNoteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'report_id' => Report::factory(),
            'body' => fake()->sentence(8),
        ];
    }
}
