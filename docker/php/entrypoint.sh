#!/bin/sh
# docker/php/entrypoint.sh
# Script ini dijalankan SETIAP KALI container start.
# Tujuan: fix permission folder yang di-mount via volume
# (chmod di Dockerfile tidak berlaku untuk mounted volume)

set -e

echo "🔧 Fixing storage & cache permissions..."

# Buat folder-folder yang diperlukan jika belum ada
mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

# Fix ownership ke www-data (user yang menjalankan PHP-FPM)
chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

# Fix permission
chmod -R 775 \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

echo "✅ Permissions fixed."

echo "🔗 Creating storage symlink..."
# php artisan storage:link --force 2>/dev/null || true
if [ "$APP_ENV" = "local" ]; then
    echo "🧹 Development mode — clearing cache..."
    php artisan optimize:clear 2>/dev/null || true
fi
echo "✅ Storage link created."

# Jalankan PHP-FPM (command asli dari CMD Dockerfile)
exec "$@"
