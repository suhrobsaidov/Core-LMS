<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateQuestionData;
use App\Services\QuestionService;

class CreateQuestionAction
{
    public function __construct(private QuestionService $service) {}

    public function execute(CreateQuestionData $data): mixed
    {
        $question = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($question)
            ->log('Question created');

        return ActionResponse::created('Question created successfully');
    }
}