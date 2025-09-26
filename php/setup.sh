#!/usr/bin/env bash

set -e

export HOST_UID=1000
export HOST_GID=1000

if ! docker network ls | grep -q laravel_network; then
    docker network create --driver bridge laravel_network
else
    echo "Network already exist, skipping..."
fi

echo '----------------------'
echo 'Starting build process'
echo '----------------------'

docker compose down
docker compose up -d

echo '----------------------------------------'
echo 'Composer install and key generation.....'
echo '----------------------------------------'

docker compose exec php composer install
docker compose exec php php artisan key:generate

echo '-----------------------------'
echo 'Sleeping before DB setup.....'
echo '-----------------------------'

sleep 20

echo '----------------------'
echo 'Migrating DB.....'
echo '----------------------'

docker compose exec php php artisan migrate
docker compose exec php php artisan db:seed

echo '----------------------'
echo 'Creating Admin User...'
echo '----------------------'

docker compose exec php php artisan sonder:invite admin admin@admin.org admin admin

echo '----------------------'
echo 'Serving.....'
echo '----------------------'

docker compose exec php php artisan serve --host=0.0.0.0 --port=80
