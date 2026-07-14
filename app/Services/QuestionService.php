<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateQuestionData;
use App\DTOs\UpdateQuestionData;
use App\Models\Question;

class QuestionService
{
    public function create(CreateQuestionData $data): Question
    {
        return Question::create($data->toArray());
    }

    public function update(Question $question, UpdateQuestionData $data): Question
    {
        $question->update($data->toArray());

        return $question->fresh();
    }

    public function delete(Question $question): void
    {
        $question->delete();
    }
}