#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Render/Koyeb dynamic PORT
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite database file exists if DB_CONNECTION=sqlite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "${DB_PATH}" ]; then
        mkdir -p "$(dirname "${DB_PATH}")"
        touch "${DB_PATH}"
        if [ "$(id -u)" = "0" ]; then
            chown www-data:www-data "${DB_PATH}"
        fi
    fi
fi

# Run database migrations
php artisan migrate --force

# Seed initial dataset only if foods table is empty
FOOD_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try {
    echo \App\Models\Food::count();
} catch (\Throwable \$e) {
    echo '0';
}
")

if [ "${FOOD_COUNT:-0}" = "0" ]; then
    php artisan db:seed --force
fi

# Create storage symlink and cache config/routes/views
php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
