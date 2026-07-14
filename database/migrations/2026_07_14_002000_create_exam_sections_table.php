<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_sections', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('exam_id');
            $table->string('type', 20);
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('exams')->cascadeOnDelete();
            $table->index('exam_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_sections');
    }
};