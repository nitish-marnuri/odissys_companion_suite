#!/usr/bin/env bash
set -e

echo '----------------------'
echo 'Waiting for database...'
echo '----------------------'
# wait for database to be ready
while ! nc -z django_db 3306; do
  sleep 0.1
done

echo '----------------------'
echo 'Migrating DB.....'
echo '----------------------'
python manage.py migrate

echo '----------------------'
echo 'Serving.....'
echo '----------------------'
python manage.py runserver 0.0.0.0:8000
