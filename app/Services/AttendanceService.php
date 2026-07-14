<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateAttendanceData;
use App\DTOs\UpdateAttendanceData;
use App\Models\Attendance;
use App\Models\Lesson;

class AttendanceService
{
    public function create(CreateAttendanceData $data): Attendance
    {
        return Attendance::create($data->toArray());
    }

    public function update(Attendance $attendance, UpdateAttendanceData $data): Attendance
    {
        $attendance->update($data->toArray());

        return $attendance->fresh();
    }

    public function delete(Attendance $attendance): void
    {
        $attendance->delete();
    }

    public function markAllPresent(Lesson $lesson, string $status = 'present'): void
    {
        $lesson->loadMissing('group.students');

        $existingStudentIds = $lesson->attendance()
            ->pluck('student_profile_id')
            ->toArray();

        $students = $lesson->group->students()
            ->wherePivot('status', 'active')
            ->whereNotIn('student_profiles.id', $existingStudentIds)
            ->get();

        foreach ($students as $student) {
            Attendance::create([
                'lesson_id' => $lesson->id,
                'student_profile_id' => $student->id,
                'status' => $status,
            ]);
        }
    }
}