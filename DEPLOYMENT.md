# Deployment

## Local preparation

```bash
bash deploy.sh
```

The script creates `.env` only when it is missing, sets its permissions to `600`, and runs `php -l` when PHP CLI is available. It never writes credentials and never deletes files.

## Server configuration

1. Upload only the files from `upload_package/` (or deploy the maintained files listed in `README.md`).
2. Create `.env` on the server from `.env.example`; do not upload a local `.env` through Git.
3. Fill in new credentials and a random `WEBHOOK_SECRET`.
4. Set `FORCE_HTTPS=true` and `SITE_DOMAIN=your-domain.com` when HTTPS is enforced by the application.
5. Ensure `data/`, `Users/`, and `armof/` are writable by PHP but not publicly readable.
6. Run `php check_env.php` and `php test.php --live` on the server.

## Telegram webhook

Use an HTTPS URL and pass the same random value as Telegram's `secret_token`. Telegram will send it in `X-Telegram-Bot-Api-Secret-Token`; `index.php` validates it. Do not use the bot token as a query-string password.

## Package contents

`bash prepare_upload.sh` copies only the maintained runtime files. It does not copy `.env`, `settings`, `free.txt`, runtime data, or legacy `mood*.php`/admin files.
