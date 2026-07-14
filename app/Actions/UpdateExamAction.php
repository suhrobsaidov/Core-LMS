<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateExamData;
use App\Models\Exam;
use App\Services\ExamService;

class UpdateExamAction
{
    public function execute(Exam $exam, UpdateExamData $data): mixed
    {
        $exam = app(ExamService::class)->update($exam, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($exam)
            ->log('Exam updated');

        return ActionResponse::success('Exam updated successfully');
    }
}