<?php

namespace App\Http\Controllers\Upload;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Загрузка и удаление аватаров.
 *
 * Файлы хранятся на публичном диске в каталоге avatars/ с UUID-именами.
 * Оригинальное имя файла клиента не используется — в путь не попадает
 * пользовательский ввод.
 */
class AvatarController extends Controller
{
    private const DISK = 'public';
    private const DIR = 'avatars';
    private const MAX_SIZE = 5 * 1024 * 1024; // 5 МБ
    private const ALLOWED_TYPES = ['jpg', 'jpeg', 'png', 'webp'];

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
                                            'fileInput' => ['required', 'string'],
                                        ]);

        $type = $this->detectType($validated['fileInput']);

        if ($type === null) {
            return $this->error('Неверный формат или недопустимый тип изображения');
        }

        $imageData = $this->decodeBase64($validated['fileInput']);

        if ($imageData === null) {
            return $this->error('Неверный формат изображения');
        }

        if (strlen($imageData) > self::MAX_SIZE) {
            return $this->error('Файл слишком большой (максимум 5 МБ)');
        }

        $filePath = self::DIR . '/' . Str::uuid()->toString() . '.'
            . ($type === 'jpeg' ? 'jpg' : $type);

        Storage::disk(self::DISK)->put($filePath, $imageData);

        return response()->json([
                                    'success' => true,
                                    'url' => Storage::disk(self::DISK)->url($filePath),
                                    'path' => $filePath,
                                ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
                                            'path' => ['required', 'string'],
                                        ]);

        $path = $this->normalizePath($validated['path']);

        if ($path === null) {
            return $this->error('Invalid path', 422);
        }

        if (!Storage::disk(self::DISK)->exists($path)) {
            return response()->json(['message' => 'File not found'], 404);
        }

        Storage::disk(self::DISK)->delete($path);

        return response()->json([
                                    'success' => true,
                                    'message' => 'Avatar deleted successfully',
                                ]);
    }

    /**
     * Извлекает и проверяет MIME-тип из data URL по белому списку.
     * null — формат не распознан или тип не разрешён.
     */
    private function detectType(string $dataUrl): ?string
    {
        if (!preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $matches)) {
            return null;
        }

        $type = strtolower($matches[1]);

        return in_array($type, self::ALLOWED_TYPES, true) ? $type : null;
    }

    /**
     * Строгое декодирование base64-части data URL.
     * null — данные битые.
     */
    private function decodeBase64(string $dataUrl): ?string
    {
        $decoded = base64_decode(Str::after($dataUrl, ','), true);

        return $decoded === false ? null : $decoded;
    }

    /**
     * Приводит путь к виду на диске:
     * http://host/storage/avatars/x.png → avatars/x.png
     * /storage/avatars/x.png → avatars/x.png
     * null — путь выходит за пределы разрешённого каталога.
     */
    private function normalizePath(string $path): ?string
    {
        if (str_contains($path, '/storage/')) {
            $path = Str::after($path, '/storage/');
        }

        $path = ltrim($path, '/');

        if (!str_starts_with($path, self::DIR . '/') || str_contains($path, '..')) {
            return null;
        }

        return $path;
    }

    /**
     * Единый формат ошибок: фронт читает error.response.data.message.
     */
    private function error(string $message, int $status = 400): JsonResponse
    {
        return response()->json(['message' => $message], $status);
    }
}
