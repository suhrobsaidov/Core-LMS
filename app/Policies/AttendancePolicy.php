<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;

class AttendancePolicy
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
        return $user->hasRole('teacher');
    }

    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->hasRole('teacher')) {
            return $attendance->lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('teacher');
    }

    public function update(User $user, Attendance $attendance): bool
    {
        if ($user->hasRole('teacher')) {
            return $attendance->lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        if ($user->hasRole('teacher')) {
            return $attendance->lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function restore(User $user, Attendance $attendance): bool
    {
        if ($user->hasRole('teacher')) {
            return $attendance->lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function forceDelete(User $user, Attendance $attendance): bool
    {
        return false;
    }
}