<?php

namespace Database\Factories;

use App\Models\BarangayAdvisory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BarangayAdvisory>
 */
class BarangayAdvisoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barangay' => fake()->randomElement(config('barangays')),
            'title' => fake()->sentence(4),
            'body' => fake()->sentence(14),
            'severity' => 'info',
            'is_published' => true,
            'expires_at' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(['is_published' => false]);
    }

    public function expired(): static
    {
        return $this->state(['expires_at' => now()->subDay()]);
    }
}
