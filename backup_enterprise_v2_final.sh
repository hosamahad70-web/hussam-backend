#!/bin/bash
set -o pipefail

TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_DIR="backups"
ENCRYPTED_ARCHIVE="${BACKUP_DIR}/hussam_secure_v2_${TIMESTAMP}.tar.gz.enc"
HASH_FILE="${ENCRYPTED_ARCHIVE}.sha256"
ANDROID_DOWNLOADS="/sdcard/Download"
MACHINE_KEY_FILE="${HOME}/.hussam_machine_key.txt"

echo "========================================================"
echo "🛡️ Enterprise DR v2 FINAL - Termux Secure Mode"
echo "========================================================"

if [ ! -f "$MACHINE_KEY_FILE" ]; then
    openssl rand -base64 32 > "$MACHINE_KEY_FILE"
    chmod 600 "$MACHINE_KEY_FILE"
fi

echo "🔑 Enter Master Passphrase:"
read -s USER_PASS
echo ""

if [ -z "$USER_PASS" ]; then
    echo "❌ Master Passphrase required"
    exit 1
fi

mkdir -p "$BACKUP_DIR"

tar --exclude="vendor" \
    --exclude="node_modules" \
    --exclude="storage/logs/*" \
    --exclude="storage/framework/cache/*" \
    --exclude="storage/framework/sessions/*" \
    --exclude="storage/framework/views/*" \
    --exclude=".git" \
    --exclude="$BACKUP_DIR" \
    -czf - \
    .env database lib app config routes bootstrap public resources composer.json pubspec.yaml 2>/dev/null | \
openssl enc -aes-256-cbc -salt -pbkdf2 \
-pass pass:"${USER_PASS}_$(cat $MACHINE_KEY_FILE)" \
-out "$ENCRYPTED_ARCHIVE"

if [ $? -ne 0 ] || [ ! -f "$ENCRYPTED_ARCHIVE" ]; then
    echo "❌ Backup pipeline failed"
    exit 1
fi

sha256sum "$ENCRYPTED_ARCHIVE" > "$HASH_FILE"

termux-setup-storage 2>/dev/null
sleep 1

if cp "$ENCRYPTED_ARCHIVE" "$HASH_FILE" "$ANDROID_DOWNLOADS/" 2>/dev/null; then
    echo "========================================================"
    echo "🟢 SUCCESS: Backup Created"
    echo "========================================================"
else
    echo "⚠️ Storage export failed"
fi
