<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('access_role', 24)->default('driver')->after('is_admin')->index();
            $table->foreignId('approved_by_user_id')->nullable()->after('access_role')->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable()->after('approved_by_user_id');
        });

        Schema::create('game_modules', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 24)->unique();
            $table->unsignedSmallInteger('order_index')->default(1)->index();
            $table->string('name', 120);
            $table->string('short_name', 50);
            $table->string('discipline_focus', 180);
            $table->text('description')->nullable();
            $table->string('emoji', 16)->default('🚚');
            $table->string('scenery_type', 32)->default('rain_highway');
            $table->string('bg_top_hex', 7)->default('#E0F2FE');
            $table->string('bg_bottom_hex', 7)->default('#BBF7D0');
            $table->string('road_hex', 7)->default('#1E293B');
            $table->string('accent_hex', 7)->default('#F40009');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('challenges', function (Blueprint $table): void {
            $table->foreignId('game_module_id')->nullable()->after('safety_track_id')->constrained('game_modules')->nullOnDelete();
            $table->string('discipline_label', 90)->nullable()->after('stage_order');
            $table->index(['game_module_id', 'stage_number']);
        });

        // Recreate user_stage_progress with game_module_id scoped uniqueness so drivers progress through all 10+ modules cleanly
        Schema::dropIfExists('user_stage_progress');
        Schema::create('user_stage_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('game_module_id')->nullable()->constrained('game_modules')->cascadeOnDelete();
            $table->unsignedSmallInteger('stage_number');
            $table->unsignedTinyInteger('stars')->default(0);
            $table->decimal('best_score_percent', 5, 2)->default(0);
            $table->unsignedSmallInteger('attempts_count')->default(0);
            $table->boolean('is_passed')->default(false);
            $table->timestamp('passed_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'game_module_id', 'stage_number'], 'usp_user_mod_stage_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_stage_progress');

        Schema::table('challenges', function (Blueprint $table): void {
            $table->dropIndex(['game_module_id', 'stage_number']);
            $table->dropConstrainedForeignId('game_module_id');
            $table->dropColumn('discipline_label');
        });

        Schema::dropIfExists('game_modules');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['access_role']);
            $table->dropConstrainedForeignId('approved_by_user_id');
            $table->dropColumn(['access_role', 'approved_at']);
        });
    }
};
