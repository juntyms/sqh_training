<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'manage_users', 'guard_name' => 'web'],
            ['name' => 'manage_roles', 'guard_name' => 'web'],
            ['name' => 'create_activity', 'guard_name' => 'web'],
            ['name' => 'edit_activity', 'guard_name' => 'web'],
            ['name' => 'delete_activity', 'guard_name' => 'web'],
            ['name' => 'manage_participants', 'guard_name' => 'web'],
            ['name' => 'manage_expenses', 'guard_name' => 'web'],
            ['name' => 'manage_payments', 'guard_name' => 'web'],
            ['name' => 'manage_evaluations', 'guard_name' => 'web'],
            ['name' => 'issue_certificates', 'guard_name' => 'web'],
            ['name' => 'view_reports', 'guard_name' => 'web'],
            ['name' => 'generate_reports', 'guard_name' => 'web'],
        ];

        foreach ($rows as $row) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $row['name']],
                array_merge($row, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
