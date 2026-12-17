<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('safety_tracks', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('slug', 60)->unique();
            $table->string('name', 120);
            $table->string('framework_reference', 80);
            $table->text('description')->nullable();
            $table->string('color_hex', 7)->default('#F40009');
            $table->string('icon', 40)->default('shield');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('challenges', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('safety_track_id')->constrained('safety_tracks')->cascadeOnDelete();
            $table->string('code', 40)->unique();
            $table->unsignedSmallInteger('version')->default(1);
            $table->string('modality', 32)->index();
            $table->string('title', 160);
            $table->text('scenario_context');
            $table->text('question_prompt');
            $table->string('media_type', 24)->default('svg_scene');
            $table->string('media_url', 255)->nullable();
            $table->string('difficulty', 20)->default('intermediario');
            $table->unsignedSmallInteger('xp_reward')->default(50);
            $table->unsignedSmallInteger('estimated_seconds')->default(60);
            $table->string('rtm_hop_reference', 180);
            $table->text('technical_explanation');
            $table->text('hop_learning_note')->nullable();
            $table->json('target_role_ids')->nullable();
            $table->json('target_unit_ids')->nullable();
            $table->boolean('is_daily_featured')->default(false);
            $table->date('featured_date')->nullable();
            $table->string('status', 20)->default('validated')->index();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['modality', 'status', 'is_daily_featured']);
        });

        Schema::create('challenge_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->string('option_key', 4);
            $table->text('label');
            $table->boolean('is_correct')->default(false);
            $table->string('risk_level', 20)->default('caution');
            $table->string('consequence_title', 160);
            $table->text('consequence_narrative');
            $table->string('consequence_animation', 60)->default('safe_action');
            $table->foreignId('next_challenge_id')->nullable()->constrained('challenges')->nullOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['challenge_id', 'option_key']);
        });

        Schema::create('risk_hotspots', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('challenge_id')->constrained('challenges')->cascadeOnDelete();
            $table->string('label', 120);
            $table->string('risk_category', 40);
            $table->string('severity', 20)->default('alta');
            $table->decimal('x_percent', 5, 2);
            $table->decimal('y_percent', 5, 2);
            $table->decimal('radius_percent', 5, 2)->default(8.50);
            $table->text('feedback_message');
            $table->string('rtm_hop_rule', 160);
            $table->unsignedSmallInteger('xp_bonus')->default(20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_hotspots');
        Schema::dropIfExists('challenge_options');
        Schema::dropIfExists('challenges');
        Schema::dropIfExists('safety_tracks');
    }
};
