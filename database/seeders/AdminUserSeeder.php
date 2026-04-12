<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use App\Models\User;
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

        $user = User::where('email', 'admin@example.com')->first();


        $user->assignRole('Admin');
        $user->assignRole('General Manager');


        // $user = User::where('email', 'admin@example.com')->first();


        // $role = Role::create(['name' => 'Super-Admin']);

        //$user->assignRole('Admin');

        // if ($user && $role) {
        //     DB::table('user_roles')->updateOrInsert(
        //         [
        //             'user_id' => $user->id,
        //             'role_id' => $role->id,
        //         ],
        //         [
        //             'updated_at' => now(),
        //             'created_at' => now(),
        //         ]
        //     );
        // }
    }
}
