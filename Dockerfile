# syntax=docker/dockerfile:1
#
# CivicPatrol: one container that runs nginx + php-fpm + the queue worker + the scheduler, so it fits
# a single free-tier instance (Koyeb / Render). Not tested against a live Docker daemon here: build it
# once locally with `docker compose build` before deploying.

# --- 1. PHP dependencies ---------------------------------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative --no-scripts

# --- 2. Front-end build (Vite) ---------------------------------------------------------------------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# --- 3. Runtime ------------------------------------------------------------------------------------
FROM php:8.4-fpm-alpine AS runtime

RUN apk add --no-cache nginx supervisor gettext libpng libjpeg-turbo libwebp freetype icu-libs libzip \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS libpng-dev libjpeg-turbo-dev libwebp-dev freetype-dev icu-dev libzip-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql gd exif intl opcache pcntl bcmath zip \
    && apk del .build-deps

# Small-memory tuning: 4 PHP workers, 128M each at most, opcache on.
RUN { \
      echo 'memory_limit=128M'; \
      echo 'upload_max_filesize=12M'; \
      echo 'post_max_size=14M'; \
      echo 'opcache.enable=1'; \
      echo 'opcache.validate_timestamps=0'; \
    } > /usr/local/etc/php/conf.d/civicpatrol.ini \
 && { \
      echo '[www]'; \
      echo 'pm = ondemand'; \
      echo 'pm.max_children = 4'; \
      echo 'pm.process_idle_timeout = 20s'; \
      echo 'clear_env = no'; \
    } > /usr/local/etc/php-fpm.d/zz-civicpatrol.conf

WORKDIR /var/www/html
COPY --from=vendor /app ./
COPY --from=assets /app/public/build ./public/build
COPY docker/nginx.conf.template /etc/nginx/templates/default.conf.template
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
 && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache /run/nginx \
 && chown -R www-data:www-data storage bootstrap/cache

# Koyeb / Render pass the port to listen on in $PORT.
ENV PORT=8000
EXPOSE 8000
HEALTHCHECK --interval=30s --timeout=5s --start-period=40s CMD wget -qO- "http://127.0.0.1:${PORT}/up" >/dev/null || exit 1

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
