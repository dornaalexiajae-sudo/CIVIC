<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * One crew-lead account per unit in Report::UNITS. Emails and the password match the demo
 * technician list in routes/web.php ($demoTechs) so the same credentials keep working.
 */
class TechnicianSeeder extends Seeder
{
    /**
     * @var array<string, array{name: string, email: string}>
     */
    public const ACCOUNTS = [
        'Electrical Crew A' => ['name' => 'Crew A Lead', 'email' => 'electrical.a@panabocity.gov.ph'],
        'Electrical Crew B' => ['name' => 'Crew B Lead', 'email' => 'electrical.b@panabocity.gov.ph'],
        'Drainage & Flood Unit' => ['name' => 'Drainage Lead', 'email' => 'drainage@panabocity.gov.ph'],
        'Road Repair Team' => ['name' => 'Road Crew Lead', 'email' => 'road@panabocity.gov.ph'],
        'Forestry Response Unit' => ['name' => 'Forestry Lead', 'email' => 'forestry@panabocity.gov.ph'],
    ];

    public function run(): void
    {
        foreach (Report::UNITS as $unit) {
            $account = self::ACCOUNTS[$unit];

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('Patrol#Tech2026'),
                    'role' => 'technician',
                    'unit' => $unit,
                    'is_active' => true,
                ]
            );
        }
    }
}
