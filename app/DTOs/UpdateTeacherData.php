<?php

declare(strict_types=1);

namespace App\DTOs;

class UpdateTeacherData
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly ?string $education,
        public readonly ?string $specialization,
        public readonly ?int $experienceYears,
        public readonly ?string $hireDate,
        public readonly ?float $salary,
        public readonly ?string $address,
        public readonly ?string $notes,
        public readonly ?string $status,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'] ?? null,
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $data['education'] ?? null,
            $data['specialization'] ?? null,
            $data['experience_years'] ?? null,
            $data['hire_date'] ?? null,
            $data['salary'] ?? null,
            $data['address'] ?? null,
            $data['notes'] ?? null,
            $data['status'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'education' => $this->education,
            'specialization' => $this->specialization,
            'experience_years' => $this->experienceYears,
            'hire_date' => $this->hireDate,
            'salary' => $this->salary,
            'address' => $this->address,
            'notes' => $this->notes,
            'status' => $this->status,
        ], fn($value) => $value !== null);
    }
}