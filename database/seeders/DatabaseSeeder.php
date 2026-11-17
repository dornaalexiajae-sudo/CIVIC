<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database. Model events stay ON so reports get their
     * CP- reference code and "Report received" timeline entry.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            TechnicianSeeder::class,
            BarangaySeeder::class,
            DemoSeeder::class,
        ]);
    }
}
