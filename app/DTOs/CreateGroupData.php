<?php

declare(strict_types=1);

namespace App\DTOs;

class CreateGroupData
{
    public function __construct(
        public readonly string $courseId,
        public readonly string $levelId,
        public readonly string $teacherProfileId,
        public readonly string $code,
        public readonly string $name,
        public readonly string $startDate,
        public readonly string $endDate,
        public readonly int $capacity,
        public readonly int $price,
        public readonly string $description,
        public readonly string $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            courseId: (string) ($data['course_id'] ?? ''),
            levelId: (string) ($data['level_id'] ?? ''),
            teacherProfileId: (string) ($data['teacher_profile_id'] ?? ''),
            code: (string) ($data['code'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            startDate: (string) ($data['start_date'] ?? ''),
            endDate: (string) ($data['end_date'] ?? ''),
            capacity: (int) ($data['capacity'] ?? 0),
            price: (int) ($data['price'] ?? 0),
            description: (string) ($data['description'] ?? ''),
            status: (string) ($data['status'] ?? 'active'),
        );
    }

    public function toArray(): array
    {
        return [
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
        ];
    }
}