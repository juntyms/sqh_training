<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Role::create(['name' => 'Admin']);
        Role::create(['name' => 'HR Staff']);
        Role::create(['name' => 'HR Head']);
        Role::create(['name' => 'General Manager']);
        Role::create(['name' => 'Accounting Staff']);
        Role::create(['name' => 'Participant']);
    }
}

/*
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
        */
