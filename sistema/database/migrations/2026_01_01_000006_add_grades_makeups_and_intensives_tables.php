<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('grade_type', 25)->default('module')->index(); // module, participation, project, exam
            $table->string('module_title')->nullable();
            $table->string('title');
            $table->decimal('score', 5, 2);
            $table->decimal('max_score', 5, 2)->default(10.00);
            $table->date('evaluated_date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['enrollment_id', 'grade_type']);
        });

        Schema::create('makeup_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_lesson_id')->nullable()->constrained()->nullOnDelete();
            $table->string('lesson_summary')->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('requested_by_role', 20)->default('teacher'); // teacher, admin
            $table->foreignId('assigned_teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('scheduled_date')->index();
            $table->string('scheduled_time', 10);
            $table->unsignedSmallInteger('duration_minutes')->default(90);
            $table->string('room', 60)->nullable();
            $table->string('status', 25)->default('pending_approval')->index();
            // pending_approval, confirmed, completed, rejected, cancelled
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('teacher_acknowledged_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('request_notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->text('completion_notes')->nullable();
            $table->timestamps();

            $table->index(['assigned_teacher_id', 'status']);
        });

        Schema::create('intensive_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->decimal('planned_hours', 6, 2)->default(12.00);
            $table->date('start_date');
            $table->date('expected_end_date')->nullable();
            $table->string('status', 25)->default('active')->index(); // active, completed, paused, cancelled
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->text('syllabus_notes')->nullable();
            $table->text('conclusion_notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('intensive_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('intensive_enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('session_date')->index();
            $table->string('start_time', 10)->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(90);
            $table->text('content_taught');
            $table->string('attendance_status', 30)->default('present'); // present, absent, makeup_scheduled, makeup_completed
            $table->date('makeup_date')->nullable();
            $table->string('makeup_time', 10)->nullable();
            $table->text('makeup_notes')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intensive_sessions');
        Schema::dropIfExists('intensive_enrollments');
        Schema::dropIfExists('makeup_requests');
        Schema::dropIfExists('student_grades');
    }
};
