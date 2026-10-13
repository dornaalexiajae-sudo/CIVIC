<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Pothole', 'high'],
            ['Flooding', 'high'],
            ['Streetlight', 'medium'],
            ['Sidewalk', 'low'],
            ['Drainage', 'medium'],
        ] as [$name, $priority]) {
            DB::table('categories')->updateOrInsert(
                ['name' => $name],
                ['default_priority' => $priority, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}