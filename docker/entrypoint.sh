#!/bin/sh
set -e

# Tunggu MySQL siap
until php artisan db:show 2>/dev/null; do
  echo "Menunggu MySQL..."
  sleep 2
done

# Migrasi & key generate jika perlu
php artisan config:cache --no-interaction || true
php artisan key:generate --force --no-interaction || true
php artisan migrate --force --no-interaction || true

exec "$@"
