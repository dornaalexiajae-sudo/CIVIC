<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo barangay officials. They sign in on /adminlogin and only see reports
 * from their own barangay (users.barangay must match config/barangays.php).
 */
class BarangaySeeder extends Seeder
{
    /**
     * @var array<string, array{name: string, email: string}>
     */
    public const ACCOUNTS = [
        'Gredu (Poblacion)' => ['name' => 'Gredu Barangay Desk', 'email' => 'gredu@panabocity.gov.ph'],
        'Santo Niño (Poblacion)' => ['name' => 'Santo Niño Barangay Desk', 'email' => 'santonino@panabocity.gov.ph'],
    ];

    public function run(): void
    {
        foreach (self::ACCOUNTS as $barangay => $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('Patrol#Brgy2026'), // defense demo password: change before any public deployment
                    'role' => 'barangay',
                    'barangay' => $barangay,
                    'is_active' => true,
                ]
            );
        }
    }
}
