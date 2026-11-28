<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class FrontEndImageService
{
    /**
     * Directory inside storage/app/public/event_images for optimized webp images.
     */
    protected const OPTIMIZED_DIR = 'event_images/optimized';

    public const DEFAULT_MAX_WIDTH = 1200;

    public const GRID_MAX_WIDTH = 800;

    /**
     * Get the optimized WebP URL for a given image filename on the front-end.
     * Generates the optimized image on demand if it does not already exist.
     *
     * @param string|array|null $filename The image filename, array of filenames, or relative path stored in database.
     * @param int $maxWidth Maximum width in pixels.
     * @param int $quality WebP quality factor (0-100).
     * @return string|null Optimized public URL or original fallback URL.
     */
    public static function url(string|array|null $filename, int $maxWidth = self::DEFAULT_MAX_WIDTH, int $quality = 82): ?string
    {
        if (empty($filename)) {
            return null;
        }

        if (is_array($filename)) {
            $filename = reset($filename);//seteaza pointeru la primu element
            if (empty($filename) || !is_string($filename)) {
                return null;
            }
        }

        // Return external URLs untouched
        if (str_starts_with($filename, 'http://') || str_starts_with($filename, 'https://')) {
            return $filename;
        }

        // Normalize filename (strip any path prefixes)
        $cleanName = basename($filename);
        $baseName = pathinfo($cleanName, PATHINFO_FILENAME);
        $widthSuffix = $maxWidth === self::DEFAULT_MAX_WIDTH ? '' : "-{$maxWidth}w";
        $targetFilename = "{$baseName}{$widthSuffix}.webp";

        $storagePublic = storage_path('app/public');
        $targetRelative = self::OPTIMIZED_DIR . '/' . $targetFilename;
        $targetPath = $storagePublic . '/' . $targetRelative;//folderu optimizat
        $sourcePath = $storagePublic . '/event_images/' . $cleanName;//folderu neoptimizat

        // If optimized WebP already exists, return the public storage URL
        if (File::exists($targetPath)) {
            return "/storage/" . $targetRelative;
        }

        // If source original exists, attempt to generate the optimized WebP
        if (File::exists($sourcePath)) {
            $generated = self::generate($sourcePath, $targetPath, $maxWidth, $quality);
            if ($generated && File::exists($targetPath)) {
                return "/storage/" . $targetRelative;
            }
        }

        // Fallback to default optimized WebP if width-specific generation wasn't possible
        if ($widthSuffix !== '') {
            $defaultRelative = self::OPTIMIZED_DIR . "/{$baseName}.webp";
            if (File::exists($storagePublic . '/' . $defaultRelative)) {
                return "/storage/" . $defaultRelative;
            }
        }

        // Fallback to the original file URL if optimization fails or source not found
        return "/storage/event_images/{$cleanName}";
    }

    /**
     * Generate an optimized WebP image with orientation normalization and resizing.
     */
    public static function generate(string $sourcePath, string $targetPath, int $maxWidth = 1200, int $quality = 82): bool
    {
        try {
            $targetDir = dirname($targetPath);
            if (!File::isDirectory($targetDir)) {
                File::makeDirectory($targetDir, 0755, true, true);
            }

            $imageInfo = @getimagesize($sourcePath);
            if ($imageInfo === false) {
                return false;
            }

            $mime = $imageInfo['mime'] ?? '';
            $source = match ($mime) {
                'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($sourcePath),
                'image/png' => @imagecreatefrompng($sourcePath),
                'image/webp' => @imagecreatefromwebp($sourcePath),
                'image/gif' => @imagecreatefromgif($sourcePath),
                default => null,
            };

            if (!$source) {
                return false;
            }

            // Ensure image is true color (for palette PNGs/GIFs)
            if (!imageistruecolor($source)) {
                imagepalettetotruecolor($source);
            }

            // Correct EXIF orientation for JPEG/TIFF if available
            if (function_exists('exif_read_data') && in_array($mime, ['image/jpeg', 'image/jpg'])) {
                $exif = @exif_read_data($sourcePath);
                if (!empty($exif['Orientation'])) {
                    $source = match ($exif['Orientation']) {
                        3 => imagerotate($source, 180, 0),
                        6 => imagerotate($source, -90, 0),
                        8 => imagerotate($source, 90, 0),
                        default => $source,
                    };
                }
            }

            $width = imagesx($source);
            $height = imagesy($source);

            // Scale down if width exceeds max width
            if ($width > $maxWidth && $maxWidth > 0) {
                $newWidth = $maxWidth;
                $newHeight = (int) round($height * ($maxWidth / $width));

                $target = imagecreatetruecolor($newWidth, $newHeight);
                imagealphablending($target, false);
                imagesavealpha($target, true);

                imagecopyresampled($target, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                $finalImage = $target;
            } else {
                imagealphablending($source, false);
                imagesavealpha($source, true);
                $finalImage = $source;
            }

            $success = imagewebp($finalImage, $targetPath, $quality);

            return $success;
        } catch (\Throwable $e) {
            Log::warning("FrontEndImageService failed to optimize image: {$sourcePath}. Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete the cached optimized WebP files (default and width variants) for a given image.
     */
    public static function deleteOptimized(string|array|null $filename): void
    {
        if (empty($filename)) {
            return;
        }

        if (is_array($filename)) {
            foreach ($filename as $item) {
                self::deleteOptimized($item);
            }
            return;
        }

        $cleanName = basename($filename);//ia si .txt
        $baseName = pathinfo($cleanName, PATHINFO_FILENAME);//ia doar numele
        $optimizedDir = storage_path('app/public/' . self::OPTIMIZED_DIR);
        $defaultPath = "{$optimizedDir}/{$baseName}.webp";

        if (File::exists($defaultPath)) {
            @unlink($defaultPath);
        }

        foreach (glob("{$optimizedDir}/{$baseName}-*w.webp") ?: [] as $variantPath) {
            if (File::exists($variantPath)) {
                @unlink($variantPath);
            }
        }
    }

    /**
     * Optimize all existing event images in storage/app/public/event_images.
     *
     * @return array<string, int>
     */
    public static function optimizeAll(): array
    {
        $dir = storage_path('app/public/event_images');
        $optimizedCount = 0;
        $failedCount = 0;

        if (!File::isDirectory($dir)) {
            return ['optimized' => 0, 'failed' => 0];
        }

        $files = File::files($dir);

        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                continue;
            }

            $cleanName = $file->getFilename();
            $baseName = pathinfo($cleanName, PATHINFO_FILENAME);
            $targetPath = storage_path('app/public/' . self::OPTIMIZED_DIR . "/{$baseName}.webp");
            $gridTargetPath = storage_path('app/public/' . self::OPTIMIZED_DIR . "/{$baseName}-" . self::GRID_MAX_WIDTH . 'w.webp');

            if (self::generate($file->getRealPath(), $targetPath)) {
                self::generate($file->getRealPath(), $gridTargetPath, self::GRID_MAX_WIDTH);
                $optimizedCount++;
            } else {
                $failedCount++;
            }
        }

        return [
            'optimized' => $optimizedCount,
            'failed' => $failedCount,
        ];
    }
}
