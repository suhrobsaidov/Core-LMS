<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Level;
use App\Models\Course;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            // General English levels
            'GE' => [
                ['code' => 'BE', 'name' => 'Beginner', 'order' => 1, 'description' => 'Beginner level for General English'],
                ['code' => 'EL', 'name' => 'Elementary', 'order' => 2, 'description' => 'Elementary level for General English'],
                ['code' => 'PI', 'name' => 'Pre-Intermediate', 'order' => 3, 'description' => 'Pre-Intermediate level for General English'],
                ['code' => 'IM', 'name' => 'Intermediate', 'order' => 4, 'description' => 'Intermediate level for General English'],
                ['code' => 'UI', 'name' => 'Upper-Intermediate', 'order' => 5, 'description' => 'Upper-Intermediate level for General English'],
                ['code' => 'AD', 'name' => 'Advanced', 'order' => 6, 'description' => 'Advanced level for General English'],
            ],
            // IELTS levels
            'IELTS' => [
                ['code' => 'FND', 'name' => 'Foundation', 'order' => 1, 'description' => 'Foundation level for IELTS'],
                ['code' => 'B5', 'name' => 'Band 5.0', 'order' => 2, 'description' => 'IELTS Band 5.0 level'],
                ['code' => 'B5.5', 'name' => 'Band 5.5', 'order' => 3, 'description' => 'IELTS Band 5.5 level'],
                ['code' => 'B6', 'name' => 'Band 6.0', 'order' => 4, 'description' => 'IELTS Band 6.0 level'],
                ['code' => 'B6.5', 'name' => 'Band 6.5', 'order' => 5, 'description' => 'IELTS Band 6.5 level'],
                ['code' => 'B7', 'name' => 'Band 7.0+', 'order' => 6, 'description' => 'IELTS Band 7.0+ level'],
                ['code' => 'B8', 'name' => 'Band 8.0+', 'order' => 7, 'description' => 'IELTS Band 8.0+ level'],
            ],
            // Kids English levels
            'KIDS' => [
                ['code' => 'ST', 'name' => 'Starter', 'order' => 1, 'description' => 'Starter level for Kids English'],
                ['code' => 'M1', 'name' => 'Movers', 'order' => 2, 'description' => 'Movers level for Kids English'],
                ['code' => 'FL', 'name' => 'Flyers', 'order' => 3, 'description' => 'Flyers level for Kids English'],
            ],
            // TOEFL levels
            'TOEFL' => [
                ['code' => 'BEG', 'name' => 'Beginner', 'order' => 1, 'description' => 'Beginner level for TOEFL'],
                ['code' => 'INT', 'name' => 'Intermediate', 'order' => 2, 'description' => 'Intermediate level for TOEFL'],
                ['code' => 'ADV', 'name' => 'Advanced', 'order' => 3, 'description' => 'Advanced level for TOEFL'],
            ],
            // SAT levels
            'SAT' => [
                ['code' => 'FND', 'name' => 'Foundation', 'order' => 1, 'description' => 'Foundation level for SAT'],
                ['code' => 'INT', 'name' => 'Intermediate', 'order' => 2, 'description' => 'Intermediate level for SAT'],
                ['code' => 'ADV', 'name' => 'Advanced', 'order' => 3, 'description' => 'Advanced level for SAT'],
            ],
        ];

        foreach ($levels as $courseCode => $levelList) {
            $course = Course::where('code', $courseCode)->first();

            if ($course) {
                foreach ($levelList as $levelData) {
                    Level::create([
                        'course_id' => $course->id,
                        'code' => $levelData['code'],
                        'name' => $levelData['name'],
                        'order' => $levelData['order'],
                        'description' => $levelData['description'],
                        'status' => 'active',
                    ]);
                }
            }
        }
    }
}