<?php

declare(strict_types=1);

namespace App\DTOs;

class CreateLessonData
{
    public function __construct(
        public readonly string $groupId,
        public readonly string $teacherProfileId,
        public readonly int $lessonNumber,
        public readonly string $lessonDate,
        public readonly string $topic,
        public readonly string|null $objectives,
        public readonly string|null $homeworkSummary,
        public readonly string|null $notes,
        public readonly string $status = 'planned',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            groupId: (string) ($data['group_id'] ?? ''),
            teacherProfileId: (string) ($data['teacher_profile_id'] ?? ''),
            lessonNumber: (int) ($data['lesson_number'] ?? 0),
            lessonDate: (string) ($data['lesson_date'] ?? ''),
            topic: (string) ($data['topic'] ?? ''),
            objectives: isset($data['objectives']) ? (string) $data['objectives'] : null,
            homeworkSummary: isset($data['homework_summary']) ? (string) $data['homework_summary'] : null,
            notes: isset($data['notes']) ? (string) $data['notes'] : null,
            status: (string) ($data['status'] ?? 'planned'),
        );
    }

    public function toArray(): array
    {
        return [
            'group_id' => $this->groupId,
            'teacher_profile_id' => $this->teacherProfileId,
            'lesson_number' => $this->lessonNumber,
            'lesson_date' => $this->lessonDate,
            'topic' => $this->topic,
            'objectives' => $this->objectives ?: null,
            'homework_summary' => $this->homeworkSummary ?: null,
            'notes' => $this->notes ?: null,
            'status' => $this->status,
        ];
    }
}