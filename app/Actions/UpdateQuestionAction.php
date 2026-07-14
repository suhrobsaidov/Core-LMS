<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateQuestionData;
use App\Models\Question;
use App\Services\QuestionService;

class UpdateQuestionAction
{
    public function execute(Question $question, UpdateQuestionData $data): mixed
    {
        $question = app(QuestionService::class)->update($question, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($question)
            ->log('Question updated');

        return ActionResponse::success('Question updated successfully');
    }
}