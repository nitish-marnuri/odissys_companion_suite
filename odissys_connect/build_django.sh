#!/usr/bin/env bash

# Jenkins Django build script. Do not run this file on the VM or localhost.
# The file's contents should be copied into a Jenkins pipeline.
# Author: Connor Brock. 01-08-2025

set -e

echo "-------------------"
echo "Checking if backend directory was edited.."
echo "-------------------"

CHANGED_FILES=$(git diff --name-only HEAD~1 HEAD 2>/dev/null || echo "")

echo "Changed files: $CHANGED_FILES"
if ! echo "$CHANGED_FILES" | grep "odissys_connect/" >/dev/null; then
  echo "No Django backend files changed. Build skipped successfully."
  exit 0
fi

echo "-------------------"
echo "Checking venv existance"
echo "-------------------"

if [[ -d .venv ]]; then
  rm -rf .venv
  echo "Found virtual env directory and removed it."
fi

echo "-------------------"
echo "Creating venv"
echo "-------------------"

export DB_NAME=odissys_connect_test

echo "-------------------"
echo "Creating venv"
echo "-------------------"

python3.12 -m venv .venv

source .venv/bin/activate

echo "-----------------------"
echo "Installing requirements"
echo "-----------------------"

pip install -r requirements.txt

echo "-----------------------"
echo "Sleeping..zzzz...."
echo "-----------------------"

sleep 10

echo "-------------------"
echo "Migrating to DB"
echo "-------------------"

python manage.py migrate

echo "-------------------"
echo "Starting Django app"
echo "-------------------"

python manage.py runserver 0.0.0.0:8000 &
PID=$!
sleep 5

echo "-----------------------------"
echo "Checks Passed! Cleaning up..."
echo "-----------------------------"

kill $PID
wait $PID 2>/dev/null || true
