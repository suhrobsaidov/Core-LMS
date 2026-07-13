<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\Group;
use App\Models\Level;
use App\Models\TeacherProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Group>
 */
class GroupFactory extends Factory
{
    protected $model = Group::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'level_id' => Level::factory(),
            'teacher_profile_id' => TeacherProfile::factory(),
            'code' => fake()->unique()->regexify('[A-Z]{3}[0-9]{2}'),
            'name' => fake()->words(3, true),
            'start_date' => fake()->optional()->date(),
            'end_date' => fake()->optional()->date(),
            'capacity' => fake()->numberBetween(10, 30),
            'price' => fake()->numberBetween(100, 2000),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function forCourse(Course $course): static
    {
        return $this->state(fn (array $attributes) => [
            'course_id' => $course->id,
        ]);
    }

    public function forLevel(Level $level): static
    {
        return $this->state(fn (array $attributes) => [
            'level_id' => $level->id,
        ]);
    }

    public function forTeacher(TeacherProfile $teacher): static
    {
        return $this->state(fn (array $attributes) => [
            'teacher_profile_id' => $teacher->id,
        ]);
    }

    public function withStudents(int $count = 5): static
    {
        return $this->afterCreating(function (Group $group) use ($count) {
            $group->students()->attach(
                \App\Models\StudentProfile::factory()->count($count)->create()->pluck('id')->toArray(),
                ['joined_at' => now(), 'status' => 'active']
            );
        });
    }
}