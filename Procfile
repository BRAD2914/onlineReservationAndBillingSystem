web: php artisan migrate --force && php artisan db:seed --force --no-interaction 2>/dev/null; php artisan storage:link && php artisan serve --host=0.0.0.0 --port=$PORT
worker: php artisan queue:work --tries=3 --timeout=60 --sleep=3 --max-jobs=500 --max-time=3600
scheduler: php artisan schedule:work
