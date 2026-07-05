#!/bin/bash
set -euo pipefail

# Toko POS deploy script
APP_DIR=/var/www/toko-pos
BRANCH=${1:-main}

echo "=== Deploying Toko POS ($BRANCH) ==="

cd "$APP_DIR"

# Pull latest
git fetch origin
git checkout "$BRANCH"
git pull origin "$BRANCH"

# Backend
composer install --no-interaction --no-dev --optimize-autoloader
php artisan migrate --force
php artisan permission:cache-reset

# Frontend
npm ci --no-audit
npm run build

# Restart queue
php artisan horizon:terminate
php artisan queue:restart

# Optimize
php artisan optimize
php artisan view:cache
php artisan event:cache

echo "=== Deploy complete ==="
