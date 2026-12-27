#!/bin/sh
set -e

mkdir -p /var/www/html/var/cache /var/www/html/var/log /var/www/html/var/share

if [ -d /var/www/public_build ]; then
    mkdir -p /var/www/html/public/build
    rm -rf /var/www/html/public/build/*
    cp -r /var/www/public_build/. /var/www/html/public/build/
fi

chown -R www-data:www-data /var/www/html/var

php /var/www/html/bin/console assets:install /var/www/html/public --no-interaction || true
php /var/www/html/bin/console cache:clear --no-interaction

if [ -d /var/www/html/migrations ] && [ "$(ls -A /var/www/html/migrations 2>/dev/null)" ]; then
    php /var/www/html/bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration
fi

exec "$@"
