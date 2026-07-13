<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Level>
 */
class LevelFactory extends Factory
{
    protected $model = Level::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'code' => fake()->unique()->regexify('[A-Z]{2,3}'),
            'name' => fake()->word(),
            'order' => fake()->numberBetween(0, 10),
            'description' => fake()->sentence(),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}