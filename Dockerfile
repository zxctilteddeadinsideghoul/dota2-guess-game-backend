FROM composer:2 AS composer

FROM php:8.4-cli-alpine

WORKDIR /var/www/html

RUN apk add --no-cache \
    git \
    unzip \
    libzip-dev \
    sqlite-dev \
    oniguruma-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_sqlite mbstring dom xml xmlwriter

COPY --from=composer /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install --no-interaction --prefer-dist

RUN cp .env.example .env \
    && php artisan key:generate --force \
    && touch database/database.sqlite

EXPOSE 8000

CMD ["sh", "-c", "touch database/database.sqlite && php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=8000"]
