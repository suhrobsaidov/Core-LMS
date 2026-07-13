<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateGroupData
{
    public function __construct(
        public readonly string|null $courseId,
        public readonly string|null $levelId,
        public readonly string|null $teacherProfileId,
        public readonly string|null $code,
        public readonly string|null $name,
        public readonly string|null $startDate,
        public readonly string|null $endDate,
        public readonly int|null $capacity,
        public readonly int|null $price,
        public readonly string|null $description,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            courseId: $data['course_id'] ?? null,
            levelId: $data['level_id'] ?? null,
            teacherProfileId: $data['teacher_profile_id'] ?? null,
            code: $data['code'] ?? null,
            name: $data['name'] ?? null,
            startDate: $data['start_date'] ?? null,
            endDate: $data['end_date'] ?? null,
            capacity: $data['capacity'] ?? null,
            price: $data['price'] ?? null,
            description: $data['description'] ?? null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'course_id' => $this->courseId,
            'level_id' => $this->levelId,
            'teacher_profile_id' => $this->teacherProfileId,
            'code' => $this->code,
            'name' => $this->name,
            'start_date' => $this->startDate ?: null,
            'end_date' => $this->endDate ?: null,
            'capacity' => $this->capacity,
            'price' => $this->price,
            'description' => $this->description ?: null,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}