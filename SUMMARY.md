# Project summary

MoodMaker is a Telegram Quran bot with a maintained root-level PHP structure.

## Start here

1. Read `README.md`.
2. Copy `.env.example` to `.env` and fill in your own values.
3. Create the database tables shown in `README.md`.
4. Run `php check_env.php` and `php test.php`.
5. Configure an HTTPS webhook with `secret_token=WEBHOOK_SECRET`.

## Main files

`index.php` is the webhook entry point. `config.php`, `database.php`, `telegram_api.php`, `chat_handler.php`, `moods_handler.php`, `utils.php`, and `security.php` provide the application.

## Security essentials

- Never commit `.env` or runtime data.
- Rotate old credentials exposed in Git history.
- Do not use `?tok=BOT_TOKEN__ADMIN_ID`; use Telegram's secret header.
- Keep routine messages out of `errors.log`.
- Use `prepare_upload.sh` to exclude legacy files and secrets from deployment.

Legacy mood/admin files remain only for reference and are not part of the maintained webhook flow.
