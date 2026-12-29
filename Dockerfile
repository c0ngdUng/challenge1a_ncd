FROM php:8.4-apache-bookworm

RUN docker-php-ext-install pdo_mysql \
    && php -r 'exit(extension_loaded("fileinfo") ? 0 : 1);'

COPY . /var/www/html
COPY deploy/php.ini /usr/local/etc/php/conf.d/classroom.ini
COPY deploy/apache.conf /usr/local/etc/classroom-httpd.conf
COPY deploy/start.sh /usr/local/bin/classroom-start
RUN chmod +x /usr/local/bin/classroom-start \
    && apache2 -t -f /usr/local/etc/classroom-httpd.conf

ENV STORAGE_PATH=/data/storage
EXPOSE 80
CMD ["classroom-start"]
