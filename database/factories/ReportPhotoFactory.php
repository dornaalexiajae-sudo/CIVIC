<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\ReportPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportPhoto>
 */
class ReportPhotoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'report_id' => Report::factory(),
            'path' => 'reports/'.fake()->uuid().'.jpg',
            'sort_order' => 1,
        ];
    }
}
