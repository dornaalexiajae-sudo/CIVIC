<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TechnicianSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Report::UNITS as $unit) {
            User::updateOrCreate(
                ['email' => Str::slug($unit, '.') . '@panabocity.gov.ph'],
                [
                    'name'      => $unit,
                    'password'  => Hash::make('Tech@12345'),
                    'role'      => 'technician',
                    'unit'      => $unit,
                    'is_active' => true,
                ]
            );
        }
    }
}