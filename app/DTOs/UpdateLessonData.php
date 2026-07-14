<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateLessonData
{
    public function __construct(
        public readonly string|null $groupId,
        public readonly string|null $teacherProfileId,
        public readonly int|null $lessonNumber,
        public readonly string|null $lessonDate,
        public readonly string|null $topic,
        public readonly string|null $objectives,
        public readonly string|null $homeworkSummary,
        public readonly string|null $notes,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            groupId: isset($data['group_id']) ? (string) $data['group_id'] : null,
            teacherProfileId: isset($data['teacher_profile_id']) ? (string) $data['teacher_profile_id'] : null,
            lessonNumber: array_key_exists('lesson_number', $data) ? (int) $data['lesson_number'] : null,
            lessonDate: isset($data['lesson_date']) ? (string) $data['lesson_date'] : null,
            topic: isset($data['topic']) ? (string) $data['topic'] : null,
            objectives: array_key_exists('objectives', $data) ? (string) $data['objectives'] : null,
            homeworkSummary: array_key_exists('homework_summary', $data) ? (string) $data['homework_summary'] : null,
            notes: array_key_exists('notes', $data) ? (string) $data['notes'] : null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'group_id' => $this->groupId,
            'teacher_profile_id' => $this->teacherProfileId,
            'lesson_number' => $this->lessonNumber,
            'lesson_date' => $this->lessonDate,
            'topic' => $this->topic,
            'objectives' => $this->objectives,
            'homework_summary' => $this->homeworkSummary,
            'notes' => $this->notes,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}