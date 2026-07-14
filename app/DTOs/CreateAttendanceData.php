<?php

declare(strict_types=1);

namespace App\DTOs;

class CreateAttendanceData
{
    public function __construct(
        public readonly string $lessonId,
        public readonly string $studentProfileId,
        public readonly string $status = 'present',
        public readonly string|null $arrivalTime = null,
        public readonly string|null $comment = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            lessonId: (string) ($data['lesson_id'] ?? ''),
            studentProfileId: (string) ($data['student_profile_id'] ?? ''),
            status: (string) ($data['status'] ?? 'present'),
            arrivalTime: isset($data['arrival_time']) ? (string) $data['arrival_time'] : null,
            comment: isset($data['comment']) ? (string) $data['comment'] : null,
        );
    }

    public function toArray(): array
    {
        return [
            'lesson_id' => $this->lessonId,
            'student_profile_id' => $this->studentProfileId,
            'status' => $this->status,
            'arrival_time' => $this->arrivalTime ?: null,
            'comment' => $this->comment ?: null,
        ];
    }
}