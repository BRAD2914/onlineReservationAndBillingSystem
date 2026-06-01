#!/bin/sh

echo "==> Starting Casa Rafael..."
echo "==> PORT is: ${PORT:-10000}"

php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true
php artisan migrate --force || true
php artisan db:seed --force --no-interaction 2>/dev/null || true
php artisan storage:link || true

echo "==> Starting PHP server on port ${PORT:-10000}"
exec php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
