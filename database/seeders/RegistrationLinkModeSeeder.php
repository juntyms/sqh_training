<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegistrationLinkModeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'System Generated'],
            ['name' => 'Custom Provider Link'],
            ['name' => 'Disabled'],
        ];

        foreach ($rows as $row) {
            DB::table('registration_link_modes')->updateOrInsert(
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
