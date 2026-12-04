
FROM php:8.4-apache AS backend

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libxml2-dev \
    libonig-dev \
    libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" \
    bcmath \
    intl \
    zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN php -m | grep -Ei 'sqlite|pdo|bcmath|intl|zip'

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY MedLine/ .

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist

FROM node:22-alpine AS frontend

WORKDIR /app

COPY MedLine/package.json ./

RUN npm install

COPY MedLine/ ./

COPY --from=backend /var/www/html/vendor ./vendor

RUN npm run build

FROM backend AS production

RUN a2enmod rewrite headers \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' \
    /etc/apache2/apache2.conf

COPY --from=frontend /app/public/build ./public/build

RUN mkdir -p \
    database \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views/livewire/views \
    storage/logs \
    bootstrap/cache \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 80

CMD ["sh", "-c", "\
    mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views/livewire/views storage/logs bootstrap/cache database && \
    touch database/database.sqlite && \
    chown -R www-data:www-data storage bootstrap/cache database && \
    chmod -R 775 storage bootstrap/cache database && \
    php artisan optimize:clear && \
    php artisan migrate --force && \
    php artisan db:seed --force && \
    exec apache2-foreground \
"]

FROM php:8.4-apache AS backend

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libicu-dev \
    libxml2-dev \
    libonig-dev \
    libsqlite3-dev \
    && docker-php-ext-install -j"$(nproc)" \
    bcmath \
    intl \
    zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN php -m | grep -Ei 'sqlite|pdo|bcmath|intl|zip'

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY MedLine/ .

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist

FROM node:22-alpine AS frontend

WORKDIR /app

COPY MedLine/package.json ./
RUN npm install

COPY MedLine/ ./

COPY --from=backend /var/www/html/vendor ./vendor

RUN npm run build

FROM backend AS production

RUN a2enmod rewrite headers \
    && echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' \
    /etc/apache2/apache2.conf

COPY --from=frontend /app/public/build ./public/build

RUN mkdir -p \
    database \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views/livewire/views \
    storage/logs \
    bootstrap/cache \
    && touch database/database.sqlite \
    && php artisan view:clear \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database


EXPOSE 80

CMD ["sh", "-c", "\
    set -e && \
    echo '=== Preparing Laravel ===' && \
    mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views/livewire/views storage/logs bootstrap/cache database && \
    touch database/database.sqlite && \
    chown -R www-data:www-data storage bootstrap/cache database && \
    chmod -R 775 storage bootstrap/cache database && \
    echo '=== Clearing Laravel cache ===' && \
    php artisan optimize:clear && \
    echo '=== Running migrations ===' && \
    php artisan migrate:fresh --force && \
    echo '=== Running seeders ===' && \
    php artisan db:seed --force && \
    echo '=== Starting Apache ===' && \
    exec apache2-foreground \
"]

