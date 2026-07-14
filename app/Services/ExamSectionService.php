<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateExamSectionData;
use App\DTOs\UpdateExamSectionData;
use App\Models\ExamSection;
use App\Models\Question;

class ExamSectionService
{
    public function create(CreateExamSectionData $data): ExamSection
    {
        return ExamSection::create($data->toArray());
    }

    public function update(ExamSection $section, UpdateExamSectionData $data): ExamSection
    {
        $section->update($data->toArray());

        return $section->fresh();
    }

    public function delete(ExamSection $section): void
    {
        $section->delete();
    }

    public function attachQuestion(ExamSection $section, Question $question, int $sortOrder = 0, int $points = 1): void
    {
        $section->questions()->attach($question, [
            'sort_order' => $sortOrder,
            'points' => $points,
        ]);
    }

    public function detachQuestion(ExamSection $section, Question $question): void
    {
        $section->questions()->detach($question);
    }

    public function updateQuestionPivot(ExamSection $section, Question $question, array $data): void
    {
        $section->questions()->updateExistingPivot($question, $data);
    }
}