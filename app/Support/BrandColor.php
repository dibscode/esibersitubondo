<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class BrandColor
{
    public static function hex(): string
    {
        return Cache::rememberForever('brand_color_hex', function (): string {
            $fallback = '#1d4ed8';

            $logoPath = public_path('logo.png');
            if (! is_file($logoPath)) {
                return $fallback;
            }

            $image = @imagecreatefrompng($logoPath);
            if (! $image) {
                return $fallback;
            }

            $small = @imagescale($image, 1, 1);
            if (! $small) {
                imagedestroy($image);
                return $fallback;
            }

            $rgb = imagecolorat($small, 0, 0);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            imagedestroy($small);
            imagedestroy($image);

            return sprintf('#%02x%02x%02x', $r, $g, $b);
        });
    }
}
