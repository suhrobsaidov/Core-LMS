<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_section_question', function (Blueprint $table) {
            $table->foreignUlid('exam_section_id');
            $table->foreignUlid('question_id');
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('points')->default(1);
            $table->timestamps();

            $table->primary(['exam_section_id', 'question_id']);
            $table->foreign('exam_section_id')->references('id')->on('exam_sections')->cascadeOnDelete();
            $table->foreign('question_id')->references('id')->on('questions')->cascadeOnDelete();
            $table->index('exam_section_id');
            $table->index('question_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_section_question');
    }
};