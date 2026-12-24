# File guide

All maintained PHP files are at the repository root.

## Runtime files

- **`config.php`** — loads `.env` or server environment variables, defines settings, configures logging and security headers. It is tracked because it contains code, not secrets.
- **`database.php`** — lazy mysqli singleton. Use `query($sql, $params)`, `fetchOne`, `fetchAll`, `insert`, `update`, and `delete`. SQL values use `?` placeholders.
- **`telegram_api.php`** — `TelegramBot` API client. `call()` returns the Telegram result or `null`; tokens are never logged.
- **`chat_handler.php`** — parses messages and callback queries, handles commands, escapes user text, and uses HTTPS for page images.
- **`moods_handler.php`** — mood messages and callback handling.
- **`utils.php`** — text, validation, file, and keyboard helpers. It loads `security.php` for CSRF helpers.
- **`security.php`** — HTML/JSON escaping, CSRF, path/upload validation, and login-attempt helpers.
- **`index.php`** — POST-only webhook endpoint. It requires `WEBHOOK_SECRET` in `X-Telegram-Bot-Api-Secret-Token`.

## Configuration and data

- **`.env.example`** — safe template; copy to `.env` and fill in real values locally.
- **`.env`** — ignored secrets file; never commit it.
- **`data/`**, **`Users/`**, **`settings`**, and **`free.txt`** — runtime data, ignored and excluded from deployment packages.

## Diagnostics

```bash
php check_env.php   # reports missing settings without displaying values
php test.php        # loads classes without external requests
php test.php --live # optional real DB and Telegram checks
```

Both diagnostic scripts return 404 to web requests; use CLI instead of opening them in a browser.

## Legacy files

The old `mood*.php`, admin, and Telegram entry points are not used by `index.php` and are excluded from `upload_package/`. Keep a backup before deleting them; do not expose them publicly.
