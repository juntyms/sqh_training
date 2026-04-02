<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Admin', 'description' => 'Full system administrator'],
            ['name' => 'HR Staff', 'description' => 'Handles training operations and users'],
            ['name' => 'HR Head', 'description' => 'Approves and supervises HR activities'],
            ['name' => 'General Manager', 'description' => 'Executive-level access'],
            ['name' => 'Accounting Staff', 'description' => 'Handles expenses and payment records'],
        ];

        foreach ($rows as $row) {
            DB::table('roles')->updateOrInsert(
                ['name' => $row['name']],
                array_merge($row, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
