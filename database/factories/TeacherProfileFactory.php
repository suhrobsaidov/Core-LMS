<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TeacherProfile>
 */
class TeacherProfileFactory extends Factory
{
    protected $model = TeacherProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'phone' => fake()->phoneNumber(),
                'is_active' => true,
            ])->afterCreating(function (User $user) {
                $user->assignRole('teacher');
            }),
            'education' => fake()->randomElement(['bachelor', 'master', 'phd', 'other']),
            'specialization' => fake()->randomElement([
                'Mathematics',
                'Physics',
                'Chemistry',
                'Biology',
                'English',
                'History',
                'Computer Science',
                'Art',
                'Music',
                'Physical Education',
            ]),
            'experience_years' => fake()->numberBetween(1, 40),
            'hire_date' => fake()->date(max: '-1 year'),
            'salary' => fake()->randomFloat(2, 500, 5000),
            'address' => fake()->address(),
            'notes' => fake()->sentence(),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function onLeave(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'on_leave',
        ]);
    }

    public function resigned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'resigned',
        ]);
    }
}