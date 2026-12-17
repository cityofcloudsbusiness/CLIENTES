<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenge_attempts', function (Blueprint $table): void {
            $table->id();
            $table->uuid('client_attempt_uuid')->nullable()->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->foreignId('selected_option_id')->nullable()->constrained('challenge_options')->nullOnDelete();
            $table->json('found_hotspot_ids')->nullable();
            $table->unsignedSmallInteger('attempt_number')->default(1);
            $table->boolean('is_correct')->default(false);
            $table->decimal('accuracy_score', 5, 2)->default(0);
            $table->unsignedInteger('hesitation_seconds')->default(0);
            $table->unsignedSmallInteger('xp_earned')->default(0);
            $table->boolean('is_spaced_review')->default(false);
            $table->string('review_stage', 20)->default('initial');
            $table->boolean('synced_from_offline')->default(false);
            $table->timestamp('completed_at');
            $table->timestamps();

            $table->index(['user_id', 'challenge_id'], 'ca_user_challenge_idx');
            $table->index(['user_id', 'completed_at'], 'ca_user_completed_idx');
            $table->index(['challenge_id', 'is_correct', 'completed_at'], 'ca_challenge_correct_completed_idx');
        });

        Schema::create('spaced_repetition_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->string('stage', 20)->default('day_1');
            $table->decimal('ease_factor', 4, 2)->default(2.50);
            $table->unsignedSmallInteger('consecutive_correct')->default(0);
            $table->unsignedSmallInteger('error_count')->default(0);
            $table->boolean('hesitation_flagged')->default(false);
            $table->timestamp('next_review_at');
            $table->timestamp('last_reviewed_at')->nullable();
            $table->boolean('retained_day_7')->nullable();
            $table->boolean('retained_day_30')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'challenge_id'], 'sri_user_challenge_unique');
            $table->index(['user_id', 'next_review_at'], 'sri_user_next_review_idx');
            $table->index(['stage', 'retained_day_7', 'retained_day_30'], 'sri_stage_retention_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spaced_repetition_items');
        Schema::dropIfExists('challenge_attempts');
    }
};
