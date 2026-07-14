<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ExamStatus;

class CreateExamData
{
    public function __construct(
        public readonly string $title,
        public readonly string|null $description,
        public readonly string $courseId,
        public readonly string $levelId,
        public readonly int $durationMinutes,
        public readonly int $passingScore,
        public readonly int $totalPoints,
        public readonly bool $randomizeQuestions,
        public readonly bool $randomizeOptions,
        public readonly string|null $availableFrom,
        public readonly string|null $availableUntil,
        public readonly string $status = 'draft',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: (string) ($data['title'] ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
            courseId: (string) ($data['course_id'] ?? ''),
            levelId: (string) ($data['level_id'] ?? ''),
            durationMinutes: (int) ($data['duration_minutes'] ?? 0),
            passingScore: (int) ($data['passing_score'] ?? 0),
            totalPoints: (int) ($data['total_points'] ?? 0),
            randomizeQuestions: (bool) ($data['randomize_questions'] ?? false),
            randomizeOptions: (bool) ($data['randomize_options'] ?? false),
            availableFrom: isset($data['available_from']) ? (string) $data['available_from'] : null,
            availableUntil: isset($data['available_until']) ? (string) $data['available_until'] : null,
            status: (string) ($data['status'] ?? 'draft'),
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description ?: null,
            'course_id' => $this->courseId,
            'level_id' => $this->levelId,
            'duration_minutes' => $this->durationMinutes,
            'passing_score' => $this->passingScore,
            'total_points' => $this->totalPoints,
            'randomize_questions' => $this->randomizeQuestions,
            'randomize_options' => $this->randomizeOptions,
            'available_from' => $this->availableFrom,
            'available_until' => $this->availableUntil,
            'status' => $this->status,
        ];
    }
}