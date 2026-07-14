<?php

declare(strict_types=1);

namespace App\DTOs;

class CreateQuestionCategoryData
{
    public function __construct(
        public readonly string $name,
        public readonly string $code,
        public readonly string|null $description,
        public readonly string $status = 'active',
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            code: (string) ($data['code'] ?? ''),
            description: (string) ($data['description'] ?? ''),
            status: (string) ($data['status'] ?? 'active'),
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description ?: null,
            'status' => $this->status,
        ];
    }
}