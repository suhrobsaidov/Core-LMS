<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\UserStatus;

trait HasStatus
{
    public function isActive(): bool
    {
        return $this->status === UserStatus::Active->value;
    }

    public function isInactive(): bool
    {
        return $this->status === UserStatus::Inactive->value;
    }

    public function isSuspended(): bool
    {
        return $this->status === UserStatus::Suspended->value;
    }

    public function isBanned(): bool
    {
        return $this->status === UserStatus::Banned->value;
    }

    public function scopeActive($query)
    {
        return $query->where('status', UserStatus::Active->value);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', UserStatus::Inactive->value);
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', UserStatus::Suspended->value);
    }

    public function scopeBanned($query)
    {
        return $query->where('status', UserStatus::Banned->value);
    }
}