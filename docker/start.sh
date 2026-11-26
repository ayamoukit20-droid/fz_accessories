#!/bin/sh
set -e

cd /var/www/html

echo "🚀 FZ Accessories — Starting deployment..."

# Create storage symlink
php artisan storage:link --force 2>/dev/null || true

# Run database migrations (safe — only pending migrations)
echo "📦 Running migrations..."
php artisan migrate --force

# Cache config, routes, views for production performance
echo "⚡ Caching configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Laravel ready."

# Start PHP-FPM in background
php-fpm -D

# Start Nginx in foreground (keeps container alive)
echo "🌐 Starting Nginx on port 10000..."
nginx -g "daemon off;"
