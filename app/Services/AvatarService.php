<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class AvatarService
{
    public const DIR = 'avatars';

    /** Имя файла из чего угодно: URL, пути, "avatars/x.jpg" */
    public function filename(?string $value): ?string
    {
        return $value ? basename($value) : null;
    }

    /** Относительный путь для БД */
    public function path(string $filename): string
    {
        return self::DIR . '/' . $filename;
    }

    /** Готовый URL для ответа API */
    public function url(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
