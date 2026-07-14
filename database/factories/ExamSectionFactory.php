<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ExamSectionType;
use App\Models\Exam;
use App\Models\ExamSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ExamSection>
 */
class ExamSectionFactory extends Factory
{
    protected $model = ExamSection::class;

    public function definition(): array
    {
        return [
            'exam_id' => Exam::factory(),
            'type' => fake()->randomElement(ExamSectionType::class),
            'title' => fake()->words(3, true),
            'sort_order' => fake()->numberBetween(0, 10),
        ];
    }
}