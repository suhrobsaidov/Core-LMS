<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\QuestionCategory;
use App\Services\QuestionCategoryService;

class DeleteQuestionCategoryAction
{
    public function __construct(private QuestionCategoryService $service) {}

    public function execute(QuestionCategory $category): mixed
    {
        $this->service->delete($category);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($category)
            ->log('Question category deleted');

        return ActionResponse::deleted('Question category deleted successfully');
    }
}