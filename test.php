<?php
/**
 * CLI smoke test. Live network/database checks require the --live flag.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/telegram_api.php';
require_once __DIR__ . '/chat_handler.php';
require_once __DIR__ . '/utils.php';

$live = in_array('--live', $argv, true);

echo "MoodMaker smoke test\n";
echo "====================\n";
echo 'PHP version: ' . PHP_VERSION . "\n";
echo 'mysqli extension: ' . (extension_loaded('mysqli') ? 'loaded' : 'missing') . "\n";
echo 'Bot token configured: ' . (TELEGRAM_BOT_TOKEN !== '' || TELEGRAM_BOT_TOKEN_BACKUP !== '' ? 'yes' : 'no') . "\n";
echo 'Webhook secret configured: ' . (WEBHOOK_SECRET !== '' ? 'yes' : 'no') . "\n";

if (!$live) {
    echo "Configuration classes loaded. Run 'php test.php --live' for external checks.\n";
    exit(0);
}

$failed = false;

try {
    $db = Database::getInstance();
    $stmt = $db->query('SELECT 1');
    if ($stmt === false) {
        throw new RuntimeException('Database query failed');
    }
    mysqli_stmt_close($stmt);
    echo "[ok] Database connection\n";
} catch (Throwable $e) {
    $failed = true;
    echo '[failed] Database connection (' . get_class($e) . ")\n";
}

try {
    $telegram = new TelegramBot();
    $bot = $telegram->getMe();
    if (!is_object($bot) || empty($bot->id)) {
        throw new RuntimeException($telegram->getLastError() ?: 'Telegram getMe failed');
    }
    echo "[ok] Telegram API\n";
} catch (Throwable $e) {
    $failed = true;
    echo '[failed] Telegram API (' . get_class($e) . ")\n";
}

exit($failed ? 1 : 0);
