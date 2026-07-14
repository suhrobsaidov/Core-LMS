<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateExamSectionData;
use App\Services\ExamSectionService;

class CreateExamSectionAction
{
    public function __construct(private ExamSectionService $service) {}

    public function execute(CreateExamSectionData $data): mixed
    {
        $section = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($section)
            ->log('Exam section created');

        return ActionResponse::created('Exam section created successfully');
    }
}