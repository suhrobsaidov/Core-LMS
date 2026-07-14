<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ExamSectionType;

class CreateExamSectionData
{
    public function __construct(
        public readonly string $examId,
        public readonly string $type,
        public readonly string $title,
        public readonly int $sortOrder,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            examId: (string) ($data['exam_id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            title: (string) ($data['title'] ?? ''),
            sortOrder: (int) ($data['sort_order'] ?? 0),
        );
    }

    public function toArray(): array
    {
        return [
            'exam_id' => $this->examId,
            'type' => $this->type,
            'title' => $this->title,
            'sort_order' => $this->sortOrder,
        ];
    }
}