#!/bin/sh
set -eu

mkdir -p "${STORAGE_PATH:-/data/storage}"
attempt=0
until php /var/www/html/scripts/setup.php; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 30 ]; then
        echo 'Database initialization failed after 30 attempts.' >&2
        exit 1
    fi
    sleep 2
done
chown -R www-data:www-data "${STORAGE_PATH:-/data/storage}"
exec apache2-foreground -f /usr/local/etc/classroom-httpd.conf
