<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('groups', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('course_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('level_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('teacher_profile_id')->constrained('teacher_profiles')->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name', 255);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->text('description')->nullable();
            $table->string('status', 50)->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['course_id', 'level_id', 'teacher_profile_id']);
            $table->index('status');
        });

        Schema::create('group_student', function (Blueprint $table): void {
            $table->ulid('group_id');
            $table->ulid('student_profile_id');
            $table->date('joined_at')->nullable();
            $table->string('status', 50)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->primary(['group_id', 'student_profile_id']);

            $table->foreign('group_id')->references('id')->on('groups')->cascadeOnDelete();
            $table->foreign('student_profile_id')->references('id')->on('student_profiles')->cascadeOnDelete();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_student');
        Schema::dropIfExists('groups');
    }
};