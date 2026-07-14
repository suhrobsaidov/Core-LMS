<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Question;
use App\Services\QuestionService;

class DeleteQuestionAction
{
    public function __construct(private QuestionService $service) {}

    public function execute(Question $question): mixed
    {
        $this->service->delete($question);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($question)
            ->log('Question deleted');

        return ActionResponse::deleted('Question deleted successfully');
    }
}