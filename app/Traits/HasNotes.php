<?php

declare(strict_types=1);

namespace App\Traits;

trait HasNotes
{
    public function hasNotes(): bool
    {
        return !empty($this->notes);
    }

    public function getNotesExcerptAttribute(): ?string
    {
        return $this->notes ? str($this->notes)->limit(100) : null;
    }
}