<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class PublicUpload
{
    /** Store under public/uploads/... so no storage:link is needed (Laragon friendly). */
    public static function store(UploadedFile $file, string $folder): string
    {
        $dir = public_path('uploads/'.$folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $name = Str::uuid().'.'.strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    public static function delete(?string $relativePath): void
    {
        if ($relativePath && str_starts_with($relativePath, 'uploads/')) {
            $path = public_path($relativePath);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
