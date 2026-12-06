#!/bin/bash

set -e

# Copy files to /var/www/html directory everywhere except in local
# If you're using mounted volumes in production, this will ensure your setup has the most recent files after deployment
if [ "${APP_ENV}" != "local" ]; then
    cp -R /var/www/data/* /var/www/html/handesk/
fi

# Install dependencies on a clean checkout
if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist
fi

# Clear cached configuration
php artisan config:clear

# Wait for database to be up and running
until nc -z "${DB_HOST}" "${DB_PORT:-3306}"; do sleep 1; echo "Waiting for DB to come up..."; done

# Run migrations and the idempotent seed
php artisan migrate --seed --force

# Ensure Laravel writable directories exist and are writable by php-fpm (www-data)
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
if [ "${APP_ENV}" = "local" ]; then
    chmod -R a+rwX storage bootstrap/cache || true
else
    chown -R www-data:www-data storage bootstrap/cache || true
    chmod -R ug+rwX storage bootstrap/cache || true
fi

exec php-fpm
