<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('student_profile_id')->constrained('student_profiles')->cascadeOnDelete();
            $table->string('status', 50)->default('present');
            $table->time('arrival_time')->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->unique(['lesson_id', 'student_profile_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};