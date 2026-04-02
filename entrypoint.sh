#!/bin/sh

set -e

cd /var/www

# Установка зависимостей
if [ ! -d "vendor" ]; then
    echo "Installing composer dependencies..."
    composer install --prefer-dist
fi

# Создание .env
if [ ! -f ".env" ]; then
    echo "Creating .env file..."
    cp .env.example .env
fi

# Генерация ключа (если нет)
if ! grep -q "APP_KEY=base64" .env; then
    echo "Generating app key..."
    php artisan key:generate
fi

# Symlink storage
if [ ! -L "public/storage" ]; then
    echo "Linking storage..."
    php artisan storage:link || true
fi

# Ждём базу
until mysql -hmysql -uautoparts_user -psecret --ssl=0 -e "SELECT 1" > /dev/null 2>&1; do
    echo "Waiting for database..."
    sleep 3
done

# Миграции
php artisan migrate --force || true
php artisan db:seed || true

# Права
chmod -R 777 storage bootstrap/cache || true

# Запуск php-fpm
exec "$@"
