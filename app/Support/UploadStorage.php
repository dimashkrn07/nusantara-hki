<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

class UploadStorage
{
    /**
     * Disk unggahan mengikuti FILESYSTEM_DISK sehingga mudah diarahkan ke
     * Supabase Storage/S3 pada tahap deployment.
     */
    public static function disk(): string
    {
        return (string) config('filesystems.default', 'local');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, self::disk());
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            Storage::disk(self::disk())->delete($path);
        } catch (Throwable) {
            // Abaikan kegagalan penghapusan agar proses data utama tetap berjalan.
        }
    }

    public static function exists(?string $path): bool
    {
        if (! $path) {
            return false;
        }

        try {
            return Storage::disk(self::disk())->exists($path);
        } catch (Throwable) {
            return false;
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        try {
            return Storage::disk(self::disk())->url($path);
        } catch (Throwable) {
            return null;
        }
    }
}
