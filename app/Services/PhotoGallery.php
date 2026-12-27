<?php

namespace App\Services;

use Illuminate\Encryption\Encrypter;

final class PhotoGallery
{
    private static function cipher(?string $key): Encrypter
    {
        return $key === null ? app('encrypter') : new Encrypter($key, 'AES-256-CBC');
    }

    public static function create(array $files, array $types, ?string $key): ?string
    {
        if (!function_exists('imagecreatefromstring') || !function_exists('imagejpeg')) {
            return null;
        }

        $tiles = [];
        $visible = 0;
        foreach ($files as $index => $file) {
            if (!str_starts_with($types[$index], 'image/')) {
                continue;
            }
            if (++$visible > 4) {
                break;
            }
            $path = $file->getRealPath();
            [$width, $height] = getimagesize($path);
            // Skip oversized decodes on shared hosting. The original stays available on tap.
            $limit = ini_parse_quantity(ini_get('memory_limit'));
            $pixels = $width * $height;
            if (!$pixels || $pixels > 32000000 || ($limit > 0 &&
                memory_get_usage(true) + $pixels * 6 + $file->getSize() + 16777216 > $limit)) {
                continue;
            }
            $source = @imagecreatefromstring(file_get_contents($path));
            if (!$source) {
                continue;
            }
            $scale = min(1, 360 / max($width, $height));
            $tile = imagescale($source, max(1, (int) ($width * $scale)), max(1, (int) ($height * $scale)));
            unset($source);
            if (!$tile) {
                continue;
            }
            if ($types[$index] === 'image/jpeg' && function_exists('exif_read_data')) {
                $orientation = @exif_read_data($path)['Orientation'] ?? 1;
                $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
                if ($angle) {
                    $tile = imagerotate($tile, $angle, 0);
                }
            }
            ob_start();
            imagejpeg($tile, null, 70);
            $jpeg = ob_get_clean();
            if ($jpeg) {
                $tiles[hash_file('sha256', $path)] = 'data:image/jpeg;base64,'.base64_encode($jpeg);
            }
        }

        return $tiles ? self::cipher($key)->encryptString(json_encode($tiles, JSON_THROW_ON_ERROR)) : null;
    }

    public static function read(?string $gallery, ?string $key): array
    {
        return $gallery ? json_decode(self::cipher($key)->decryptString($gallery), true, 512, JSON_THROW_ON_ERROR) : [];
    }
}
