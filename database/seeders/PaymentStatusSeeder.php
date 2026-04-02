<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Unpaid'],
            ['name' => 'Partial'],
            ['name' => 'Paid'],
            ['name' => 'Waived'],
        ];

        foreach ($rows as $row) {
            DB::table('payment_statuses')->updateOrInsert(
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
