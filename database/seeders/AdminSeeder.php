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
            ['email' => config('app.admin_email')],
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin123'), // defense demo password: change before any public deployment
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
