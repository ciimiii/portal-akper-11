<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUrl
{
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store('uploads/'.$directory, 'public');
    }

    public static function delete(?string $path): void
    {
        if ($path === null || $path === '' || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
