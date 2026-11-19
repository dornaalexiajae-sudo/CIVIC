<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state. Coordinates stay near Panabo's centre (~7.30, 125.68).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(array_keys(Report::CATEGORIES)),
            'status' => 'pending',
            'source' => 'resident',
            'priority' => 'normal',
            'latitude' => fake()->randomFloat(5, 7.28, 7.33),
            'longitude' => fake()->randomFloat(5, 125.66, 125.70),
            'barangay' => fake()->randomElement(config('barangays')),
            'location_details' => fake()->streetName(),
            'landmark' => null,
            'description' => fake()->sentence(10),
            'photo_path' => null,
            'reporter_name' => fake()->name(),
            'reporter_phone' => '0917'.fake()->numerify('#######'),
            'sms_updates' => true,
            'submitted_ip' => fake()->ipv4(),
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => $status,
            'resolved_at' => $status === 'resolved' ? now() : null,
        ]);
    }

    public function rejected(string $reason = 'Outside Panabo City.'): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }
}
