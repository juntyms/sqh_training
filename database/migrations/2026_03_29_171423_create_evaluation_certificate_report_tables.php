<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('question_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('evaluation_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_form_id')->constrained('evaluation_forms')->cascadeOnDelete();
            $table->foreignId('question_type_id')->constrained('question_types')->restrictOnDelete();
            $table->text('question_text');
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('evaluation_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_question_id')->constrained('evaluation_questions')->cascadeOnDelete();
            $table->string('option_text');
            $table->string('option_value')->nullable();
            $table->unsignedInteger('sort_order')->default(1);
            $table->timestamps();
        });

        Schema::create('evaluation_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_form_id')->constrained('evaluation_forms')->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('activity_staff_id')->nullable()->constrained('activity_staff')->nullOnDelete();
            $table->dateTime('submitted_at')->nullable();
            $table->decimal('overall_rating', 5, 2)->nullable();
            $table->longText('general_comments')->nullable();
            $table->timestamps();

            $table->unique(['evaluation_form_id', 'staff_id']);
        });

        Schema::create('evaluation_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_submission_id')->constrained('evaluation_submissions')->cascadeOnDelete();
            $table->foreignId('evaluation_question_id')->constrained('evaluation_questions')->cascadeOnDelete();
            $table->longText('answer_text')->nullable();
            $table->decimal('answer_number', 10, 2)->nullable();
            $table->boolean('answer_boolean')->nullable();
            $table->foreignId('selected_option_id')->nullable()->constrained('evaluation_question_options')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('certificate_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('certificate_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('staff')->cascadeOnDelete();
            $table->foreignId('activity_staff_id')->nullable()->constrained('activity_staff')->nullOnDelete();
            $table->foreignId('certificate_template_id')->nullable()->constrained('certificate_templates')->nullOnDelete();
            $table->foreignId('certificate_status_id')->nullable()->constrained('certificate_statuses')->nullOnDelete();
            $table->string('certificate_no')->unique();
            $table->string('pdf_path')->nullable();
            $table->dateTime('issued_at')->nullable();
            $table->dateTime('emailed_at')->nullable();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['activity_id', 'staff_id']);
        });

        Schema::create('email_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('activity_id')->nullable()->constrained('activities')->nullOnDelete();
            $table->foreignId('certificate_id')->nullable()->constrained('certificates')->nullOnDelete();
            $table->foreignId('email_status_id')->nullable()->constrained('email_statuses')->nullOnDelete();
            $table->string('to_email');
            $table->string('subject');
            $table->longText('body')->nullable();
            $table->dateTime('sent_at')->nullable();
            $table->longText('error_message')->nullable();
            $table->timestamps();
        });

        Schema::create('report_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_type_id')->constrained('report_types')->restrictOnDelete();
            $table->string('title');
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('filters_json')->nullable();
            $table->string('file_path')->nullable();
            $table->dateTime('generated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('module');
            $table->string('action');
            $table->string('record_type')->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->longText('description')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['record_type', 'record_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('report_types');
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('email_statuses');
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('certificate_statuses');
        Schema::dropIfExists('certificate_templates');
        Schema::dropIfExists('evaluation_answers');
        Schema::dropIfExists('evaluation_submissions');
        Schema::dropIfExists('evaluation_question_options');
        Schema::dropIfExists('evaluation_questions');
        Schema::dropIfExists('question_types');
        Schema::dropIfExists('evaluation_forms');
    }
};
