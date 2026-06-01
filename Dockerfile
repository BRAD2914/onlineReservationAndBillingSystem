FROM php:8.2-cli

ENV DEBIAN_FRONTEND=noninteractive

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    curl zip unzip git nodejs npm \
    libpng-dev libxml2-dev libzip-dev libcurl4-openssl-dev \
    libonig-dev libicu-dev libpq-dev \
    && docker-php-ext-install \
        pdo_mysql pdo_pgsql mbstring xml curl zip gd intl bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

# Install PHP and JS dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm ci && npm run build

# DO NOT cache config at build time — env vars aren't available yet
# Only cache views and routes (no env dependency)
RUN php artisan view:cache || true
RUN php artisan route:cache || true

# Ensure storage directories exist and are writable
RUN mkdir -p storage/app/public storage/framework/cache storage/framework/sessions \
        storage/framework/views storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

# Runtime startup: clear stale build caches, re-cache with real env, migrate, seed, serve
CMD sh -c "\
    echo '==> Clearing old caches...' && \
    php artisan config:clear && \
    php artisan route:clear && \
    echo '==> Running migrations...' && \
    php artisan migrate --force --no-interaction 2>&1 && \
    echo '==> Seeding...' && \
    php artisan db:seed --force --no-interaction 2>&1 || true && \
    echo '==> Ensuring storage directories exist...' && \
    mkdir -p /app/storage/app/public/payment_proofs /app/storage/app/public/rooms && \
    chmod -R 775 /app/storage/app/public && \
    echo '==> Linking storage...' && \
    php artisan storage:link --force 2>/dev/null || true && \
    echo '==> Starting server on port ${PORT:-10000}...' && \
    php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"
