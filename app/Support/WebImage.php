<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebImage
{
    /** Resize an upload and save it as WebP on the public disk. Returns its path. */
    public static function store(UploadedFile $file, string $folder, int $maxWidth = 1600): string
    {
        $image = @imagecreatefromstring($file->getContent());

        if (! $image) {
            return $file->store($folder, 'public');
        }

        imagepalettetotruecolor($image);

        if (imagesx($image) > $maxWidth) {
            $image = imagescale($image, $maxWidth);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, 82);
        $path = $folder.'/'.Str::random(32).'.webp';
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }
}
