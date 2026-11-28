<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Downloads the current website's remote images into storage/app/public so the
 * Filament file uploaders can preview and edit them. Falls back to the remote
 * URL (which the API passes through) if the download fails or is disabled
 * with SEED_DOWNLOAD_MEDIA=false.
 */
trait SeedsMedia
{
    protected function media(?string $url, string $directory): ?string
    {
        if (blank($url) || ! config('seeding.download_media', true)) {
            return $url;
        }

        $path = $directory . '/' . substr(md5($url), 0, 16) . '.jpg';
        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            return $path;
        }

        try {
            $response = Http::timeout(20)->retry(2, 500)->get($url);
            if ($response->successful() && str_starts_with((string) $response->header('Content-Type'), 'image/')) {
                $disk->put($path, $response->body());

                return $path;
            }
        } catch (Throwable $e) {
            $this->command?->warn("  Could not download {$url}: {$e->getMessage()}");
        }

        return $url;
    }
}
