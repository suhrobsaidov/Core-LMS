<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use App\Models\QuestionCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuestionFactory extends Factory
{
    protected $model = \App\Models\Question::class;

    public function definition(): array
    {
        return [
            'category_id' => QuestionCategory::factory(),
            'title' => fake()->sentence(),
            'passage' => fake()->optional()->paragraph(),
            'audio_path' => fake()->optional()->url(),
            'question_type' => QuestionType::MultipleChoice,
            'difficulty' => QuestionDifficulty::Easy,
            'points' => fake()->numberBetween(1, 10),
            'explanation' => fake()->optional()->sentence(),
            'status' => 'active',
        ];
    }
}