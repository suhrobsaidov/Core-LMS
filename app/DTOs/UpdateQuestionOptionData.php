<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateQuestionOptionData
{
    public function __construct(
        public readonly string|null $questionId,
        public readonly string|null $optionText,
        public readonly bool|null $isCorrect,
        public readonly int|null $sortOrder,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            questionId: isset($data['question_id']) ? (string) $data['question_id'] : null,
            optionText: isset($data['option_text']) ? (string) $data['option_text'] : null,
            isCorrect: isset($data['is_correct']) ? (bool) $data['is_correct'] : null,
            sortOrder: array_key_exists('sort_order', $data) ? (int) $data['sort_order'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'question_id' => $this->questionId,
            'option_text' => $this->optionText,
            'is_correct' => $this->isCorrect,
            'sort_order' => $this->sortOrder,
        ], fn ($value) => $value !== null);
    }
}