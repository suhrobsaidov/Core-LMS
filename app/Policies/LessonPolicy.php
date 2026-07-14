<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

class LessonPolicy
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

    public function view(User $user, Lesson $lesson): bool
    {
        if ($user->hasRole('teacher')) {
            return $lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('teacher');
    }

    public function update(User $user, Lesson $lesson): bool
    {
        if ($user->hasRole('teacher')) {
            return $lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, Lesson $lesson): bool
    {
        if ($user->hasRole('teacher')) {
            return $lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function restore(User $user, Lesson $lesson): bool
    {
        if ($user->hasRole('teacher')) {
            return $lesson->teacherProfile->user_id === $user->id;
        }

        return false;
    }

    public function forceDelete(User $user, Lesson $lesson): bool
    {
        return false;
    }
}