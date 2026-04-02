<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Venue'],
            ['name' => 'Meals'],
            ['name' => 'Transport'],
            ['name' => 'Materials'],
            ['name' => 'Honorarium'],
            ['name' => 'Accommodation'],
            ['name' => 'Printing'],
            ['name' => 'Supplies'],
            ['name' => 'Others'],
        ];

        foreach ($rows as $row) {
            DB::table('expense_categories')->updateOrInsert(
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
