<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmploymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Active'],
            ['name' => 'Inactive'],
            ['name' => 'Resigned'],
            ['name' => 'Retired'],
        ];

        foreach ($rows as $row) {
            DB::table('employment_statuses')->updateOrInsert(
                ['name' => $row['name']],
                [
                    'description' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
