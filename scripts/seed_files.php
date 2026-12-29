<?php

declare(strict_types=1);

// The answer remains solely the name of the original uploaded .txt file.
// Fixture files are copied unchanged; no answer metadata is persisted.
$source = BASE_PATH . '/database/fixtures';
foreach (['assignments', 'challenges'] as $folder) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source . '/' . $folder, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }
        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($source) + 1));
        $target = storage_path($relative);
        if (!is_file($target)) {
            if (!is_dir(dirname($target))) {
                mkdir(dirname($target), 0770, true);
            }
            copy($file->getPathname(), $target);
        }
    }
}
