<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            RolePermissionSeeder::class,
            EmploymentStatusSeeder::class,
            ActivityTypeSeeder::class,
            ActivityStatusSeeder::class,
            RegistrationLinkModeSeeder::class,
            LinkTypeSeeder::class,
            ParticipationStatusSeeder::class,
            PaymentStatusSeeder::class,
            PaymentMethodSeeder::class,
            ExpenseCategorySeeder::class,
            ExpenseStatusSeeder::class,
            QuestionTypeSeeder::class,
            CertificateStatusSeeder::class,
            EmailStatusSeeder::class,
            ReportTypeSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
