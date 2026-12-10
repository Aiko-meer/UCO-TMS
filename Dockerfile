# syntax=docker/dockerfile:1

# Laravel 12 / PHP 8.2 on Apache. Render routes traffic to $PORT, which the
# entrypoint applies before Apache starts. Pin Debian bookworm so package
# names stay stable.
FROM php:8.2-apache-bookworm

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1 \
    DEBIAN_FRONTEND=noninteractive

# Libraries for pdo_mysql, mbstring, gd (PhpSpreadsheet), intl and zip.
# pcntl is required by Laravel Reverb: its server subscribes to the
# SIGINT/SIGTERM/SIGTSTP constants, which only exist when pcntl is built.
# dom, simplexml, xml, xmlreader, xmlwriter and curl are already built into
# the official PHP image; rebuilding xmlreader there breaks because it needs
# ext/dom headers from the full source tree.
RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates git unzip libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
        libicu-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j2 \
        pdo_mysql bcmath gd intl mbstring zip opcache pcntl \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Serve /public, honour Laravel's .htaccess, and keep prefork small enough for
# a 512 MB Render instance (15 workers plus opcache stays inside the limit).
RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf \
    && sed -ri "s/AllowOverride None/AllowOverride All/g" /etc/apache2/apache2.conf \
    && sed -ri "s/MaxRequestWorkers[[:space:]]+[0-9]+/MaxRequestWorkers 15/" /etc/apache2/mods-available/mpm_prefork.conf

# Production PHP settings.
RUN { \
        echo 'memory_limit=256M'; \
        echo 'upload_max_filesize=20M'; \
        echo 'post_max_size=24M'; \
        echo 'max_execution_time=60'; \
        echo 'expose_php=Off'; \
        echo 'opcache.enable=1'; \
        echo 'opcache.memory_consumption=128'; \
        echo 'opcache.validate_timestamps=0'; \
    } > /usr/local/etc/php/conf.d/zz-production.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Dependency layer: reuse it when only application code changes.
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts --no-autoloader

COPY . .

RUN composer dump-autoload --optimize --no-dev --no-interaction --no-scripts \
    && mkdir -p storage/app/public storage/app/private \
        storage/framework/cache/data storage/framework/sessions storage/framework/views \
        storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
