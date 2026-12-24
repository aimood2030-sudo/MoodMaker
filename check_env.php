<?php
/**
 * Safe CLI configuration diagnostic. It never prints secret values.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/config.php';

$checks = [
    'DB_HOST' => configEnv('DB_HOST') !== '',
    'DB_USER' => configEnv('DB_USER') !== '',
    'DB_PASS' => configEnv('DB_PASS') !== '',
    'DB_NAME' => configEnv('DB_NAME') !== '',
    'TELEGRAM_BOT_TOKEN (or backup)' => configEnv('TELEGRAM_BOT_TOKEN') !== '' || configEnv('TELEGRAM_BOT_TOKEN_BACKUP') !== '',
    'WEBHOOK_SECRET' => configEnv('WEBHOOK_SECRET') !== '',
];

echo "MoodMaker configuration check\n";
echo "=============================\n";
echo '.env file: ' . (is_file(__DIR__ . '/.env') ? 'present' : 'missing') . "\n";
echo 'mysqli extension: ' . (extension_loaded('mysqli') ? 'loaded' : 'missing') . "\n\n";

$failed = 0;
foreach ($checks as $name => $present) {
    echo ($present ? '[ok] ' : '[missing] ') . $name . "\n";
    if (!$present) {
        $failed++;
    }
}

if ($failed > 0) {
    echo "\nFill the missing values in .env; do not commit that file.\n";
    exit(1);
}

echo "\nConfiguration values are present. Secret values were not displayed.\n";
