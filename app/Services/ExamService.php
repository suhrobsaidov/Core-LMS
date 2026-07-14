<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateExamData;
use App\DTOs\UpdateExamData;
use App\Models\Exam;

class ExamService
{
    public function create(CreateExamData $data): Exam
    {
        return Exam::create($data->toArray());
    }

    public function update(Exam $exam, UpdateExamData $data): Exam
    {
        $exam->update($data->toArray());

        return $exam->fresh();
    }

    public function delete(Exam $exam): void
    {
        $exam->delete();
    }
}