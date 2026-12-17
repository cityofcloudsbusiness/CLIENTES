<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedInteger('login_count')->default(0)->after('is_active');
            $table->boolean('has_completed_tutorial')->default(false)->after('login_count');
            $table->timestamp('tutorial_completed_at')->nullable()->after('has_completed_tutorial');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'login_count',
                'has_completed_tutorial',
                'tutorial_completed_at',
            ]);
        });
    }
};
