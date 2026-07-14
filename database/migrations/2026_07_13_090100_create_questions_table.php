<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('category_id');
            $table->string('title');
            $table->text('passage')->nullable();
            $table->string('audio_path')->nullable();
            $table->string('question_type', 50);
            $table->string('difficulty', 20);
            $table->unsignedInteger('points')->default(1);
            $table->text('explanation')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('category_id')->references('id')->on('question_categories')->cascadeOnDelete();
            $table->index('category_id');
            $table->index('question_type');
            $table->index('difficulty');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};