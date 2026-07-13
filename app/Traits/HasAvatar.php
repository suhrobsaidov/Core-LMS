<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasAvatar
{
    public function avatar(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ?? 'default-avatar.png',
        );
    }

    public function getAvatarUrlAttribute(): string
    {
        return asset('storage/avatars/' . $this->avatar);
    }
}