<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateQuestionCategoryData;
use App\DTOs\UpdateQuestionCategoryData;
use App\Models\QuestionCategory;

class QuestionCategoryService
{
    public function create(CreateQuestionCategoryData $data): QuestionCategory
    {
        return QuestionCategory::create($data->toArray());
    }

    public function update(QuestionCategory $category, UpdateQuestionCategoryData $data): QuestionCategory
    {
        $category->update($data->toArray());

        return $category->fresh();
    }

    public function delete(QuestionCategory $category): void
    {
        $category->delete();
    }
}