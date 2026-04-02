<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivityStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Draft'],
            ['name' => 'Scheduled'],
            ['name' => 'Ongoing'],
            ['name' => 'Completed'],
            ['name' => 'Cancelled'],
        ];

        foreach ($rows as $row) {
            DB::table('activity_statuses')->updateOrInsert(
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
