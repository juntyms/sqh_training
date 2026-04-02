<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Cash'],
            ['name' => 'Credit Card'],
            ['name' => 'Voucher'],
            ['name' => 'Bank Transfer'],
            ['name' => 'Cheque'],
        ];

        foreach ($rows as $row) {
            DB::table('payment_methods')->updateOrInsert(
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
