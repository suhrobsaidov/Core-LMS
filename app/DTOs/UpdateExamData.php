<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ExamStatus;

class UpdateExamData
{
    public function __construct(
        public readonly string|null $title,
        public readonly string|null $description,
        public readonly string|null $courseId,
        public readonly string|null $levelId,
        public readonly int|null $durationMinutes,
        public readonly int|null $passingScore,
        public readonly int|null $totalPoints,
        public readonly bool|null $randomizeQuestions,
        public readonly bool|null $randomizeOptions,
        public readonly string|null $availableFrom,
        public readonly string|null $availableUntil,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: isset($data['title']) ? (string) $data['title'] : null,
            description: array_key_exists('description', $data) ? (string) $data['description'] : null,
            courseId: isset($data['course_id']) ? (string) $data['course_id'] : null,
            levelId: isset($data['level_id']) ? (string) $data['level_id'] : null,
            durationMinutes: array_key_exists('duration_minutes', $data) ? (int) $data['duration_minutes'] : null,
            passingScore: array_key_exists('passing_score', $data) ? (int) $data['passing_score'] : null,
            totalPoints: array_key_exists('total_points', $data) ? (int) $data['total_points'] : null,
            randomizeQuestions: array_key_exists('randomize_questions', $data) ? (bool) $data['randomize_questions'] : null,
            randomizeOptions: array_key_exists('randomize_options', $data) ? (bool) $data['randomize_options'] : null,
            availableFrom: array_key_exists('available_from', $data) ? (string) $data['available_from'] : null,
            availableUntil: array_key_exists('available_until', $data) ? (string) $data['available_until'] : null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'title' => $this->title,
            'description' => $this->description,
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
        ], fn ($value) => $value !== null);
    }
}