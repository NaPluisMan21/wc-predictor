# --- Stage 1: PHP dependencies (FrankenPHP base => correct PHP + extensions) ---
FROM dunglas/frankenphp:1-php8.4 AS vendor

# pdo_pgsql for the NAS Postgres; pcntl for graceful queue:work signal handling.
RUN install-php-extensions \
    pdo_pgsql \
    intl \
    zip \
    opcache \
    pcntl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Deps only; autoloader is dumped later once app source is present.
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev --no-interaction --prefer-dist \
    --no-autoloader --no-scripts

# --- Stage 2: build frontend assets (Vite + Tailwind v4) -> public/build ---
# app.css @imports Flux's CSS and @sources blade stubs from vendor/, so vendor must be present.
FROM node:22-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY --from=vendor /app/vendor ./vendor
COPY vite.config.js ./
COPY resources resources
RUN npm run build

# --- Stage 3: app image (extends the vendor stage to reuse extensions + composer) ---
FROM vendor AS app

WORKDIR /app

COPY . .

# Fresh storage skeleton (excluded from the build context); named volume seeds from this on first run.
# Must exist before artisan boots below, or it fails with "Please provide a valid cache path."
RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        storage/app/public \
    && chmod -R 775 storage bootstrap/cache

# Dump the optimized autoloader now that app source exists.
RUN composer install \
    --no-dev --no-interaction --prefer-dist \
    --optimize-autoloader --no-scripts \
    && php artisan package:discover --ansi

# Compiled assets from the frontend stage.
COPY --from=frontend /app/public/build ./public/build

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

# FrankenPHP serves plain HTTP here (TLS is terminated upstream by Caddy).
ENV SERVER_NAME=:8080
EXPOSE 8080

ENTRYPOINT ["entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
