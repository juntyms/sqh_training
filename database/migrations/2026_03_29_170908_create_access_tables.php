<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Schema::create('roles', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name')->unique();
        //     $table->text('description')->nullable();
        //     $table->timestamps();
        // });

        // Schema::create('permissions', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('name')->unique();
        //     $table->text('description')->nullable();
        //     $table->timestamps();
        // });

        // Schema::create('role_permissions', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
        //     $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
        //     $table->timestamps();

        //     $table->unique(['role_id', 'permission_id']);
        // });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firstname');
            $table->string('middlename')->nullable();
            $table->string('lastname');
            $table->string('email')->unique();
            $table->string('mobile_no')->nullable();
            $table->string('password');
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Schema::create('user_roles', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        //     $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
        //     $table->timestamps();

        //     $table->unique(['user_id', 'role_id']);
        // });
    }

    public function down(): void
    {
        // Schema::dropIfExists('user_roles');
        Schema::dropIfExists('users');
        // Schema::dropIfExists('role_permissions');
        // Schema::dropIfExists('permissions');
        // Schema::dropIfExists('roles');
    }
};
