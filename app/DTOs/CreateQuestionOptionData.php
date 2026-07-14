<?php

declare(strict_types=1);

namespace App\DTOs;

class CreateQuestionOptionData
{
    public function __construct(
        public readonly string $questionId,
        public readonly string $optionText,
        public readonly bool $isCorrect,
        public readonly int $sortOrder,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            questionId: (string) ($data['question_id'] ?? ''),
            optionText: (string) ($data['option_text'] ?? ''),
            isCorrect: (bool) ($data['is_correct'] ?? false),
            sortOrder: (int) ($data['sort_order'] ?? 0),
        );
    }

    public function toArray(): array
    {
        return [
            'question_id' => $this->questionId,
            'option_text' => $this->optionText,
            'is_correct' => $this->isCorrect,
            'sort_order' => $this->sortOrder,
        ];
    }
}