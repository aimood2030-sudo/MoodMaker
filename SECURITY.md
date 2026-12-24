# Security notes

## Credentials

- `.env`, `settings`, `free.txt`, `data/`, and `Users/` are ignored and must not be committed.
- `.env.example` contains empty placeholders, not working credentials.
- Bot tokens and database passwords that appeared in previous commits must be rotated. Removing them from the current tree does not erase Git history.

## Webhook

- Set a long random `WEBHOOK_SECRET` and configure it as Telegram's `secret_token`.
- `index.php` accepts the secret only in `X-Telegram-Bot-Api-Secret-Token`, compares it with `hash_equals`, and rejects query-string bot-token authentication.
- Never log API URLs because they contain bot tokens.

## Code

- Database values use prepared statements; table/column identifiers are allow-listed or validated.
- User text is HTML-escaped before being placed in Telegram HTML messages.
- Quran page images use HTTPS.
- Routine updates go to the optional info log, not the error log, and message contents are not logged.
- Upload/path helpers use real paths and strict validation.

## Legacy code

Legacy PHP entry points remain for reference, are blocked by `legacy_guard.php` over HTTP, and are excluded from the deployment package. Back them up before deletion.
