<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}

foreach (['pdo_mysql', 'fileinfo'] as $extension) {
    if (!extension_loaded($extension)) {
        fwrite(STDERR, 'Missing required PHP extension: ' . $extension . "\n");
        exit(1);
    }
}

if (!is_dir(storage_path())) {
    mkdir(storage_path(), 0770, true);
}

db()->exec(file_get_contents(BASE_PATH . '/database/schema.sql'));
require_once __DIR__ . '/migrate.php';
migrate_database();
if (env('SEED_DEMO', 'true') === 'true' && (int) query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
    db()->exec(file_get_contents(BASE_PATH . '/database/seed.sql'));
}
if (env('SEED_DEMO', 'true') === 'true') {
    require __DIR__ . '/seed_files.php';
}
echo "Database schema and demo data are ready.\n";
