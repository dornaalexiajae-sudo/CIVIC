<?php

namespace Database\Factories;

use App\Models\BarangayProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BarangayProfile>
 */
class BarangayProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barangay' => fake()->unique()->randomElement(config('barangays')),
            'captain_name' => fake()->name(),
            'contact_phone' => '0917'.fake()->numerify('#######'),
            'contact_email' => fake()->unique()->safeEmail(),
            'office_address' => 'Barangay Hall, '.fake()->streetName(),
            'office_hours' => 'Mon-Fri, 8:00 AM to 5:00 PM',
        ];
    }
}
