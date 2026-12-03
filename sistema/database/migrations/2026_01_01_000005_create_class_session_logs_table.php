<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_session_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_group_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('sequence_number');
            $table->date('session_date');
            $table->string('planned_title')->nullable();
            $table->text('taught_content');
            $table->text('homework_notes')->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->unique(['class_group_id', 'sequence_number']);
            $table->index(['class_group_id', 'session_date']);
        });

        Schema::table('student_lessons', function (Blueprint $table) {
            $table->text('taught_content')->nullable()->after('teacher_notes');
        });
    }

    public function down(): void
    {
        Schema::table('student_lessons', function (Blueprint $table) {
            $table->dropColumn('taught_content');
        });

        Schema::dropIfExists('class_session_logs');
    }
};
