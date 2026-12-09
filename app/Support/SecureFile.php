<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Uploaded request files (student IDs, album photos, reference files) are
 * kept OUTSIDE the public web folder and are only served through the logged-in
 * route "files.show" (see SecureFileController).
 *
 * Stored value in the database looks like:  request-files/albums/<uuid>-name.jpg
 * Older rows may still say  uploads/albums/<name>  or  id_attachments/<name>;
 * url() understands both.
 */
class SecureFile
{
    /** Folders under storage/app/private/request-files */
    public const FOLDERS = ['id_attachments', 'albums', 'reference'];

    private const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];

    /** Save an upload with a random, safe name. Returns the value to store in the database. */
    public static function store(UploadedFile $file, string $folder, string $label = ''): string
    {
        abort_unless(in_array($folder, self::FOLDERS, true), 500, 'Unknown upload folder.');

        // extension() comes from the file's real content, not the name the browser sent
        $extension = strtolower((string) $file->extension());
        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            abort(422, 'This file type is not allowed.');
        }

        $base = Str::slug($label !== '' ? $label : pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $name = (string) Str::uuid().($base !== '' ? '-'.Str::limit($base, 40, '') : '').'.'.$extension;

        $file->storeAs('request-files/'.$folder, $name, 'local');

        return 'request-files/'.$folder.'/'.$name;
    }

    /** Logged-in URL for a stored path (new or old format), or null if it is not one of ours. */
    public static function url(?string $stored): ?string
    {
        if (blank($stored)) {
            return null;
        }

        $parts = explode('/', str_replace('\\', '/', $stored));
        $file = array_pop($parts);
        $folder = collect(self::FOLDERS)->first(fn ($f) => in_array($f, $parts, true));

        return ($folder && $file !== '') ? route('files.show', ['folder' => $folder, 'filename' => $file]) : null;
    }

    /** Where an OLD (pre-Phase 3) file lives on disk, for the migration command and the fallback. */
    public static function legacyPath(string $folder, string $filename): ?string
    {
        return match ($folder) {
            'id_attachments' => storage_path('app/public/id_attachments/'.$filename),
            'albums'         => public_path('uploads/albums/'.$filename),
            'reference'      => public_path('uploads/reference/'.$filename),
            default          => null,
        };
    }
}
