<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateLevelData;
use App\DTOs\UpdateLevelData;
use App\Models\Level;
use App\Models\Course;

class LevelService
{
    public function create(CreateLevelData $data): Level
    {
        $course = Course::where('id', $data->courseId)
            ->where('status', '!=', 'deleted')
            ->firstOrFail();

        return $course->levels()->create($data->toArray());
    }

    public function update(Level $level, UpdateLevelData $data): Level
    {
        $level->update($data->toArray());

        return $level->fresh();
    }

    public function delete(Level $level): void
    {
        $level->delete();
    }
}