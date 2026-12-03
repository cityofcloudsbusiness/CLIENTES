<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('student')->after('email')->index();
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('cpf', 20)->nullable()->after('phone');
            $table->date('birth_date')->nullable()->after('cpf');
            $table->text('notes')->nullable()->after('birth_date');
            $table->boolean('is_active')->default(true)->after('notes');
        });

        Schema::create('guardian_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->string('relationship', 50)->default('Responsável');
            $table->timestamps();

            $table->unique(['guardian_id', 'student_id']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('guardian_student');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'cpf', 'birth_date', 'notes', 'is_active']);
        });
    }
};
