<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ExamStatus;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Exam>
 */
class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->optional()->paragraph(),
            'course_id' => Course::factory(),
            'level_id' => Level::factory(),
            'duration_minutes' => fake()->numberBetween(30, 180),
            'passing_score' => fake()->numberBetween(50, 80),
            'total_points' => fake()->numberBetween(20, 100),
            'randomize_questions' => fake()->boolean(),
            'randomize_options' => fake()->boolean(),
            'available_from' => fake()->optional()->dateTimeBetween('-1 month', '+1 month'),
            'available_until' => fake()->optional()->dateTimeBetween('+1 month', '+3 months'),
            'status' => fake()->randomElement(ExamStatus::class),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ExamStatus::Published,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ExamStatus::Draft,
        ]);
    }
}