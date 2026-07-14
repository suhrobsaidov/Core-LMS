<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ExamSectionType;

class UpdateExamSectionData
{
    public function __construct(
        public readonly string|null $examId,
        public readonly string|null $type,
        public readonly string|null $title,
        public readonly int|null $sortOrder,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            examId: isset($data['exam_id']) ? (string) $data['exam_id'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            title: isset($data['title']) ? (string) $data['title'] : null,
            sortOrder: array_key_exists('sort_order', $data) ? (int) $data['sort_order'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'exam_id' => $this->examId,
            'type' => $this->type,
            'title' => $this->title,
            'sort_order' => $this->sortOrder,
        ], fn ($value) => $value !== null);
    }
}