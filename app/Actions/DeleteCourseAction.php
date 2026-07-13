<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Course;
use App\Services\CourseService;

class DeleteCourseAction
{
    public function __construct(private CourseService $service) {}

    public function execute(Course $course): mixed
    {
        $this->service->delete($course);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($course)
            ->log('Course deleted');

        return ActionResponse::deleted('Course deleted successfully');
    }
}