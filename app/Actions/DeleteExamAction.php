<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Exam;
use App\Services\ExamService;

class DeleteExamAction
{
    public function __construct(private ExamService $service) {}

    public function execute(Exam $exam): mixed
    {
        $this->service->delete($exam);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($exam)
            ->log('Exam deleted');

        return ActionResponse::deleted('Exam deleted successfully');
    }
}