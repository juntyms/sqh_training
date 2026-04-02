<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('registration_link_modes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_type_id')->constrained('activity_types')->restrictOnDelete();
            $table->foreignId('activity_status_id')->nullable()->constrained('activity_statuses')->nullOnDelete();
            $table->foreignId('registration_link_mode_id')->nullable()->constrained('registration_link_modes')->nullOnDelete();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime')->nullable();
            $table->string('venue')->nullable();
            $table->string('training_provider')->nullable();
            $table->foreignId('organizer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('registration_fee', 12, 2)->default(0);
            $table->decimal('budget_amount', 12, 2)->default(0);
            $table->unsignedInteger('max_participants')->nullable();
            $table->boolean('requires_evaluation')->default(true);
            $table->boolean('certificate_enabled')->default(true);
            $table->longText('notes')->nullable();
            $table->timestamps();

            $table->index(['start_datetime', 'end_datetime']);
        });

        Schema::create('activity_registration_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('access_token')->nullable();
            $table->boolean('is_active')->default(true);
            $table->dateTime('opens_at')->nullable();
            $table->dateTime('closes_at')->nullable();
            $table->unsignedInteger('max_registrations')->nullable();
            $table->boolean('allow_public_registration')->default(true);
            $table->timestamps();
        });

        Schema::create('link_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('link_type_id')->constrained('link_types')->restrictOnDelete();
            $table->string('title')->nullable();
            $table->text('url');
            $table->boolean('is_system_generated')->default(false);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('speakers', function (Blueprint $table) {
            $table->id();
            $table->string('fullname');
            $table->string('email')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('organization')->nullable();
            $table->string('designation')->nullable();
            $table->longText('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_speakers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('speaker_id')->constrained('speakers')->cascadeOnDelete();
            $table->string('topic')->nullable();
            $table->unsignedInteger('speaking_order')->nullable();
            $table->timestamps();

            $table->unique(['activity_id', 'speaker_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_speakers');
        Schema::dropIfExists('speakers');
        Schema::dropIfExists('activity_links');
        Schema::dropIfExists('link_types');
        Schema::dropIfExists('activity_registration_pages');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('registration_link_modes');
        Schema::dropIfExists('activity_statuses');
        Schema::dropIfExists('activity_types');
    }
};
