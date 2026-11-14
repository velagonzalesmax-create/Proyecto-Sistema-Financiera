#!/bin/bash
set -e

# Ejecutar migraciones pendientes automáticamente en Render
echo "Ejecutando migraciones en base de datos..."
php artisan migrate --force || echo "Aviso: Migración omitida o base de datos no disponible temporalmente."

# Arrancar Apache directamente para asegurar que Render se ponga en Live
exec apache2-foreground
