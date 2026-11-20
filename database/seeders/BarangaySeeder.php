<?php

namespace Database\Seeders;

use App\Models\BarangayAdvisory;
use App\Models\BarangayProfile;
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

            $this->seedOffice($barangay, $account['email']);
        }
    }

    /**
     * Office details and a sample advisory per demo barangay. Demo contact numbers are placeholders:
     * replace them in the barangay portal (Barangay details) before any public deployment.
     */
    private function seedOffice(string $barangay, string $officialEmail): void
    {
        BarangayProfile::updateOrCreate(
            ['barangay' => $barangay],
            [
                'office_address' => "Barangay Hall, {$barangay}, Panabo City",
                'office_hours' => 'Mon-Fri, 8:00 AM to 5:00 PM',
            ]
        );

        BarangayAdvisory::updateOrCreate(
            ['barangay' => $barangay, 'title' => 'Clean-up drive this Saturday'],
            [
                'user_id' => User::where('email', $officialEmail)->value('id'),
                'body' => 'Residents are invited to join the barangay clean-up drive. Bring gloves and a sack. Meet at the Barangay Hall at 6:00 AM.',
                'severity' => 'info',
                'is_published' => true,
                'expires_at' => now()->addDays(14),
            ]
        );
    }
}
