<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

require_once __DIR__ . '/LessonSeeder.php';

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            StudentProfileSeeder::class,
            TeacherProfileSeeder::class,
            CourseSeeder::class,
            LevelSeeder::class,
            GroupSeeder::class,
            QuestionCategorySeeder::class,
            QuestionSeeder::class,
            ExamSeeder::class,
            LessonSeeder::class,
        ]);
    }
}
