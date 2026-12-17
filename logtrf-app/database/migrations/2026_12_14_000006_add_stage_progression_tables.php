<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('challenges', function (Blueprint $table): void {
            $table->unsignedTinyInteger('stage_number')->nullable()->after('modality')->index();
            $table->unsignedTinyInteger('stage_order')->default(1)->after('stage_number');
        });

        Schema::create('user_stage_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('stage_number');
            $table->unsignedTinyInteger('stars')->default(0);
            $table->decimal('best_score_percent', 5, 2)->default(0);
            $table->unsignedSmallInteger('attempts_count')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->timestamp('passed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'stage_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_stage_progress');
        Schema::table('challenges', function (Blueprint $table): void {
            $table->dropIndex(['stage_number']);
            $table->dropColumn(['stage_number', 'stage_order']);
        });
    }
};
