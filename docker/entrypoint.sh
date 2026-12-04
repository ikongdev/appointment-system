#!/bin/sh
set -eu

cd /var/www/html

if [ "${1:-}" = "apache2-foreground" ]; then
    : "${APP_KEY:?Set APP_KEY in the runtime environment; never generate it on startup.}"
    export PORT="${PORT:-10000}"

    case "$PORT" in
        ''|*[!0-9]*) echo "PORT must be an integer between 1 and 65535." >&2; exit 1 ;;
    esac
    if [ "$PORT" -lt 1 ] || [ "$PORT" -gt 65535 ]; then
        echo "PORT must be an integer between 1 and 65535." >&2
        exit 1
    fi

    printf 'Listen 0.0.0.0:%s\n' "$PORT" > /etc/apache2/ports.conf
    mkdir -p storage/framework/cache/data storage/framework/sessions \
        storage/framework/views storage/logs bootstrap/cache
    php artisan config:cache --no-interaction
    chown -R www-data:www-data storage bootstrap/cache
fi

# Keep the upstream image's CLI handling and foreground signal behavior.
exec docker-php-entrypoint "$@"
