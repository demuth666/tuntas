#!/usr/bin/env sh
set -eu

cd /var/www/html

mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

if [ "$#" -gt 0 ]; then
    exec "$@"
fi

if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY is not set. Set APP_KEY in environment variables before serving traffic." >&2
fi

LISTEN_PORT="${PORT:-80}"
if [ -f /etc/nginx/conf.d/default.conf.template ]; then
    sed "s/listen 80;/listen ${LISTEN_PORT};/g" /etc/nginx/conf.d/default.conf.template > /etc/nginx/conf.d/default.conf
fi

if [ ! -L public/storage ]; then
    php artisan storage:link --no-interaction || true
fi

if [ "${SKIP_OPTIMIZE_ON_BOOT:-false}" != "true" ]; then
    php artisan config:clear --no-interaction
    php artisan config:cache --no-interaction
    php artisan route:cache --no-interaction
    php artisan view:cache --no-interaction
    php artisan event:cache --no-interaction
fi

if [ "${RUN_MIGRATIONS_ON_BOOT:-false}" = "true" ]; then
    php artisan migrate --force --no-interaction
fi

if [ "${RUN_SEED_ON_BOOT:-false}" = "true" ]; then
    php artisan db:seed --force --no-interaction
fi

php-fpm -D -g /var/run/php-fpm.pid

cleanup() {
    if [ -f /var/run/php-fpm.pid ]; then
        kill -TERM "$(cat /var/run/php-fpm.pid)" 2>/dev/null || true
    fi
}

trap cleanup INT TERM

exec nginx -g 'daemon off;'
