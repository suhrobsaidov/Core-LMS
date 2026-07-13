<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TeacherProfile;
use App\Models\User;

class TeacherProfilePolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole('teacher') || $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function view(User $user, TeacherProfile $teacherProfile): bool
    {
        return $user->id === $teacherProfile->user_id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, TeacherProfile $teacherProfile): bool
    {
        return $user->id === $teacherProfile->user_id;
    }

    public function delete(User $user, TeacherProfile $teacherProfile): bool
    {
        return false;
    }

    public function restore(User $user, TeacherProfile $teacherProfile): bool
    {
        return false;
    }

    public function forceDelete(User $user, TeacherProfile $teacherProfile): bool
    {
        return false;
    }
}