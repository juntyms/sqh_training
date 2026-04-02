<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Rating'],
            ['name' => 'Text'],
            ['name' => 'Yes/No'],
            ['name' => 'Multiple Choice'],
        ];

        foreach ($rows as $row) {
            DB::table('question_types')->updateOrInsert(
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
