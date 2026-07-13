<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\StudentProfile;
use App\Models\User;

class StudentProfilePolicy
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
        return $user->hasRole('teacher') || $user->hasRole('student');
    }

    public function view(User $user, StudentProfile $studentProfile): bool
    {
        if ($user->hasRole('teacher')) {
            return true;
        }

        return $user->id === $studentProfile->user_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('teacher');
    }

    public function update(User $user, StudentProfile $studentProfile): bool
    {
        if ($user->hasRole('teacher')) {
            return true;
        }

        return $user->id === $studentProfile->user_id;
    }

    public function delete(User $user, StudentProfile $studentProfile): bool
    {
        return $user->hasRole('teacher');
    }

    public function restore(User $user, StudentProfile $studentProfile): bool
    {
        return $user->hasRole('teacher');
    }

    public function forceDelete(User $user, StudentProfile $studentProfile): bool
    {
        return $user->hasRole('teacher');
    }
}