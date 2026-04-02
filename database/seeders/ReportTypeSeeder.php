<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Participant Statistics'],
            ['name' => 'Expense Summary'],
            ['name' => 'Evaluation Report'],
            ['name' => 'Staff Training History'],
            ['name' => 'Attendance Summary'],
            ['name' => 'Financial Report'],
            ['name' => 'Certificate Report'],
            ['name' => 'Custom Report'],
        ];

        foreach ($rows as $row) {
            DB::table('report_types')->updateOrInsert(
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
