<?php

namespace App\Http\Controllers;

use App\Support\SecureFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SecureFileController extends Controller
{
    /** Roles allowed to open each folder (admin and superadmin can open everything). */
    private const ACCESS = [
        'id_attachments' => ['yearbook_team', 'admin', 'superadmin'],
        'albums'         => ['content_team', 'content_admin', 'creative_team', 'creative_admin', 'admin', 'superadmin'],
        'reference'      => ['content_team', 'content_admin', 'creative_team', 'creative_admin', 'admin', 'superadmin'],
    ];

    public function show(Request $request, string $folder, string $filename)
    {
        abort_unless(in_array($folder, SecureFile::FOLDERS, true), 404);

        // No path tricks: the name must be a plain file name
        abort_if($filename !== basename($filename) || str_contains($filename, '..') || str_contains($filename, "\0"), 404);

        abort_unless(
            in_array($request->user()->user_type, self::ACCESS[$folder], true),
            403,
            'You do not have permission to open this file.'
        );

        $headers = ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=0, must-revalidate'];

        $private = 'request-files/'.$folder.'/'.$filename;
        if (Storage::disk('local')->exists($private)) {
            return Storage::disk('local')->response($private, null, $headers);
        }

        // Old files that have not been moved yet (php artisan uploads:secure moves them)
        $legacy = SecureFile::legacyPath($folder, $filename);
        if ($legacy && is_file($legacy)) {
            return response()->file($legacy, $headers);
        }

        abort(404);
    }
}
