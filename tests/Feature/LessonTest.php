<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Enums\LessonStatus;
use App\Models\Attendance;
use App\Models\Group;
use App\Models\Lesson;
use App\Models\StudentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LessonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    private function adminUser(): User
    {
        /** @var User $user */
        $user = User::factory()->createOne();
        $user->assignRole('admin');

        return $user->fresh();
    }

    public function test_admin_can_create_lesson(): void
    {
        $this->actingAs($this->adminUser());

        $group = Group::factory()->createOne();
        $teacher = TeacherProfile::factory()->createOne();

        $lesson = app(\App\Services\LessonService::class)->create(
            \App\DTOs\CreateLessonData::fromArray([
                'group_id' => $group->id,
                'teacher_profile_id' => $teacher->id,
                'lesson_number' => 1,
                'lesson_date' => now()->toDateString(),
                'topic' => 'Introduction',
                'objectives' => 'Understand basics',
                'homework_summary' => 'Read chapter 1',
                'notes' => 'First lesson',
                'status' => 'planned',
            ])
        );

        $this->assertDatabaseHas('lessons', [
            'id' => $lesson->id,
            'topic' => 'Introduction',
            'status' => 'planned',
        ]);
    }

    public function test_lesson_has_attendance(): void
    {
        $lesson = Lesson::factory()
            ->has(Attendance::factory()->count(3), 'attendance')
            ->createOne();

        $this->assertCount(3, $lesson->attendance);
    }

    public function test_attendance_one_per_student_per_lesson(): void
    {
        $lesson = Lesson::factory()->createOne();
        $student = StudentProfile::factory()->createOne();

        Attendance::create([
            'lesson_id' => $lesson->id,
            'student_profile_id' => $student->id,
            'status' => AttendanceStatus::Present,
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        Attendance::create([
            'lesson_id' => $lesson->id,
            'student_profile_id' => $student->id,
            'status' => AttendanceStatus::Absent,
        ]);
    }

    public function test_guest_is_redirected_to_filament_login(): void
    {
        $response = $this->get(route('filament.admin.resources.lessons.index'));
        $response->assertRedirect(route('filament.admin.auth.login'));
    }
}