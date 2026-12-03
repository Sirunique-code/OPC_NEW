#!/usr/bin/env sh
set -e

PORT="${PORT:-80}"

if [ "$PORT" != "80" ]; then
    sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
fi

# Ensure writable runtime directories
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database
chown -R www-data:www-data storage bootstrap/cache database

# Create SQLite database file automatically if using sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    case "$DB_FILE" in
        :memory:) ;;
        *)
            mkdir -p "$(dirname "$DB_FILE")"
            touch "$DB_FILE"
            chown www-data:www-data "$DB_FILE"
            ;;
    esac
fi

if [ -z "$APP_KEY" ]; then
    echo "WARNING: APP_KEY is not set. Set APP_KEY in your environment for production." >&2
fi

if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan optimize
fi

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

exec "$@"
