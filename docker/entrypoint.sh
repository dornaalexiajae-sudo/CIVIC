#!/bin/sh
# Container start-up: render the nginx config, warm Laravel's caches, optionally migrate, then hand
# over to supervisord (nginx + php-fpm + queue worker + scheduler).
set -e

cd /var/www/html

# Only substitute ${PORT}; nginx's own $variables must stay untouched.
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY is not set. Run 'php artisan key:generate --show' and add it to the service's environment." >&2
    exit 1
fi

# Runs as root before the worker starts; chown so www-data can still write logs and caches.
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

chown -R www-data:www-data storage bootstrap/cache

exec /usr/bin/supervisord -c /etc/supervisord.conf
