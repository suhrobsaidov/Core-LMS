<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentProfile>
 */
class StudentProfileFactory extends Factory
{
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'phone' => fake()->phoneNumber(),
                'is_active' => true,
            ])->afterCreating(function (User $user) {
                $user->assignRole('student');
            }),
            'birthday' => fake()->date(max: '-6 years'),
            'gender' => fake()->randomElement(['male', 'female']),
            'parent_name' => fake()->name('male'),
            'parent_phone' => fake()->phoneNumber(),
            'parent_email' => fake()->safeEmail(),
            'school' => fake()->company() . ' School',
            'grade' => (string) fake()->numberBetween(1, 11),
            'language' => fake()->randomElement(['en', 'ru', 'uz']),
            'discount' => fake()->randomFloat(2, 0, 50),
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

    public function graduated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'graduated',
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'suspended',
        ]);
    }
}