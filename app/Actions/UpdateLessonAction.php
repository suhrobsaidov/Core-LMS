<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateLessonData;
use App\Models\Lesson;
use App\Services\LessonService;

class UpdateLessonAction
{
    public function execute(Lesson $lesson, UpdateLessonData $data): mixed
    {
        $lesson = app(LessonService::class)->update($lesson, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($lesson)
            ->log('Lesson updated');

        return ActionResponse::success('Lesson updated successfully');
    }
}