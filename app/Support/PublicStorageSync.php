<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Keeps uploaded public media synchronized between storage/app/public and
 * public/storage even when a filesystem symlink is absent (e.g. plain copy or SFTP).
 */
class PublicStorageSync
{
    /**
     * Normalize a stored relative media path (e.g. events/banner.jpg).
     */
    public static function normalizeRelativePath(?string $path, ?string $defaultFolder = null): ?string
    {
        if (blank($path)) {
            return null;
        }

        $trimmed = trim((string) $path);
        if (preg_match('~^https?://~i', $trimmed)) {
            return null;
        }

        $clean = ltrim(str_replace('\\', '/', $trimmed), '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if ($clean === '' || str_contains($clean, '..')) {
            return null;
        }

        if ($defaultFolder && !str_contains($clean, '/') && !str_starts_with($clean, 'images/')) {
            return trim($defaultFolder, '/') . '/' . $clean;
        }

        return $clean;
    }

    /**
     * Mirror a file from Storage::disk('public') into public/storage when no symlink exists.
     */
    public static function syncToPublic(?string $relativePath): void
    {
        $clean = self::normalizeRelativePath($relativePath);
        if (!$clean || str_starts_with($clean, 'images/')) {
            return;
        }

        $publicRoot = public_path('storage');
        if (is_link($publicRoot)) {
            return;
        }

        $disk = Storage::disk('public');
        if (!$disk->exists($clean)) {
            return;
        }

        $source = $disk->path($clean);
        $target = public_path('storage/' . $clean);
        if (!is_file($source)) {
            return;
        }

        if (is_file($target) && filesize($target) === filesize($source) && @filemtime($target) >= @filemtime($source)) {
            return;
        }

        $dir = dirname($target);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        if (is_dir($dir)) {
            @copy($source, $target);
        }
    }

    /**
     * Mirror a file present in public/storage back to storage/app/public if missing there.
     */
    public static function syncToStorage(?string $relativePath): void
    {
        $clean = self::normalizeRelativePath($relativePath);
        if (!$clean || str_starts_with($clean, 'images/')) {
            return;
        }

        if (is_link(public_path('storage'))) {
            return;
        }

        $source = public_path('storage/' . $clean);
        if (!is_file($source)) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($clean)) {
            return;
        }

        $target = $disk->path($clean);
        $dir = dirname($target);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        if (is_dir($dir)) {
            @copy($source, $target);
        }
    }

    /**
     * Delete a stored file from both storage/app/public and public/storage.
     */
    public static function delete(?string $relativePath): void
    {
        $clean = self::normalizeRelativePath($relativePath);
        if (!$clean) {
            return;
        }

        if (Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }

        $publicRoot = public_path('storage');
        $publicFile = public_path('storage/' . $clean);
        if (!is_link($publicRoot) && is_file($publicFile)) {
            @unlink($publicFile);
        }
    }

    /**
     * Resolve a public-facing image URL across disk storage, public/storage, and static public dirs.
     *
     * @param  array<int, string>  $publicDirs
     */
    public static function resolveUrl(?string $value, string $defaultFolder, array $publicDirs = []): ?string
    {
        if (blank($value)) {
            return null;
        }

        $trimmed = trim((string) $value);
        if (preg_match('~^https?://~i', $trimmed)) {
            return $trimmed;
        }

        $clean = ltrim(str_replace('\\', '/', $trimmed), '/');
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        if ($clean === '' || str_contains($clean, '..')) {
            return null;
        }

        if (str_starts_with($clean, 'images/') && is_file(public_path($clean))) {
            return asset($clean);
        }

        $storagePath = str_contains($clean, '/') ? $clean : trim($defaultFolder, '/') . '/' . $clean;

        if (Storage::disk('public')->exists($storagePath)) {
            self::syncToPublic($storagePath);

            if (is_file(public_path('storage/' . $storagePath)) || is_link(public_path('storage'))) {
                return asset('storage/' . $storagePath);
            }

            return route('public.media', ['path' => $storagePath]);
        }

        if (is_file(public_path('storage/' . $storagePath))) {
            self::syncToStorage($storagePath);

            return asset('storage/' . $storagePath);
        }

        $strippedFolder = str_starts_with($clean, $defaultFolder . '/')
            ? substr($clean, strlen($defaultFolder) + 1)
            : $clean;

        foreach ($publicDirs as $dir) {
            $trimmedDir = trim($dir, '/');
            foreach (array_unique([$clean, $strippedFolder]) as $candidate) {
                $publicRel = $trimmedDir . '/' . $candidate;
                if (is_file(public_path($publicRel))) {
                    return asset($publicRel);
                }
            }
        }

        if (is_file(public_path($clean))) {
            return asset($clean);
        }

        return null;
    }
}
