<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\UpdateQuestionCategoryData;
use App\Models\QuestionCategory;
use App\Services\QuestionCategoryService;

class UpdateQuestionCategoryAction
{
    public function execute(QuestionCategory $category, UpdateQuestionCategoryData $data): mixed
    {
        $category = app(QuestionCategoryService::class)->update($category, $data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($category)
            ->log('Question category updated');

        return ActionResponse::success('Question category updated successfully');
    }
}