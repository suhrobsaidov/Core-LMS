<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateQuestionOptionData;
use App\DTOs\UpdateQuestionOptionData;
use App\Models\QuestionOption;

class QuestionOptionService
{
    public function create(CreateQuestionOptionData $data): QuestionOption
    {
        return QuestionOption::create($data->toArray());
    }

    public function update(QuestionOption $option, UpdateQuestionOptionData $data): QuestionOption
    {
        $option->update($data->toArray());

        return $option->fresh();
    }

    public function delete(QuestionOption $option): void
    {
        $option->delete();
    }
}