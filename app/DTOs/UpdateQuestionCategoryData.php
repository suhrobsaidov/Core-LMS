<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateQuestionCategoryData
{
    public function __construct(
        public readonly string|null $name,
        public readonly string|null $code,
        public readonly string|null $description,
        public readonly string|null $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            code: $data['code'] ?? null,
            description: $data['description'] ?? null,
            status: $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}