<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description', 280)->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duration_months')->default(12);
            $table->string('duration_label', 80)->default('1 ano');
            $table->unsignedSmallInteger('lesson_duration_minutes')->default(90);
            $table->unsignedTinyInteger('lessons_per_week')->default(1);
            $table->foreignId('curriculum_template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('accent_color', 25)->default('amber'); // amber, coral, teal, navy
            $table->boolean('featured_on_home')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();
        });

        Schema::create('handouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_module_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->string('external_url')->nullable();
            $table->unsignedSmallInteger('order_index')->default(1);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['course_id', 'order_index']);
        });

        Schema::create('class_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('day_of_week')->default(1); // 0=Dom, 1=Seg, 2=Ter, 3=Qua, 4=Qui, 5=Sex, 6=Sáb
            $table->string('start_time', 10)->default('14:00');
            $table->unsignedSmallInteger('duration_minutes')->default(90);
            $table->string('room', 60)->nullable();
            $table->unsignedSmallInteger('max_students')->default(18);
            $table->unsignedSmallInteger('current_sequence_number')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_groups');
        Schema::dropIfExists('handouts');
        Schema::dropIfExists('courses');
    }
};
