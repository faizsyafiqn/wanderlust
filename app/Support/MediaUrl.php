<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class MediaUrl
{
    private const DEFAULT_FALLBACK_FOLDERS = [
        'images/attractions',
        'images/Images',
        'images/wisata',
        'images/Properties',
        'images/payments',
        'images/tickets',
        'images/ulasan',
        'images/Logos',
        'images/logos',
        'images/profiles',
        'profile_photos',
        'foto_profil',
        'uploads/profile',
        'documents',
        '',
    ];

    /**
     * Resolve a raw database media path or URL into a publicly accessible URL.
     *
     * Priority:
     * 1. Valid external URL (http/https/data, excluding placeholder services).
     * 2. Physical file inside public/ (never public/storage symlink).
     * 3. Fallback to Storage::disk('public') if only present in storage/app/public.
     */
    public static function resolve(?string $rawPath, array $fallbackFolders = [], ?string $fallbackUrl = null): ?string
    {
        $normalized = self::normalizePath($rawPath);
        if ($normalized === null) {
            return $fallbackUrl;
        }

        if (self::isExternalOrDataUrl($normalized)) {
            return $normalized;
        }

        if (str_contains($normalized, '..')) {
            return $fallbackUrl;
        }

        $candidates = self::buildCandidates($normalized, $fallbackFolders);

        foreach ($candidates as $candidate) {
            if ($candidate === '' || str_starts_with(strtolower($candidate), 'storage/')) {
                continue;
            }

            if (is_file(public_path($candidate))) {
                return asset($candidate);
            }
        }

        foreach (self::buildStorageCandidates($normalized, $fallbackFolders) as $candidate) {
            if ($candidate !== '' && Storage::disk('public')->exists($candidate)) {
                return asset('storage/' . ltrim($candidate, '/'));
            }
        }

        return $fallbackUrl;
    }

    /**
     * Resolve user avatar path if available, returning null when missing.
     */
    public static function resolveAvatar(?string $rawPath): ?string
    {
        return self::resolve($rawPath, [
            'profile_photos',
            'foto_profil',
            'uploads/profile',
            'images/profiles',
            'images/Logos',
            'images/logos',
        ]);
    }

    /**
     * Resolve user avatar URL with UI Avatars fallback.
     */
    public static function avatar(?string $rawPath, string $name = 'User', int $size = 128, string $background = '076F82'): string
    {
        $resolved = self::resolveAvatar($rawPath);
        if ($resolved !== null) {
            return $resolved;
        }

        $safeName = trim($name) !== '' ? $name : 'User';

        return 'https://ui-avatars.com/api/?name=' . urlencode($safeName)
            . '&size=' . $size
            . '&background=' . $background
            . '&color=fff&bold=true';
    }

    /**
     * Resolve destination main image URL with Unsplash thematic fallback.
     */
    public static function destination(?string $rawPath, ?string $namaTempat = null, ?string $kategori = null): string
    {
        $resolved = self::resolve($rawPath, [
            'images/attractions',
            'images/Images',
            'images/wisata',
            'images/Properties',
        ]);

        if ($resolved !== null) {
            return $resolved;
        }

        $name = strtolower((string) $namaTempat);
        if (str_contains($name, 'bromo')) {
            return 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c26e?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'borobudur')) {
            return 'https://images.unsplash.com/photo-1584810359583-96fc3448beaa?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'komodo') || str_contains($name, 'bajo')) {
            return 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'prambanan')) {
            return 'https://images.unsplash.com/photo-1625724338274-122e23b817c1?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'kawah putih')) {
            return 'https://images.unsplash.com/photo-1542856391-010fb87dcfed?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'raja ampat')) {
            return 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'museum')) {
            return 'https://images.unsplash.com/photo-1582555762489-77a5be513ad5?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'braga') || str_contains($name, 'kuliner')) {
            return 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'dufan') || str_contains($name, 'trans studio')) {
            return 'https://images.unsplash.com/photo-1513885045260-6b358ae178c7?auto=format&fit=crop&w=600&q=80';
        }
        if (str_contains($name, 'pantai') || str_contains($name, 'laut') || str_contains($name, 'beach')) {
            return 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80';
        }
        if ($kategori === 'Alam') {
            return 'https://images.unsplash.com/photo-1472214222541-d510753a8707?auto=format&fit=crop&w=600&q=80';
        }
        if ($kategori === 'Budaya') {
            return 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80';
        }

        return 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=600&q=80';
    }

    /**
     * Resolve destination gallery image URL.
     */
    public static function gallery(?string $rawPath): ?string
    {
        return self::resolve($rawPath, [
            'images/attractions',
            'images/Images',
            'images/wisata',
            'images/Properties',
        ]);
    }

    /**
     * Resolve ticket thumbnail URL with Wanderlust circle logo fallback.
     */
    public static function ticket(?string $rawPath, ?string $fallbackUrl = null): string
    {
        return self::resolve(
            $rawPath,
            ['images/tickets', 'images/attractions', 'images/Images'],
            $fallbackUrl ?? asset('images/Logos/Wanderlust Logo Circle.png')
        );
    }

    /**
     * Resolve payment proof image URL.
     */
    public static function payment(?string $rawPath): ?string
    {
        return self::resolve($rawPath, ['images/payments']);
    }

    /**
     * Resolve review image URL.
     */
    public static function review(?string $rawPath): ?string
    {
        return self::resolve($rawPath, ['images/ulasan']);
    }

    /**
     * Resolve organization logo URL.
     */
    public static function logo(?string $rawPath): ?string
    {
        return self::resolve($rawPath, ['images/logos', 'images/Logos', 'images/Properties']);
    }

    /**
     * Resolve partner legal document or file URL.
     */
    public static function document(?string $rawPath): ?string
    {
        return self::resolve($rawPath, ['documents', 'images/logos', 'images/Logos', 'images/Properties']);
    }

    /**
     * Resolve the absolute filesystem path of a local media file (for Dompdf, etc.).
     */
    public static function localPath(?string $rawPath, array $fallbackFolders = []): ?string
    {
        $normalized = self::normalizePath($rawPath);
        if ($normalized === null || self::isExternalOrDataUrl($normalized) || str_contains($normalized, '..')) {
            return null;
        }

        foreach (self::buildCandidates($normalized, $fallbackFolders) as $candidate) {
            if ($candidate === '' || str_starts_with(strtolower($candidate), 'storage/')) {
                continue;
            }

            $fullPath = public_path($candidate);
            if (is_file($fullPath)) {
                return $fullPath;
            }
        }

        foreach (self::buildStorageCandidates($normalized, $fallbackFolders) as $candidate) {
            if ($candidate !== '' && Storage::disk('public')->exists($candidate)) {
                $fullPath = Storage::disk('public')->path($candidate);
                if (is_file($fullPath)) {
                    return $fullPath;
                }
            }
        }

        return null;
    }

    /**
     * Convert a local media file into a base64 data URI for reliable Dompdf rendering.
     */
    public static function dataUri(?string $rawPath, array $fallbackFolders = []): ?string
    {
        $path = self::localPath($rawPath, $fallbackFolders);
        if ($path === null) {
            return null;
        }

        $contents = @file_get_contents($path);
        if ($contents === false) {
            return null;
        }

        $mime = @mime_content_type($path);
        if (!$mime || $mime === 'application/octet-stream') {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'gif' => 'image/gif',
                default => 'image/jpeg',
            };
        }

        return 'data:' . $mime . ';base64,' . base64_encode($contents);
    }

    /**
     * Store an uploaded file on the public disk and mirror it into public/ for direct nginx serving.
     */
    public static function storePublicFile(UploadedFile $file, string $directory): string
    {
        $cleanDirectory = trim($directory, '/');
        $path = $file->store($cleanDirectory, 'public');

        $diskRoot = str_replace('\\', '/', Storage::disk('public')->path(''));
        if (!str_contains($diskRoot, 'framework/testing/')) {
            $publicTarget = public_path($path);
            File::ensureDirectoryExists(dirname($publicTarget));

            $storedPath = Storage::disk('public')->path($path);
            if (is_file($storedPath)) {
                File::copy($storedPath, $publicTarget);
            } else {
                File::put($publicTarget, Storage::disk('public')->get($path));
            }
        }

        return $path;
    }

    /**
     * Delete a media file from both public storage disk and mirrored public/ directories.
     */
    public static function deletePublicFile(?string $rawPath, array $fallbackFolders = []): void
    {
        $normalized = self::normalizePath($rawPath);
        if ($normalized === null || self::isExternalOrDataUrl($normalized) || str_contains($normalized, '..')) {
            return;
        }

        $storageCandidates = self::buildStorageCandidates($normalized, $fallbackFolders);
        foreach ($storageCandidates as $candidate) {
            if ($candidate !== '' && Storage::disk('public')->exists($candidate)) {
                Storage::disk('public')->delete($candidate);
            }
        }

        $diskRoot = str_replace('\\', '/', Storage::disk('public')->path(''));
        if (str_contains($diskRoot, 'framework/testing/')) {
            return;
        }

        $publicCandidates = [$normalized];
        if (!str_contains($normalized, '/')) {
            foreach ($fallbackFolders as $folder) {
                $cleanFolder = trim(str_replace('\\', '/', (string) $folder), '/');
                if ($cleanFolder !== '') {
                    $publicCandidates[] = $cleanFolder . '/' . $normalized;
                }
            }
        }

        foreach (array_unique(array_filter($publicCandidates)) as $candidate) {
            if (str_starts_with(strtolower($candidate), 'storage/')) {
                continue;
            }
            $fullPath = public_path($candidate);
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    private static function normalizePath(?string $rawPath): ?string
    {
        if ($rawPath === null) {
            return null;
        }

        $trimmed = trim($rawPath);
        if ($trimmed === '' || preg_match('/^-+$/', $trimmed)) {
            return null;
        }

        $lower = strtolower($trimmed);
        if (str_contains($lower, 'placehold.co') || str_contains($lower, 'via.placeholder.com')) {
            return null;
        }

        if (self::isExternalOrDataUrl($trimmed)) {
            return $trimmed;
        }

        $slashed = ltrim(str_replace('\\', '/', $trimmed), '/');
        $withoutPublic = preg_replace('#^public/#i', '', $slashed) ?? $slashed;
        $withoutStorage = preg_replace('#^storage/#i', '', $withoutPublic) ?? $withoutPublic;
        $cleaned = ltrim($withoutStorage, '/');

        return $cleaned !== '' ? $cleaned : null;
    }

    private static function isExternalOrDataUrl(string $value): bool
    {
        return str_starts_with($value, 'http://')
            || str_starts_with($value, 'https://')
            || str_starts_with($value, 'data:');
    }

    /**
     * @return array<int, string>
     */
    private static function buildCandidates(string $normalized, array $fallbackFolders): array
    {
        $candidates = [$normalized];

        if (str_starts_with($normalized, 'images/logos/')) {
            $candidates[] = 'images/Logos/' . substr($normalized, strlen('images/logos/'));
        } elseif (str_starts_with($normalized, 'images/Logos/')) {
            $candidates[] = 'images/logos/' . substr($normalized, strlen('images/Logos/'));
        }

        if (str_starts_with($normalized, 'images/images/')) {
            $candidates[] = 'images/Images/' . substr($normalized, strlen('images/images/'));
        } elseif (str_starts_with($normalized, 'images/Images/')) {
            $candidates[] = 'images/images/' . substr($normalized, strlen('images/Images/'));
        }

        $basename = basename($normalized);
        $folders = array_merge($fallbackFolders, self::DEFAULT_FALLBACK_FOLDERS);

        foreach ($folders as $folder) {
            $cleanFolder = trim(str_replace('\\', '/', (string) $folder), '/');
            $candidates[] = $cleanFolder !== '' ? $cleanFolder . '/' . $basename : $basename;
        }

        return array_values(array_unique(array_filter($candidates, fn (string $c) => $c !== '')));
    }

    /**
     * @return array<int, string>
     */
    private static function buildStorageCandidates(string $normalized, array $fallbackFolders): array
    {
        $candidates = [$normalized];
        $basename = basename($normalized);

        foreach ($fallbackFolders as $folder) {
            $cleanFolder = trim(str_replace('\\', '/', (string) $folder), '/');
            if ($cleanFolder !== '') {
                $candidates[] = $cleanFolder . '/' . $basename;
            }
        }

        return array_values(array_unique(array_filter($candidates, fn (string $c) => $c !== '')));
    }
}
