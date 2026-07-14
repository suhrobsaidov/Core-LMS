<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('group_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('teacher_profile_id')->constrained('teacher_profiles')->cascadeOnDelete();
            $table->unsignedInteger('lesson_number');
            $table->date('lesson_date');
            $table->string('topic', 255);
            $table->text('objectives')->nullable();
            $table->text('homework_summary')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 50)->default('planned');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['group_id', 'teacher_profile_id']);
            $table->index('lesson_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};