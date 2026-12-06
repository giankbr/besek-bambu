<?php

namespace App\Support;

use Throwable;

/**
 * Smaller WebP copies of uploaded images for fast pages (Core Web Vitals / LCP).
 *
 * Originals stay untouched in storage/app/public. Resized copies live in
 * storage/app/public/_resized/{width}/{path}.webp and are served with srcset.
 * When a copy doesn't exist yet the original is used, so nothing breaks.
 */
class ResponsiveImage
{
    /** @var list<int> */
    public const WIDTHS = [400, 800, 1200];

    public const QUALITY = 80;

    /**
     * Storage-relative path ("media/x.jpg") for a value stored in the database,
     * or null for remote URLs we can't resize.
     */
    public static function localPath(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);
        $appStorage = rtrim((string) asset('storage'), '/').'/';

        if (str_starts_with($value, $appStorage)) {
            $value = substr($value, strlen($appStorage));
        } elseif (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return null;
        }

        $value = ltrim($value, '/');
        if (str_starts_with($value, 'storage/')) {
            $value = substr($value, strlen('storage/'));
        }

        return $value !== '' ? $value : null;
    }

    public static function variantPath(string $path, int $width): string
    {
        return '_resized/'.$width.'/'.preg_replace('/\.[A-Za-z0-9]+$/', '', $path).'.webp';
    }

    protected static function disk(string $relative = ''): string
    {
        return storage_path('app/public'.($relative !== '' ? '/'.ltrim($relative, '/') : ''));
    }

    /**
     * @return array<int, string> width => public URL of each existing variant
     */
    public static function variants(?string $value): array
    {
        $path = self::localPath($value);
        if (! $path) {
            return [];
        }

        $out = [];
        foreach (self::WIDTHS as $width) {
            $variant = self::variantPath($path, $width);
            $file = self::disk($variant);
            if (! is_file($file)) {
                continue;
            }
            // Key by the real pixel width (a small original makes a narrower copy).
            $real = (int) (@getimagesize($file)[0] ?? $width);
            $out[$real ?: $width] ??= asset('storage/'.$variant);
        }
        ksort($out);

        return $out;
    }

    /**
     * Best single URL for an image shown at about $width CSS pixels.
     */
    public static function src(?string $value, int $width = 800): ?string
    {
        $variants = self::variants($value);
        foreach ($variants as $w => $url) {
            if ($w >= $width) {
                return $url;
            }
        }

        return $variants !== [] ? end($variants) : image_src($value);
    }

    public static function srcset(?string $value): ?string
    {
        $variants = self::variants($value);
        if ($variants === []) {
            return null;
        }

        return implode(', ', array_map(fn ($url, $w) => $url.' '.$w.'w', $variants, array_keys($variants)));
    }

    /**
     * Create the WebP copies for one stored image. Safe to call repeatedly.
     *
     * @return int number of files written
     */
    public static function generate(?string $value, bool $force = false): int
    {
        $path = self::localPath($value);
        if (! $path || ! function_exists('imagewebp') || str_starts_with($path, '_resized/')) {
            return 0;
        }

        $source = self::disk($path);
        if (! is_file($source)) {
            return 0;
        }

        try {
            $info = @getimagesize($source);
            if (! $info) {
                return 0;
            }
            [$srcW, $srcH] = $info;

            $image = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($source),
                IMAGETYPE_PNG => @imagecreatefrompng($source),
                IMAGETYPE_WEBP => @imagecreatefromwebp($source),
                IMAGETYPE_GIF => @imagecreatefromgif($source),
                default => false,
            };
            if (! $image) {
                return 0;
            }

            $written = 0;
            foreach (self::WIDTHS as $width) {
                $target = self::disk(self::variantPath($path, $width));
                if (! $force && is_file($target)) {
                    continue;
                }

                // Never upscale: a small original gets a single same-size WebP copy.
                $w = min($width, $srcW);
                $h = (int) max(1, round($srcH * $w / $srcW));

                $canvas = imagecreatetruecolor($w, $h);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                imagecopyresampled($canvas, $image, 0, 0, 0, 0, $w, $h, $srcW, $srcH);

                if (! is_dir(dirname($target))) {
                    mkdir(dirname($target), 0755, true);
                }
                if (imagewebp($canvas, $target, self::QUALITY)) {
                    $written++;
                }
                imagedestroy($canvas);

                if ($w === $srcW) {
                    break;
                }
            }
            imagedestroy($image);

            return $written;
        } catch (Throwable $e) {
            report($e);

            return 0;
        }
    }
}
