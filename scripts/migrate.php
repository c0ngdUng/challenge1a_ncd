<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require_once __DIR__ . '/../app/bootstrap.php';

function migrate_database(): void
{
    if (!one("SHOW COLUMNS FROM users LIKE 'auth_version'")) {
        try {
            query('ALTER TABLE users ADD COLUMN auth_version INT UNSIGNED NOT NULL DEFAULT 1');
        } catch (PDOException $error) {
            // A second startup process may have added this same column first.
            if ((int) ($error->errorInfo[1] ?? 0) !== 1060) {
                throw $error;
            }
        }
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    migrate_database();
    echo "Database migrations are up to date.\n";
}
