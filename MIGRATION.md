# Migration from the legacy layout

The maintained application uses the files at the repository root:

`index.php`, `config.php`, `database.php`, `telegram_api.php`, `chat_handler.php`, `moods_handler.php`, `utils.php`, and `security.php`.

## Before migrating

1. Back up the project and database.
2. Create a new `.env` from `.env.example`; do not copy old credentials into Git.
3. Rotate any bot tokens or database passwords that were present in the old repository.
4. Create the tables documented in `README.md`.

## Bot factory and legacy files

`mood1.php`–`mood36.php`, `admin.php`, `telegram.php`, `function.php`, `connect.php`, `Run.php`, `MAKrmof.php`, and `ArMoF.php` contain the bot-factory and other legacy functionality. They are not loaded by the new `index.php`, and `prepare_upload.sh` excludes them. They have not been silently deleted because they may contain custom logic; back them up before removing them from a production server.

`legacy_guard.php` returns HTTP 404 for legacy files requested over HTTP. Do not expose them publicly; use `index.php` with a configured `WEBHOOK_SECRET` instead of the old `?tok=TOKEN__ADMIN_ID` URL format.

## Verification

```bash
php check_env.php
php test.php
php test.php --live
```

Then send `/start` to the bot and verify that Telegram receives the webhook header and that `data/errors.log` contains no routine message spam.
