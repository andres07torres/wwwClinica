# syntax=docker/dockerfile:1

FROM php:8.4-cli-alpine AS composer_builder

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN install-php-extensions intl pdo_mysql zip

WORKDIR /var/www/html

COPY composer.json composer.lock symfony.lock ./

RUN composer install \
    --no-dev \
    --no-scripts \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

FROM node:22-alpine AS assets_builder

WORKDIR /var/www/html

COPY package.json package-lock.json vite.config.js ./
COPY assets ./assets
COPY --from=composer_builder /var/www/html/vendor/symfony/ux-turbo ./vendor/symfony/ux-turbo

RUN npm ci && npm run build

FROM php:8.4-fpm-alpine AS app_php

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN install-php-extensions \
    intl \
    pdo_mysql \
    zip \
    opcache \
    apcu

WORKDIR /var/www/html

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-app.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/99-opcache.ini
COPY docker/php/docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/docker-entrypoint && chmod +x /usr/local/bin/docker-entrypoint

COPY composer.json composer.lock symfony.lock .env ./
COPY bin ./bin
COPY config ./config
COPY public ./public
COPY src ./src
COPY templates ./templates
COPY translations ./translations

COPY --from=composer_builder /var/www/html/vendor ./vendor
COPY --from=assets_builder /var/www/html/public/build ./public/build
COPY --from=assets_builder /var/www/html/public/build /var/www/public_build

RUN chown -R www-data:www-data /var/www/html/var 2>/dev/null || true

ENTRYPOINT ["docker-entrypoint"]
CMD ["php-fpm"]
