# Best practices

## Configuration and secrets

- Keep credentials in the server environment or the ignored `.env` file.
- Use `configEnv()`/`configBoolean()` through `config.php`; do not hardcode tokens or passwords.
- Do not call `die()` from `config.php` when a token is missing. The webhook entry point returns a controlled 503 response instead.
- Rotate credentials that were previously committed; deleting them from the current tree does not rewrite Git history.

## Database

Use prepared statements with `?` placeholders:

```php
$user = db()->fetchOne(
    'SELECT * FROM users WHERE user_id = ?',
    [$userId]
);
```

Table and column names must come from trusted code. `Database::insert()`, `update()`, and `delete()` validate them and reject empty update/delete conditions.

## Telegram and input

- Escape user text with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` before using Telegram HTML.
- Validate numeric page IDs and callback data before using them.
- Use HTTPS for API and media URLs.
- Never log the Telegram API URL because it contains the bot token.

## Errors and logs

- Use `logError()` for actual failures and `logInfo()` for optional routine information.
- Do not log message contents or credentials.
- Catch `Throwable` at webhook boundaries and return a generic error to clients.

## Legacy files

Legacy entry points are blocked by `legacy_guard.php` over HTTP and excluded from deployment packages. Back them up before deleting them; do not use them as public endpoints.
