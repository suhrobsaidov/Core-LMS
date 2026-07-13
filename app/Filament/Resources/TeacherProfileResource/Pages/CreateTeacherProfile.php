<?php

declare(strict_types=1);

namespace App\Filament\Resources\TeacherProfileResource\Pages;

use App\Filament\Resources\TeacherProfileResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateTeacherProfile extends CreateRecord
{
    protected static string $resource = TeacherProfileResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'avatar' => $data['avatar'] ?? null,
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $user->assignRole('teacher');

        return $user->teacherProfile()->create([
            'education' => $data['education'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'experience_years' => $data['experience_years'] ?? null,
            'hire_date' => $data['hire_date'] ?? null,
            'salary' => $data['salary'] ?? 0,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}