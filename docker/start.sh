#!/bin/sh
set -eu

php /app/docker/setup.php

ln -sfn /app/storage/app/private/installation.env /app/.env

mkdir -p /app/storage/database
touch "$DB_DATABASE"

php artisan config:clear
php artisan migrate --force

exec "$@"
