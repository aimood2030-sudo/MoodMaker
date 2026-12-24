#!/usr/bin/env bash
# Prepare a local deployment without writing secrets into the repository.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT"

if [[ ! -f .env ]]; then
    cp .env.example .env
    echo "Created .env from .env.example. Fill in your credentials now."
else
    echo "Keeping the existing .env file."
fi
chmod 600 .env

mkdir -p data Users armof
chmod 750 data Users armof

if command -v php >/dev/null 2>&1; then
    for file in config.php database.php telegram_api.php chat_handler.php moods_handler.php utils.php security.php index.php; do
        php -l "$file"
    done
else
    echo "PHP CLI is not installed; skipped php -l checks."
fi

cat <<'EOF'

Next steps:
1. Fill .env with your own database and Telegram values.
2. Generate a long random WEBHOOK_SECRET and keep it in .env.
3. Set the Telegram webhook with that value as secret_token.
4. Test with: php test.php
EOF
