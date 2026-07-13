<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\UserStatus;

class CreateTeacherData
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly string|null $phone,
        public readonly string|null $education,
        public readonly string|null $specialization,
        public readonly int|null $experienceYears,
        public readonly string|null $hireDate,
        public readonly float $salary,
        public readonly string|null $address,
        public readonly string|null $notes,
        public readonly string $status = UserStatus::Active->value,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            email: $data['email'],
            phone: $data['phone'] ?? null,
            education: $data['education'] ?? null,
            specialization: $data['specialization'] ?? null,
            experienceYears: $data['experience_years'] ?? null,
            hireDate: $data['hire_date'] ?? null,
            salary: $data['salary'] ?? 0.0,
            address: $data['address'] ?? null,
            notes: $data['notes'] ?? null,
            status: $data['status'] ?? UserStatus::Active->value,
        );
    }

    public function toArray(): array
    {
        return [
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
        ];
    }
}