<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;

class CreateQuestionData
{
    public function __construct(
        public readonly string $categoryId,
        public readonly string $title,
        public readonly string|null $passage,
        public readonly string|null $audioPath,
        public readonly QuestionType $questionType,
        public readonly QuestionDifficulty $difficulty,
        public readonly int $points,
        public readonly string|null $explanation,
        public readonly string $status = 'active',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: (string) ($data['category_id'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            passage: (string) ($data['passage'] ?? ''),
            audioPath: isset($data['audio_path']) ? (string) $data['audio_path'] : null,
            questionType: isset($data['question_type']) ? QuestionType::from($data['question_type']) : QuestionType::MultipleChoice,
            difficulty: isset($data['difficulty']) ? QuestionDifficulty::from($data['difficulty']) : QuestionDifficulty::Easy,
            points: (int) ($data['points'] ?? 1),
            explanation: isset($data['explanation']) ? (string) $data['explanation'] : null,
            status: (string) ($data['status'] ?? 'active'),
        );
    }

    public function toArray(): array
    {
        return [
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'passage' => $this->passage ?: null,
            'audio_path' => $this->audioPath,
            'question_type' => $this->questionType->value,
            'difficulty' => $this->difficulty->value,
            'points' => $this->points,
            'explanation' => $this->explanation,
            'status' => $this->status,
        ];
    }
}