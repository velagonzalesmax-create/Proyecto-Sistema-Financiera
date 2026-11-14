#!/usr/bin/env bash
# exit on error
set -o errexit

composer install --no-dev --optimize-autoloader
npm install
npm run build

# Ejecutar migraciones pendientes automáticamente
php artisan migrate --force || true
