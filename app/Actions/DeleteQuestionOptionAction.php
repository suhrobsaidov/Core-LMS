<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\QuestionOption;
use App\Services\QuestionOptionService;

class DeleteQuestionOptionAction
{
    public function __construct(private QuestionOptionService $service) {}

    public function execute(QuestionOption $option): mixed
    {
        $this->service->delete($option);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($option)
            ->log('Question option deleted');

        return ActionResponse::deleted('Question option deleted successfully');
    }
}