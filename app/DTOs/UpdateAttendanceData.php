<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateAttendanceData
{
    public function __construct(
        public readonly string|null $status,
        public readonly string|null $arrivalTime,
        public readonly string|null $comment,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            status: $data['status'] ?? null,
            arrivalTime: array_key_exists('arrival_time', $data) ? (string) $data['arrival_time'] : null,
            comment: array_key_exists('comment', $data) ? (string) $data['comment'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'status' => $this->status,
            'arrival_time' => $this->arrivalTime,
            'comment' => $this->comment,
        ], fn ($value) => $value !== null);
    }
}