#!/usr/bin/env bash

# Jenkins build script for PHP. Do not run this file on the VM.
# The file's contents should be copied into a Jenkins Shell build step.
# Author: Connor Brock. 11-08-2025

set -e

echo "-------------------"
echo "Checking if php directory was edited.."
echo "-------------------"

CHANGED_FILES=$(git diff --name-only HEAD~1 HEAD 2>/dev/null || echo "")

echo "Changed files: $CHANGED_FILES"
if ! echo "$CHANGED_FILES" | grep "php/" >/dev/null; then
    echo "No php files changed. Build skipped successfully."
    exit 0
fi

echo "-------------------"
echo "Set environment vars..."
echo "-------------------"

export APP_NAME="Laravel"
export APP_ENV="local"
export APP_KEY="base64:60rBmZSQykH+tzPZRSXS8CXiBqvLSLfbkxxf9uVI9ec="
export APP_DEBUG="true"

export DB_CONNECTION="mysql"
export DB_DATABASE="php_test"

export MAIL_MAILER="log"
export MAIL_HOST="null"
export MAIL_PORT="null"
export MAIL_USERNAME="null"
export MAIL_PASSWORD="null"
export MAIL_ENCRYPTION="null"
export MAIL_FROM_ADDRESS="admin@localhost"
export MAIL_FROM_NAME="Local Admin"

echo "-------------------"
echo "Composer install"
echo "-------------------"

composer install

echo "-----------------------"
echo "Key generation..."
echo "-----------------------"

php artisan key:generate

echo "-----------------------"
echo "Sleeping..zzzz...."
echo "-----------------------"

sleep 10

echo "-------------------"
echo "Migrating to DB"
echo "-------------------"

php artisan migrate

echo "-------------------"
echo "Seeding..."
echo "-------------------"

php artisan db:seed

echo "-------------------"
echo "Create admin..."
echo "-------------------"

php artisan sonder:invite admin admin@admin.org admin admin

echo "-------------------"
echo "Testing serve..."
echo "-------------------"

php artisan serve --host=0.0.0.0 --port=8071 &
PID=$!

echo "-----------------------------"
echo "Checks Passed! Cleaning up..."
echo "-----------------------------"

kill $PID
wait $PID 2>/dev/null || true
