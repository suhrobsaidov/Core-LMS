<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateCourseData
{
    public function __construct(
        public readonly string|null $code,
        public readonly string|null $name,
        public readonly string|null $description,
        public readonly int|null $durationWeeks,
        public readonly int|null $price,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'] ?? null,
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            durationWeeks: $data['duration_weeks'] ?? null,
            price: $data['price'] ?? null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'duration_weeks' => $this->durationWeeks,
            'price' => $this->price,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}