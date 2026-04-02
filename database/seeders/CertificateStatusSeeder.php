<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificateStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Pending'],
            ['name' => 'Generated'],
            ['name' => 'Sent'],
            ['name' => 'Failed'],
        ];

        foreach ($rows as $row) {
            DB::table('certificate_statuses')->updateOrInsert(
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
