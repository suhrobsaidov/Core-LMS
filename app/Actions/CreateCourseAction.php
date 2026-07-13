<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateCourseData;
use App\Services\CourseService;

class CreateCourseAction
{
    public function __construct(private CourseService $service) {}

    public function execute(CreateCourseData $data): mixed
    {
        $course = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($course)
            ->log('Course created');

        return ActionResponse::created('Course created successfully');
    }
}