<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    /**
     * Public URL for a file on the "public" disk.
     *
     * Locally this resolves to /storage/...; in production the same disk is
     * backed by Cloudflare R2, so the URL points at the bucket instead.
     */
    function media_url(?string $path): string
    {
        if (! $path) {
            return '';
        }

        return Storage::disk('public')->url($path);
    }
}
