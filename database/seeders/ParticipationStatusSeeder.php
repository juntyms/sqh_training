<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParticipationStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Registered'],
            ['name' => 'Attended'],
            ['name' => 'Absent'],
            ['name' => 'Cancelled'],
            ['name' => 'Completed'],
        ];

        foreach ($rows as $row) {
            DB::table('participation_statuses')->updateOrInsert(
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
