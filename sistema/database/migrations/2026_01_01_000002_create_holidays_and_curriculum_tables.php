<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->string('type', 30)->default('national'); // national, state, municipal, school_recess
            $table->boolean('is_recurring_annual')->default(false);
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('curriculum_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->nullable()->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('duration_months')->default(12); // 6, 12, 24, etc.
            $table->unsignedTinyInteger('lessons_per_week')->default(1);
            $table->unsignedSmallInteger('lesson_duration_minutes')->default(90); // 1h30 padrão
            $table->string('external_source_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('curriculum_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_template_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('order_index')->default(1);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('color', 20)->default('#0F2537');
            $table->timestamps();

            $table->index(['curriculum_template_id', 'order_index']);
        });

        Schema::create('curriculum_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_template_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_module_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sequence_number');
            $table->string('title');
            $table->text('content')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(90);
            $table->string('external_resource_url')->nullable();
            $table->timestamps();

            $table->index(['curriculum_template_id', 'sequence_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_lessons');
        Schema::dropIfExists('curriculum_modules');
        Schema::dropIfExists('curriculum_templates');
        Schema::dropIfExists('holidays');
    }
};
