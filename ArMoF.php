<?php
/**
 * Safe compatibility configuration for legacy files.
 * No credentials are stored in this file; values come from config.php/.env.
 */
require_once __DIR__ . '/legacy_guard.php';
require_once __DIR__ . '/config.php';

$adminx = TELEGRAM_ADMIN_ID;
$API_KEYMaKer = TELEGRAM_BOT_TOKEN;
$ck = TELEGRAM_BOT_TOKEN_BACKUP;
$botIDD = TELEGRAM_BOT_ID;
$Host = DB_HOST;
$UserName = DB_USER;
$PassWord = DB_PASS;
$DBName = DB_NAME;
$hosting = SITE_URL;
$kingZip14 = SITE_URL;
$admn = '';

foreach (['armof', 'data', 'Users'] as $directory) {
    $path = __DIR__ . '/' . $directory;
    if (!is_dir($path)) {
        @mkdir($path, 0750, true);
    }
}
