<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

final class ImageUpload
{
    /**
     * Simpan file gambar dengan nama & ekstensi yang dibuat server.
     * Ekstensi client (mis. "shell.php") tidak pernah dipercaya.
     */
    public static function store(UploadedFile $file, string $directory, string $prefix): string
    {
        $extension = self::safeExtension($file);

        $targetDir = public_path(trim($directory, '/\\'));
        File::ensureDirectoryExists($targetDir, 0755, true);

        $filename = $prefix . '_' . now()->format('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
        $file->move($targetDir, $filename);

        return trim($directory, '/\\') . '/' . $filename;
    }

    private static function safeExtension(UploadedFile $file): string
    {
        $extension = strtolower((string) $file->extension());

        return match ($extension) {
            'jpg', 'jpeg' => 'jpg',
            'png' => 'png',
            'webp' => 'webp',
            default => throw ValidationException::withMessages([
                'photo' => 'Format gambar tidak didukung. Gunakan JPG, PNG, atau WEBP.',
            ]),
        };
    }
}
