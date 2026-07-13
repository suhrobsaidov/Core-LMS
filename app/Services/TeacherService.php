<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateTeacherData;
use App\DTOs\UpdateTeacherData;
use App\Enums\UserStatus;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;

class TeacherService
{
    public function create(CreateTeacherData $data): TeacherProfile
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data->name,
                'email' => $data->email,
                'phone' => $data->phone,
                'password' => bcrypt('password'),
                'avatar' => null,
                'is_active' => $data->status === UserStatus::Active->value,
            ]);
            
            $user->assignRole('teacher');

            return $user->teacherProfile()->create([
                'education' => $data->education,
                'specialization' => $data->specialization,
                'experience_years' => $data->experienceYears,
                'hire_date' => $data->hireDate,
                'salary' => $data->salary,
                'address' => $data->address,
                'notes' => $data->notes,
                'status' => $data->status,
            ]);
        });
    }

    public function update(TeacherProfile $profile, UpdateTeacherData $data): TeacherProfile
    {
        $profile->update($data->toArray());

        if ($data->name || $data->email || $data->phone) {
            $profile->user->update(array_filter($data->toArray()));
        }

        return $profile->fresh();
    }

    public function delete(TeacherProfile $profile): void
    {
        $profile->delete();
    }
}