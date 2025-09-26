#!/usr/bin/env bash
set -e

echo '----------------------'
echo 'Waiting for database...'
echo '----------------------'
while ! nc -z laravel_db 3306; do
    sleep 0.1
done

echo '----------------------------------------'
echo 'Composer install and key generation.....'
echo '----------------------------------------'
composer install
php artisan key:generate

echo '----------------------'
echo 'Migrating DB.....'
echo '----------------------'
php artisan migrate
php artisan db:seed

echo '----------------------'
echo 'Creating Admin User...'
echo '----------------------'
php artisan gk:seed-test --email="admin@admin.org" --password="rootroot" --school="Test School"
php artisan user:make-gatekeeper admin@admin.org 1

echo '----------------------'
echo 'Serving.....'
echo '----------------------'
php artisan serve --host=0.0.0.0 --port=80
