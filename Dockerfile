FROM php:8.4-cli

# Install system dependencies, SQLite, GD, Zip, and Node.js 22
RUN apt-get update && apt-get install -y \
    git unzip curl libpng-dev libjpeg-dev libfreetype6-dev libzip-dev libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo_sqlite zip \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci \
    && npm run build \
    && rm -rf node_modules

RUN cp -n .env.example .env || true \
    && mkdir -p database storage/app/public/memorials storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

CMD sh -c "php artisan key:generate --force --no-interaction && php artisan migrate --force --no-interaction && php artisan db:seed --force --no-interaction && php artisan storage:link --force --no-interaction && php artisan serve --host=0.0.0.0 --port=\${PORT:-10000}"
