<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateQuestionOptionData;
use App\Models\QuestionOption;
use App\Services\QuestionOptionService;

class UpdateQuestionOptionAction
{
    public function execute(QuestionOption $option, UpdateQuestionOptionData $data): mixed
    {
        $option = app(QuestionOptionService::class)->update($option, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($option)
            ->log('Question option updated');

        return ActionResponse::success('Question option updated successfully');
    }
}