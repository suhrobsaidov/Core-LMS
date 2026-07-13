<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateCourseData;
use App\DTOs\UpdateCourseData;
use App\Enums\UserStatus;
use App\Models\Course;

class CourseService
{
    public function create(CreateCourseData $data): Course
    {
        return Course::create($data->toArray());
    }

    public function update(Course $course, UpdateCourseData $data): Course
    {
        $course->update($data->toArray());

        return $course->fresh();
    }

    public function delete(Course $course): void
    {
        $course->delete();
    }
}