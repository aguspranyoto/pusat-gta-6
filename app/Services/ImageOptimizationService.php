<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\Laravel\Facades\Image;

class ImageOptimizationService
{
    /**
     * Mengonversi unggahan gambar menjadi file WebP <= 500 KB dengan nama ULID acak.
     *
     * @return array{path: string, width: int, height: int, size_kb: int}
     */
    public function storeAsWebp(
        UploadedFile $file,
        string $folder,
        int $maxWidth = 1600,
        int $maxBytes = 512000,
    ): array {
        $image = Image::decodePath($file->getRealPath())->scaleDown(width: $maxWidth);
        $encoded = null;

        foreach ([82, 72, 62, 52, 42] as $quality) {
            $candidate = $image->encodeUsingFormat(Format::WEBP, quality: $quality);
            $encoded = $candidate;

            if (strlen((string) $candidate) <= $maxBytes) {
                break;
            }
        }

        if ($encoded !== null && strlen((string) $encoded) > $maxBytes) {
            $image = $image->scaleDown(width: 1200);
            $encoded = $image->encodeUsingFormat(Format::WEBP, quality: 55);
        }

        if ($encoded !== null && strlen((string) $encoded) > $maxBytes) {
            $image = $image->scaleDown(width: 900);
            $encoded = $image->encodeUsingFormat(Format::WEBP, quality: 45);
        }

        $binary = (string) $encoded;
        $relativePath = sprintf('%s/%s/%s.webp', trim($folder, '/'), now()->format('Y/m'), Str::ulid());

        Storage::disk('public')->put($relativePath, $binary);

        return [
            'path' => $relativePath,
            'width' => $image->width(),
            'height' => $image->height(),
            'size_kb' => (int) ceil(strlen($binary) / 1024),
        ];
    }

    public function deleteIfExists(?string $path): void
    {
        if ($path === null || $path === '' || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
