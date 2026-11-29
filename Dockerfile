FROM dunglas/frankenphp:1-php8.5 AS php

WORKDIR /app

ENV SERVER_NAME=:80 \
    APP_NAME="PHP Gallery" \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/app/storage/database/database.sqlite \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_sqlite mbstring zip

RUN printf '%s\n' \
    'upload_max_filesize=2M' \
    'post_max_size=24M' \
    'max_file_uploads=20' \
    > "$PHP_INI_DIR/conf.d/uploads.ini"

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

COPY . .

RUN mkdir -p \
        bootstrap/cache \
        storage/app/private storage/app/public \
        storage/framework/cache/data storage/framework/sessions storage/framework/views \
        storage/logs \
    && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

FROM node:24-bookworm-slim AS assets

WORKDIR /app

COPY --from=php /app /app

RUN npm ci && npm run build

FROM php AS runtime

COPY --from=assets /app/public/build /app/public/build

COPY --chmod=755 docker/start.sh /usr/local/bin/gallery-start

ENTRYPOINT ["/usr/local/bin/gallery-start"]

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile", "--adapter", "caddyfile"]
