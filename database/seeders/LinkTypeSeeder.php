<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LinkTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Registration Link'],
            ['name' => 'Webinar Link'],
            ['name' => 'Event Website'],
            ['name' => 'Livestream'],
            ['name' => 'Materials Link'],
        ];

        foreach ($rows as $row) {
            DB::table('link_types')->updateOrInsert(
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
