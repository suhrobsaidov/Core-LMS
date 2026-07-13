<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateCourseData;
use App\Models\Course;
use App\Services\CourseService;

class UpdateCourseAction
{
    public function execute(Course $course, UpdateCourseData $data): mixed
    {
        $course = app(CourseService::class)->update($course, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($course)
            ->log('Course updated');

        return ActionResponse::success('Course updated successfully');
    }
}
