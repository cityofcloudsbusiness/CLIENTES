<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('ctr_code', 30)->unique()->after('id');
            $table->string('cpf_last4', 4)->nullable()->after('email');
            $table->string('cpf_hash')->nullable()->after('cpf_last4');
            $table->string('pin_hash')->nullable()->after('password');
            $table->foreignId('unit_id')->nullable()->after('pin_hash')->constrained('units')->nullOnDelete();
            $table->foreignId('job_role_id')->nullable()->after('unit_id')->constrained('job_roles')->nullOnDelete();
            $table->string('shift', 24)->default('manha')->after('job_role_id');
            $table->unsignedInteger('xp_total')->default(0)->after('shift');
            $table->unsignedSmallInteger('level')->default(1)->after('xp_total');
            $table->string('rank_title', 80)->default('Iniciante em Segurança')->after('level');
            $table->unsignedSmallInteger('streak_days')->default(0)->after('rank_title');
            $table->unsignedSmallInteger('longest_streak')->default(0)->after('streak_days');
            $table->date('last_activity_date')->nullable()->after('longest_streak');
            $table->boolean('is_admin')->default(false)->after('last_activity_date');
            $table->boolean('is_active')->default(true)->after('is_admin');
            $table->string('avatar_initials', 4)->nullable()->after('is_active');

            $table->index(['unit_id', 'job_role_id']);
            $table->index(['xp_total', 'level']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['unit_id', 'job_role_id']);
            $table->dropIndex(['xp_total', 'level']);
            $table->dropConstrainedForeignId('unit_id');
            $table->dropConstrainedForeignId('job_role_id');
            $table->dropColumn([
                'ctr_code',
                'cpf_last4',
                'cpf_hash',
                'pin_hash',
                'shift',
                'xp_total',
                'level',
                'rank_title',
                'streak_days',
                'longest_streak',
                'last_activity_date',
                'is_admin',
                'is_active',
                'avatar_initials',
            ]);
        });
    }
};
