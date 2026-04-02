<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@example.com'],
            [
                'firstname' => 'System',
                'middlename' => null,
                'lastname' => 'Administrator',
                'mobile_no' => null,
                'password' => Hash::make('password123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'last_login_at' => null,
                'remember_token' => null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $user = DB::table('users')->where('email', 'admin@example.com')->first();
        $role = DB::table('roles')->where('name', 'Admin')->first();

        if ($user && $role) {
            DB::table('user_roles')->updateOrInsert(
                [
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ],
                [
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
