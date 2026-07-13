<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\UserStatus;

class CreateCourseData
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly string|null $description,
        public readonly int|null $durationWeeks,
        public readonly int $price,
        public readonly string $status = UserStatus::Active->value,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'],
            name: $data['name'],
            description: $data['description'] ?? null,
            durationWeeks: $data['duration_weeks'] ?? null,
            price: $data['price'] ?? 0,
            status: $data['status'] ?? UserStatus::Active->value,
        );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'duration_weeks' => $this->durationWeeks,
            'price' => $this->price,
            'status' => $this->status,
        ];
    }
}