<?php

declare(strict_types=1);

namespace App\Actions;

use App\DTOs\CreateQuestionCategoryData;
use App\Services\QuestionCategoryService;

class CreateQuestionCategoryAction
{
    public function __construct(private QuestionCategoryService $service) {}

    public function execute(CreateQuestionCategoryData $data): mixed
    {
        $category = $this->service->create($data);

        activity()
            ->causedBy(auth()->id())
            ->performedOn($category)
            ->log('Question category created');

        return ActionResponse::created('Question category created successfully');
    }
}