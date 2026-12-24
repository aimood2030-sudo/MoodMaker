#!/usr/bin/env bash
# Build a deployment package containing only the maintained application files.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
UPLOAD_DIR="$ROOT/upload_package"
cd "$ROOT"

rm -rf -- "$UPLOAD_DIR"
mkdir -p "$UPLOAD_DIR/data" "$UPLOAD_DIR/Users" "$UPLOAD_DIR/armof"

files=(
    config.php
    database.php
    telegram_api.php
    chat_handler.php
    moods_handler.php
    utils.php
    security.php
    index.php
    .env.example
)

for file in "${files[@]}"; do
    if [[ ! -f "$file" ]]; then
        echo "Missing required file: $file" >&2
        exit 1
    fi
    cp -- "$file" "$UPLOAD_DIR/"
done

# .env is intentionally never copied. Create it on the server from .env.example.
if command -v zip >/dev/null 2>&1; then
    (cd "$ROOT" && zip -qr upload_package.zip upload_package)
    echo "Created $ROOT/upload_package.zip"
else
    echo "Package directory created at $UPLOAD_DIR (zip is not installed)."
fi

echo "Deployment package contains no .env file and no legacy mood files."
