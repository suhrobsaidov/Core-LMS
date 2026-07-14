<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Group;
use App\Models\Lesson;
use App\Models\StudentProfile;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    public function run(): void
    {
        $groups = Group::with('teacherProfile')->get();

        foreach ($groups->take(5) as $group) {
            $teacher = $group->teacherProfile;

            $lesson = Lesson::create([
                'group_id' => $group->id,
                'teacher_profile_id' => $teacher->id,
                'lesson_number' => 1,
                'lesson_date' => now()->toDateString(),
                'topic' => 'Introduction and overview',
                'objectives' => 'Understand course goals',
                'homework_summary' => 'Read chapter 1',
                'notes' => 'First lesson',
                'status' => 'planned',
            ]);

            $students = StudentProfile::limit(5)->get();

            foreach ($students as $student) {
                Attendance::create([
                    'lesson_id' => $lesson->id,
                    'student_profile_id' => $student->id,
                    'status' => 'present',
                ]);
            }
        }
    }
}