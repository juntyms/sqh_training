<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'manage_users', 'description' => 'Create, update, and deactivate users'],
            ['name' => 'manage_roles', 'description' => 'Manage roles and permissions'],
            ['name' => 'create_activity', 'description' => 'Create activities'],
            ['name' => 'edit_activity', 'description' => 'Edit activities'],
            ['name' => 'delete_activity', 'description' => 'Delete activities'],
            ['name' => 'manage_participants', 'description' => 'Manage staff participation'],
            ['name' => 'manage_expenses', 'description' => 'Manage training expenses'],
            ['name' => 'manage_payments', 'description' => 'Manage registration fee payments'],
            ['name' => 'manage_evaluations', 'description' => 'Create and manage evaluation forms'],
            ['name' => 'issue_certificates', 'description' => 'Generate and send certificates'],
            ['name' => 'view_reports', 'description' => 'View generated reports'],
            ['name' => 'generate_reports', 'description' => 'Generate reports'],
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
