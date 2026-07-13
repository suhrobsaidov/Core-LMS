<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateLevelData
{
    public function __construct(
        public readonly string|null $courseId,
        public readonly string|null $code,
        public readonly string|null $name,
        public readonly int|null $order,
        public readonly string|null $description,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            courseId: $data['course_id'] ?? null,
            code: $data['code'] ?? null,
            name: $data['name'] ?? null,
            order: $data['order'] ?? null,
            description: $data['description'] ?? null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'course_id' => $this->courseId,
            'code' => $this->code,
            'name' => $this->name,
            'order' => $this->order,
            'description' => $this->description,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}