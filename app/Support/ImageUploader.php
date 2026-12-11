<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploader
{
    /** Simpan gambar ke public/uploads/{folder}, kembalikan path relatif. */
    public static function store(UploadedFile $file, string $folder): string
    {
        $name = Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/' . $folder), $name);

        return 'uploads/' . $folder . '/' . $name;
    }

    /** Hapus file hanya jika berada di folder uploads (gambar bawaan di public/img tidak disentuh). */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
