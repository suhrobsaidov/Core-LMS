<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\Lesson;
use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory(),
            'student_profile_id' => StudentProfile::factory(),
            'status' => fake()->randomElement(AttendanceStatus::class),
            'arrival_time' => fake()->optional()->time(),
            'comment' => fake()->optional()->sentence(),
        ];
    }

    public function absent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceStatus::Absent,
        ]);
    }
}