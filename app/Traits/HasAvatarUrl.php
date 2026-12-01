<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HasAvatarUrl
{

    protected function initializeHasAvatarUrl(): void
    {
        $this->appends[] = 'avatar_url';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? Storage::disk('public')->url($this->avatar) : null;
    }
}