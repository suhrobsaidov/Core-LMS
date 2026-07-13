<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\UserStatus;

class CreateLevelData
{
    public function __construct(
        public readonly string $courseId,
        public readonly string $code,
        public readonly string $name,
        public readonly int $order,
        public readonly string|null $description,
        public readonly string $status = UserStatus::Active->value,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            courseId: $data['course_id'],
            code: $data['code'],
            name: $data['name'],
            order: $data['order'] ?? 0,
            description: $data['description'] ?? null,
            status: $data['status'] ?? UserStatus::Active->value,
        );
    }

    public function toArray(): array
    {
        return [
            'course_id' => $this->courseId,
            'code' => $this->code,
            'name' => $this->name,
            'order' => $this->order,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }
}