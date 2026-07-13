<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->regexify('[A-Z]{2}'),
            'name' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'duration_weeks' => fake()->numberBetween(4, 52),
            'price' => fake()->numberBetween(100, 2000),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}