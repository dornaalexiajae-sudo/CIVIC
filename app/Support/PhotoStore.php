<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Stores and serves report photos on the disk named by config('reports.photo_disk') ("public" by default).
 *
 * New uploads are re-encoded as JPEG: phone rotation is applied, the longest edge is capped,
 * and ALL metadata (including GPS coordinates in EXIF) is dropped. Needs the GD extension;
 * without it the validated original is stored unchanged.
 */
class PhotoStore
{
    /** Disk name for stored photos: "public" unless REPORT_PHOTO_DISK points at another (e.g. "r2"). */
    public static function disk(): string
    {
        return (string) config('reports.photo_disk', 'public');
    }

    public const MAX_SIDE = 1600;            // longest edge in pixels after resizing

    public const MAX_SOURCE_PIXELS = 24_000_000; // GD needs ~4 bytes/pixel of RAM to decode

    /** Saves an uploaded image and returns its path relative to the disk, e.g. reports/after/ab12.jpg */
    public static function save(UploadedFile $file, string $dir): string
    {
        $info = @getimagesize($file->getRealPath());
        if ($info === false) {
            throw ValidationException::withMessages(['photo' => 'That file is not a valid image.']);
        }
        if ($info[0] * $info[1] > self::MAX_SOURCE_PIXELS) {
            throw ValidationException::withMessages([
                'photo' => 'That photo has too many pixels. Please use a smaller size (under about 24 megapixels).',
            ]);
        }

        $dir = trim($dir, '/');
        $bytes = self::reencode($file->getRealPath(), $info['mime']);
        if ($bytes !== null) {
            $path = $dir.'/'.Str::random(24).'.jpg';
            Storage::disk(self::disk())->put($path, $bytes);

            return $path;
        }

        // GD missing or could not decode: keep the original. The extension comes from the
        // detected MIME type, never from the client's file name.
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime']] ?? null;
        if ($ext === null) {
            throw ValidationException::withMessages(['photo' => 'Only JPEG, PNG or WebP photos are allowed.']);
        }
        $path = $dir.'/'.Str::random(24).'.'.$ext;
        Storage::disk(self::disk())->putFileAs($dir, $file, basename($path));

        return $path;
    }

    /** Deletes a stored photo. Safe to call with null or a path that no longer exists. */
    public static function delete(?string $path): void
    {
        $path = self::normalize($path);
        if ($path !== null) {
            Storage::disk(self::disk())->delete($path);
        }
    }

    /**
     * Root-relative public URL ("/storage/reports/a.jpg") for a stored path, or null when there is
     * no photo / the file is missing. Root-relative so photos load on any host/port, not only APP_URL.
     */
    public static function url(?string $path): ?string
    {
        if ($path !== null && preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $path = self::normalize($path);
        if ($path === null) {
            return null;
        }
        if (self::disk() !== 'public') {
            // Remote disk (R2): absolute URL, no per-photo existence check (that would be a network call each).
            return Storage::disk(self::disk())->url($path);
        }
        if (! Storage::disk(self::disk())->exists($path)) {
            return null;
        }

        return '/storage/'.$path;
    }

    /** Accepts "reports/a.jpg", "/storage/reports/a.jpg" or "public/reports/a.jpg". */
    private static function normalize(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }
        $path = ltrim(trim($path), '/');
        $path = preg_replace('#^(storage|public)/#', '', $path);

        return str_contains($path, '..') ? null : $path; // never let a stored value escape the disk
    }

    /**
     * Returns JPEG bytes (rotated, resized, metadata-free) or null if GD can't process the file.
     * Kept free of Laravel classes so it can be tested on its own.
     */
    public static function reencode(string $file, string $mime): ?string
    {
        if (! extension_loaded('gd')) {
            return null;
        }
        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($file),
            'image/png' => @imagecreatefrompng($file),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($file) : false,
            default => false,
        };
        if ($img === false) {
            return null;
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file);
            $angle = match ((int) ($exif['Orientation'] ?? 1)) {
                3 => 180, 6 => -90, 8 => 90, default => 0,
            };
            if ($angle !== 0 && ($rotated = imagerotate($img, $angle, 0)) !== false) {
                $img = $rotated;
            }
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $scale = min(1.0, self::MAX_SIDE / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $out = imagecreatetruecolor($nw, $nh);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255)); // flatten PNG/WebP transparency
        imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        $ok = imagejpeg($out, null, 82);
        $bytes = ob_get_clean();

        return $ok && $bytes !== false && $bytes !== '' ? $bytes : null;
    }
}
