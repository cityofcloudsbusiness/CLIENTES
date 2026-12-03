<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_group_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('curriculum_template_id')->nullable()->constrained()->nullOnDelete();
            $table->date('start_date');
            $table->date('expected_end_date')->nullable();
            $table->unsignedTinyInteger('day_of_week')->default(1); // 0..6
            $table->string('start_time', 10)->default('14:00');
            $table->unsignedTinyInteger('lessons_per_week')->default(1);
            $table->unsignedSmallInteger('current_sequence_offset')->default(1);
            $table->string('status', 25)->default('active')->index(); // active, completed, paused, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('student_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('sequence_number');
            $table->string('module_title');
            $table->string('lesson_title');
            $table->text('lesson_content')->nullable();
            $table->string('external_resource_url')->nullable();
            $table->date('scheduled_date')->index();
            $table->string('scheduled_time', 10)->nullable();
            $table->string('attendance_status', 30)->default('scheduled')->index();
            // scheduled, present, absent, makeup_scheduled, makeup_completed, excused
            $table->timestamp('attendance_marked_at')->nullable();
            $table->foreignId('attendance_marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('makeup_date')->nullable();
            $table->string('makeup_time', 10)->nullable();
            $table->text('makeup_notes')->nullable();
            $table->text('teacher_notes')->nullable();
            $table->boolean('student_need_flag')->default(false);
            $table->string('student_need_level', 20)->nullable(); // low, medium, high
            $table->text('student_need_details')->nullable();
            $table->boolean('is_locked_history')->default(false);
            $table->timestamps();

            $table->index(['enrollment_id', 'scheduled_date']);
            $table->index(['enrollment_id', 'sequence_number']);
        });

        Schema::create('student_needs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->string('topic');
            $table->string('severity', 20)->default('attention'); // info, attention, urgent
            $table->text('description');
            $table->text('recommendation')->nullable();
            $table->string('status', 20)->default('open'); // open, in_progress, resolved
            $table->boolean('visible_to_guardian')->default(true);
            $table->timestamps();

            $table->index(['student_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_needs');
        Schema::dropIfExists('student_lessons');
        Schema::dropIfExists('enrollments');
    }
};
