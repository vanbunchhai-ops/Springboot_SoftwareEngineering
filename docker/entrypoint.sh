#!/bin/bash
set -e

echo "Waiting for MySQL..."
until php -r "new PDO('mysql:host=${DB_HOST:-mysql};port=${DB_PORT:-3306}', '${DB_USERNAME:-kingdom_user}', '${DB_PASSWORD:-kingdom_secret}');" 2>/dev/null; do
  sleep 2
done

php artisan migrate --force

if [ "${RUN_SEEDER:-true}" = "true" ]; then
  php artisan db:seed --force 2>/dev/null || true
fi

exec "$@"