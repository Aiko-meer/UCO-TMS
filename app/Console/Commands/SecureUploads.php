<?php

namespace App\Console\Commands;

use App\Support\SecureFile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * One-time move of files uploaded BEFORE Phase 3 out of the public web
 * folders and into storage/app/private/request-files.
 *
 *   php artisan uploads:secure --dry-run     (shows what would move)
 *   php artisan uploads:secure               (moves them)
 *
 * Database values do not change: the "files.show" route finds the file
 * in its new place automatically.
 */
class SecureUploads extends Command
{
    protected $signature = 'uploads:secure {--dry-run : Only list the files, do not move anything}';

    protected $description = 'Move old public uploads (student IDs, album photos, references) to private storage';

    public function handle(): int
    {
        $moved = 0;

        foreach (SecureFile::FOLDERS as $folder) {
            $legacyDir = dirname((string) SecureFile::legacyPath($folder, 'x'));

            if (! is_dir($legacyDir)) {
                continue;
            }

            foreach (File::files($legacyDir) as $file) {
                $name = $file->getFilename();
                $target = 'request-files/'.$folder.'/'.$name;

                if ($this->option('dry-run')) {
                    $this->line("Would move {$folder}/{$name}");
                    $moved++;
                    continue;
                }

                // Copy first; only delete the old file once the new copy exists
                Storage::disk('local')->put($target, File::get($file->getPathname()));

                if (Storage::disk('local')->exists($target)) {
                    File::delete($file->getPathname());
                    $moved++;
                } else {
                    $this->error("Could not copy {$folder}/{$name}; left in place.");
                }
            }
        }

        $this->info(($this->option('dry-run') ? 'Would move ' : 'Moved ').$moved.' file(s).');

        return self::SUCCESS;
    }
}
