<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\ExamSection;
use App\Models\User;

class ExamSectionPolicy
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
        return $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function view(User $user, ExamSection $examSection): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function update(User $user, ExamSection $examSection): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function delete(User $user, ExamSection $examSection): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function restore(User $user, ExamSection $examSection): bool
    {
        return $user->hasRole('super_admin') || $user->hasRole('admin');
    }

    public function forceDelete(User $user, ExamSection $examSection): bool
    {
        return false;
    }
}