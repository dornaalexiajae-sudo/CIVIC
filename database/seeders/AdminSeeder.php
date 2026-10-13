<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@panabocity.gov.ph'],
            [
                'name'      => 'System Admin',
                'password'  => Hash::make('change-me-now'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );
    }
}