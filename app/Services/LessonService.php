<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateLessonData;
use App\DTOs\UpdateLessonData;
use App\Models\Lesson;

class LessonService
{
    public function create(CreateLessonData $data): Lesson
    {
        return Lesson::create($data->toArray());
    }

    public function update(Lesson $lesson, UpdateLessonData $data): Lesson
    {
        $lesson->update($data->toArray());

        return $lesson->fresh();
    }

    public function delete(Lesson $lesson): void
    {
        $lesson->delete();
    }
}