<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateQuestionOptionData;
use App\Services\QuestionOptionService;

class CreateQuestionOptionAction
{
    public function __construct(private QuestionOptionService $service) {}

    public function execute(CreateQuestionOptionData $data): mixed
    {
        $option = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($option)
            ->log('Question option created');

        return ActionResponse::created('Question option created successfully');
    }
}