#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY não definida. Rode ./docker/setup.sh antes de subir os containers." >&2
    exit 1
fi

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
