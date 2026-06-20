#!/bin/bash
set -euo pipefail

TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_DIR="backups"
ENCRYPTED_ARCHIVE="${BACKUP_DIR}/hussam_secure_${TIMESTAMP}.tar.gz.enc"
HASH_FILE="${ENCRYPTED_ARCHIVE}.sha256"
ANDROID_DOWNLOADS="/sdcard/Download"
MACHINE_KEY_FILE="$HOME/.hussam_machine_key.txt"

echo "========================================================"
echo "🛡️ Enterprise Backup SYSTEM (Stable Mode)"
echo "========================================================"

mkdir -p "$BACKUP_DIR"

read_pass() {
    printf "🔑 Enter Master Passphrase: " >&2
    read -r -s pass < /dev/tty
    printf "\n" >&2
    printf "%s" "$pass"
}

USER_PASS=$(read_pass)

if [ -z "${USER_PASS:-}" ]; then
    echo "❌ Empty passphrase"
    exit 1
fi

if [ ! -f "$MACHINE_KEY_FILE" ]; then
    openssl rand -base64 32 > "$MACHINE_KEY_FILE"
    chmod 600 "$MACHINE_KEY_FILE"
fi

TARGETS=""
for f in .env database lib app config routes bootstrap public resources composer.json pubspec.yaml; do
    [ -e "$f" ] && TARGETS="$TARGETS $f"
done

if [ -z "$TARGETS" ]; then
    echo "❌ No targets found"
    exit 1
fi

tar -czf "$BACKUP_DIR/archive_${TIMESTAMP}.tar.gz" $TARGETS

openssl enc -aes-256-cbc -salt -pbkdf2 \
    -pass pass:"${USER_PASS}_$(cat $MACHINE_KEY_FILE)" \
    -in "$BACKUP_DIR/archive_${TIMESTAMP}.tar.gz" \
    -out "$ENCRYPTED_ARCHIVE"

rm -f "$BACKUP_DIR/archive_${TIMESTAMP}.tar.gz"

sha256sum "$ENCRYPTED_ARCHIVE" > "$HASH_FILE"

cp "$ENCRYPTED_ARCHIVE" "$HASH_FILE" "$ANDROID_DOWNLOADS/" 2>/dev/null || true

echo "========================================================"
echo "🟢 SUCCESS"
echo "========================================================"
