<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $rolePermissions = [
            'Admin' => [
                'manage_users',
                'manage_roles',
                'create_activity',
                'edit_activity',
                'delete_activity',
                'manage_participants',
                'manage_expenses',
                'manage_payments',
                'manage_evaluations',
                'issue_certificates',
                'view_reports',
                'generate_reports',
            ],
            'HR Staff' => [
                'create_activity',
                'edit_activity',
                'manage_users',
                'manage_participants',
                'manage_expenses',
                'manage_evaluations',
                'issue_certificates',
                'view_reports',
                'generate_reports',
            ],
            'HR Head' => [
                'create_activity',
                'edit_activity',
                'manage_participants',
                'manage_expenses',
                'manage_evaluations',
                'issue_certificates',
                'view_reports',
                'generate_reports',
            ],
            'General Manager' => [
                'view_reports',
                'generate_reports',
            ],
            'Accounting Staff' => [
                'manage_expenses',
                'manage_payments',
                'view_reports',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = DB::table('roles')->where('name', $roleName)->first();

            if (! $role) {
                continue;
            }

            foreach ($permissionNames as $permissionName) {
                $permission = DB::table('permissions')->where('name', $permissionName)->first();

                if (! $permission) {
                    continue;
                }

                DB::table('role_has_permissions')->updateOrInsert(
                    [
                        'role_id' => $role->id,
                        'permission_id' => $permission->id,
                    ],
                    [
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
