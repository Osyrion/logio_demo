################################################################################
# Base — shared extensions
################################################################################
FROM php:8.4-fpm AS base

RUN apt-get update && apt-get install -y --no-install-recommends \
        git curl zip unzip libzip-dev libicu-dev \
    && docker-php-ext-install \
        pdo_mysql \
        zip \
        intl \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

################################################################################
# Development — composer install with dev deps, source mounted as volume
################################################################################
FROM base AS development

RUN pecl install xdebug && docker-php-ext-enable xdebug

COPY docker/php/php-dev.ini /usr/local/etc/php/conf.d/99-dev.ini

CMD ["php-fpm"]

################################################################################
# Production — code baked in, no dev deps, optimised autoloader
################################################################################
FROM base AS production

COPY . .

RUN composer install \
        --no-interaction \
        --no-dev \
        --optimize-autoloader \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache \
    && chown -R www-data:www-data storage bootstrap/cache

CMD ["php-fpm"]
