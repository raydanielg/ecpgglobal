<?php

namespace App\Support;

use App\Models\MediaAsset;

/**
 * Central image placement accessor.
 *
 * Media::get('solutions.03') returns the placement's file, alt text and
 * dimensions — preferring the approved asset registered in the admin
 * Media Library, falling back to config/media.php defaults.
 */
class Media
{
    public static function get(string $placement): array
    {
        $map = config('media.placements', []);
        $base = $map[$placement] ?? ['file' => '', 'alt' => '', 'width' => null, 'height' => null];

        $file = MediaAsset::approvedPathMap()[$placement] ?? $base['file'];

        return [
            'src' => '/'.ltrim($file, '/'),
            'alt' => $base['alt'] ?? '',
            'width' => $base['width'],
            'height' => $base['height'],
        ];
    }

    public static function src(string $placement): string
    {
        return static::get($placement)['src'];
    }

    public static function alt(string $placement): string
    {
        return static::get($placement)['alt'];
    }
}
