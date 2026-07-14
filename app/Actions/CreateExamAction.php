<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateExamData;
use App\Services\ExamService;

class CreateExamAction
{
    public function __construct(private ExamService $service) {}

    public function execute(CreateExamData $data): mixed
    {
        $exam = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($exam)
            ->log('Exam created');

        return ActionResponse::created('Exam created successfully');
    }
}