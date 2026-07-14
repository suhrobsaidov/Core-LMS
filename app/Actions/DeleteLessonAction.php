<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Lesson;
use App\Services\LessonService;

class DeleteLessonAction
{
    public function __construct(private LessonService $service) {}

    public function execute(Lesson $lesson): mixed
    {
        $this->service->delete($lesson);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($lesson)
            ->log('Lesson deleted');

        return ActionResponse::deleted('Lesson deleted successfully');
    }
}