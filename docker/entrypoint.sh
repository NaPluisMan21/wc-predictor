#!/bin/sh
set -e

# Run migrations only when booting the web server
if [ "$1" = "frankenphp" ]; then
    php artisan migrate --force
    php artisan storage:link || true
fi

# Cache config + views (NOT routes: routes/web.php has a closure route, which can't be cached).
php artisan config:cache
php artisan view:cache

exec "$@"
