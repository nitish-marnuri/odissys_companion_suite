#!/usr/bin/env bash

# Jenkins build script. Do not run this file on the VM.
# The file's contents should be copied into a Jenkins Shell build step.
# Author: Connor Brock. 01-08-2025

set -e

echo "-------------------"
echo "Checking if frontend directory was edited.."
echo "-------------------"

CHANGED_FILES=$(git diff --name-only HEAD~1 HEAD 2>/dev/null || echo "")

echo "Changed files: $CHANGED_FILES"
if ! echo "$CHANGED_FILES" | grep "dashboard/" >/dev/null; then
  echo "No React frontend files changed. Build skipped successfully."
  exit 0
fi

echo "-----------------------"
echo "Installing npm requirements"
echo "-----------------------"

npm cache clean --force
npm ci

echo "-----------------------"
echo "Building npm server..."
echo "-----------------------"

npm run lint

echo "-----------------------------"
echo "Checks Passed!"
echo "-----------------------------"
