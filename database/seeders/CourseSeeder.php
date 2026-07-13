<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'code' => 'GE',
                'name' => 'General English',
                'description' => 'Comprehensive English language course covering all skill areas',
                'duration_weeks' => 24,
                'price' => 500,
                'status' => 'active',
            ],
            [
                'code' => 'IELTS',
                'name' => 'IELTS Preparation',
                'description' => 'Focused preparation for IELTS Academic and General Training exams',
                'duration_weeks' => 12,
                'price' => 800,
                'status' => 'active',
            ],
            [
                'code' => 'KIDS',
                'name' => 'Kids English',
                'description' => 'Fun and interactive English course for children',
                'duration_weeks' => 16,
                'price' => 400,
                'status' => 'active',
            ],
            [
                'code' => 'TOEFL',
                'name' => 'TOEFL Preparation',
                'description' => 'Intensive TOEFL iBT preparation course',
                'duration_weeks' => 10,
                'price' => 850,
                'status' => 'active',
            ],
            [
                'code' => 'SAT',
                'name' => 'SAT Preparation',
                'description' => 'Complete SAT exam preparation including Math and Evidence-Based Reading and Writing',
                'duration_weeks' => 16,
                'price' => 900,
                'status' => 'active',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}