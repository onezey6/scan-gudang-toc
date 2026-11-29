#!/bin/bash
set -e

cat <<'EOF' > /usr/local/bin/logistik-auto-update.sh
#!/bin/bash
set -e

APP_DIR="/var/www/logistik"
LOCK_FILE="/var/lock/logistik-auto-update.lock"

exec 200>"$LOCK_FILE"
flock -n 200 || exit 0

cd "$APP_DIR"
git fetch origin main --quiet

LOCAL_HASH=$(git rev-parse HEAD)
REMOTE_HASH=$(git rev-parse origin/main)

if [ "$LOCAL_HASH" = "$REMOTE_HASH" ]; then
    exit 0
fi

echo "=========================================="
echo "[$(date '+%Y-%m-%d %H:%M:%S')] Update baru ditemukan: $LOCAL_HASH -> $REMOTE_HASH"

CHANGED_FILES=$(git diff --name-only "$LOCAL_HASH" "$REMOTE_HASH")
git reset --hard origin/main

if echo "$CHANGED_FILES" | grep -qE '^composer\.(json|lock)$'; then
    echo "Menjalankan composer install..."
    export COMPOSER_ALLOW_SUPERUSER=1
    composer install --no-dev --optimize-autoloader --no-interaction
fi

if echo "$CHANGED_FILES" | grep -qE '^wa-bot/package(-lock)?\.json$'; then
    echo "Memperbarui dependensi Bot WA..."
    cd "$APP_DIR/wa-bot"
    npm install --omit=dev --no-audit --no-fund
    chown -R www-data:www-data "$APP_DIR/wa-bot"
    cd "$APP_DIR"
fi

echo "Menjalankan migrasi & refresh cache Laravel..."
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"
chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

systemctl restart php8.4-fpm
systemctl restart logistik-telegram-bot || true

if echo "$CHANGED_FILES" | grep -q '^wa-bot/'; then
    echo "Me-restart service Bot WA..."
    systemctl restart logistik-wa-bot || true
fi

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Auto-update selesai!"
EOF

chmod +x /usr/local/bin/logistik-auto-update.sh

cat <<'EOF' > /etc/cron.d/logistik-auto-update
SHELL=/bin/bash
PATH=/usr/local/sbin:/usr/local/bin:/sbin:/bin:/usr/sbin:/usr/bin
* * * * * root /usr/local/bin/logistik-auto-update.sh >> /var/log/logistik-auto-update.log 2>&1
EOF

chmod 644 /etc/cron.d/logistik-auto-update
/usr/local/bin/logistik-auto-update.sh

echo "=== AUTO-SYNC PROXMOX BERHASIL DIPASANG (CEK TIAP 1 MENIT) ==="
