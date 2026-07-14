<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateLessonData;
use App\Services\LessonService;

class CreateLessonAction
{
    public function __construct(private LessonService $service) {}

    public function execute(CreateLessonData $data): mixed
    {
        $lesson = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($lesson)
            ->log('Lesson created');

        return ActionResponse::created('Lesson created successfully');
    }
}