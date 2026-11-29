#!/usr/bin/env bash
set -euo pipefail

# Skrip Auto-Deploy LOGISTIK.TOC untuk VM/LXC Proxmox (Ubuntu/Debian)
# Penggunaan:
#   bash deploy-server.sh              -> langsung pull & update
#   bash deploy-server.sh --if-changed -> hanya update jika ada commit baru (untuk cron)

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

BRANCH="main"
IF_CHANGED="${1:-}"

git fetch origin "$BRANCH"

if [ "$IF_CHANGED" = "--if-changed" ]; then
    LOCAL_HASH="$(git rev-parse HEAD)"
    REMOTE_HASH="$(git rev-parse "origin/$BRANCH")"
    if [ "$LOCAL_HASH" = "$REMOTE_HASH" ]; then
        exit 0
    fi
fi

echo "==> [1/6] Menarik kode terbaru dari origin/$BRANCH..."
git pull --ff-only origin "$BRANCH"

echo "==> [2/6] Install dependency PHP (Composer)..."
if command -v composer >/dev/null 2>&1; then
    composer install --no-dev --optimize-autoloader --no-interaction
fi

echo "==> [3/6] Menjalankan migrasi database..."
php artisan migrate --force

echo "==> [4/6] Refresh cache Laravel..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> [5/6] Sinkronkan permission storage & cache..."
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

echo "==> [6/6] Restart background service jika terdaftar di systemd..."
for svc in logistik-wa-bot logistik-telegram-bot; do
    if command -v systemctl >/dev/null 2>&1 && systemctl list-unit-files | grep -q "^${svc}.service"; then
        sudo -n systemctl restart "$svc" 2>/dev/null || systemctl restart "$svc" 2>/dev/null || true
    fi
done

echo "==> Deploy selesai pada $(date '+%Y-%m-%d %H:%M:%S')"
