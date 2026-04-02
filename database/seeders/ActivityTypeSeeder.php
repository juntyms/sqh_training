<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivityTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Training'],
            ['name' => 'Workshop'],
            ['name' => 'Seminar'],
            ['name' => 'Webinar'],
            ['name' => 'Conference'],
            ['name' => 'Event'],
        ];

        foreach ($rows as $row) {
            DB::table('activity_types')->updateOrInsert(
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
