<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseStatusSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Pending'],
            ['name' => 'Paid'],
            ['name' => 'Reimbursed'],
            ['name' => 'Cancelled'],
        ];

        foreach ($rows as $row) {
            DB::table('expense_statuses')->updateOrInsert(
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
