#!/bin/sh

if [ ! -d "vendor" ]; then
    composer install --no-interaction --optimize-autoloader
fi

if [ ! -d "node_modules" ]; then
    npm install
fi

npm run build

if [ ! -f ".env" ]; then
    cp .env.example .env
    php artisan key:generate
fi

chown -R www-data:www-data /var/www/laravel/storage /var/www/laravel/bootstrap/cache

php-fpm
