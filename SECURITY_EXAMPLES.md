# Safe security examples

## Load configuration

```php
require_once __DIR__ . '/config.php';

// Values come from the server environment or the ignored .env file.
$tokenConfigured = TELEGRAM_BOT_TOKEN !== '';
$webhookConfigured = WEBHOOK_SECRET !== '';
```

Do not print either value. `check_env.php` reports presence without displaying secrets.

## Prepared query

```php
require_once __DIR__ . '/database.php';

$userId = filter_var($inputUserId, FILTER_VALIDATE_INT);
if ($userId === false) {
    // Reject invalid input.
}

$user = db()->fetchOne(
    'SELECT * FROM users WHERE user_id = ?',
    [$userId]
);
```

## Validate and escape Telegram text

```php
require_once __DIR__ . '/utils.php';

$safeText = htmlspecialchars($userText, ENT_QUOTES, 'UTF-8');
$telegram->sendMessage($chatId, $safeText);
```

## Check a webhook secret

```php
$provided = $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '';
$valid = $provided !== '' && hash_equals(WEBHOOK_SECRET, $provided);
```

Do not accept the bot token from `$_GET['tok']` as a replacement for this check.

## Validate a path

```php
require_once __DIR__ . '/security.php';

$allowed = validateFilePath($requestedPath, __DIR__ . '/data');
```

The helper uses `realpath()` and checks the directory boundary, rather than using a simple string prefix.
