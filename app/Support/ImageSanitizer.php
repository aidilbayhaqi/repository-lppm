<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

/**
 * Re-encodes uploaded images so only decoded pixels are stored: metadata,
 * appended payloads, and polyglot content are dropped. Requires ext-gd; when it
 * is missing the original (already MIME-validated) file is kept unchanged.
 */
final class ImageSanitizer
{
    public static function reencode(UploadedFile $file, string $field): void
    {
        if (! function_exists('imagecreatefromstring')) {
            return;
        }
        $bytes = file_get_contents($file->getRealPath());
        $image = $bytes === false ? false : @imagecreatefromstring($bytes);
        if ($image === false) {
            throw ValidationException::withMessages([$field => 'Gambar tidak dapat dibaca. Unggah ulang file PNG/JPG yang valid.']);
        }
        try {
            $isPng = $file->getMimeType() === 'image/png';
            if ($isPng) {
                imagesavealpha($image, true);
            }
            $written = $isPng ? imagepng($image, $file->getRealPath(), 6) : imagejpeg($image, $file->getRealPath(), 88);
            if (! $written) {
                throw ValidationException::withMessages([$field => 'Gambar gagal diproses. Coba lagi.']);
            }
            clearstatcache(true, $file->getRealPath());
        } finally {
            imagedestroy($image);
        }
    }
}
