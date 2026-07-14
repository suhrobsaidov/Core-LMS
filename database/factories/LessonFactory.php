<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\LessonStatus;
use App\Models\Group;
use App\Models\Lesson;
use App\Models\TeacherProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'group_id' => Group::factory(),
            'teacher_profile_id' => TeacherProfile::factory(),
            'lesson_number' => fake()->numberBetween(1, 50),
            'lesson_date' => fake()->date(),
            'topic' => fake()->sentence(5),
            'objectives' => fake()->optional()->paragraph(),
            'homework_summary' => fake()->optional()->paragraph(),
            'notes' => fake()->optional()->paragraph(),
            'status' => fake()->randomElement(LessonStatus::class),
        ];
    }

    public function conducted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LessonStatus::Conducted,
        ]);
    }
}