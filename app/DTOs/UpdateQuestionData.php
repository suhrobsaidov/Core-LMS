<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;

class UpdateQuestionData
{
    public function __construct(
        public readonly string|null $categoryId,
        public readonly string|null $title,
        public readonly string|null $passage,
        public readonly string|null $audioPath,
        public readonly QuestionType|null $questionType,
        public readonly QuestionDifficulty|null $difficulty,
        public readonly int|null $points,
        public readonly string|null $explanation,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            categoryId: isset($data['category_id']) ? (string) $data['category_id'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            passage: array_key_exists('passage', $data) ? (string) $data['passage'] : null,
            audioPath: array_key_exists('audio_path', $data) ? (string) $data['audio_path'] : null,
            questionType: isset($data['question_type']) ? QuestionType::from($data['question_type']) : null,
            difficulty: isset($data['difficulty']) ? QuestionDifficulty::from($data['difficulty']) : null,
            points: array_key_exists('points', $data) ? (int) $data['points'] : null,
            explanation: array_key_exists('explanation', $data) ? (string) $data['explanation'] : null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'passage' => $this->passage,
            'audio_path' => $this->audioPath,
            'question_type' => $this->questionType?->value,
            'difficulty' => $this->difficulty?->value,
            'points' => $this->points,
            'explanation' => $this->explanation,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}