<?php
/**
 * Telegram webhook entry point.
 *
 * Configure WEBHOOK_SECRET in .env and set the same value as Telegram's
 * secret_token when calling setWebhook. The bot token is not used as a
 * webhook password and is never accepted from the query string.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/telegram_api.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/chat_handler.php';
require_once __DIR__ . '/security.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: application/json; charset=UTF-8');
}

/** Send a JSON response and stop request processing. */
function moodmakerJsonResponse($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** Check a per-IP request counter while holding an exclusive file lock. */
function moodmakerCheckRateLimit($clientIp) {
    $maximum = MAX_REQUESTS_PER_SECOND;
    if ($maximum <= 0) {
        return true;
    }

    $file = DIR_DATA . '/rate_limit_' . hash('sha256', (string) $clientIp) . '.json';
    $handle = @fopen($file, 'c+');
    if ($handle === false) {
        // Do not take the bot offline because a log directory is unwritable.
        logError('Rate Limit File Unavailable');
        return true;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return true;
    }

    $now = time();
    $contents = stream_get_contents($handle);
    $data = $contents ? json_decode($contents, true) : null;
    if (!is_array($data) || !isset($data['last_request'], $data['count'])) {
        $data = ['count' => 0, 'last_request' => $now];
    }

    if ($now - (int) $data['last_request'] >= 1) {
        $data = ['count' => 0, 'last_request' => $now];
    }
    $data['count']++;

    $allowed = $data['count'] <= $maximum;
    if ($allowed) {
        rewind($handle);
        ftruncate($handle, 0);
        fwrite($handle, json_encode($data));
        fflush($handle);
    }

    flock($handle, LOCK_UN);
    fclose($handle);
    return $allowed;
}

if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    moodmakerJsonResponse(405, ['error' => 'Method not allowed']);
}

$contentLength = isset($_SERVER['CONTENT_LENGTH']) ? (int) $_SERVER['CONTENT_LENGTH'] : 0;
if ($contentLength > MAX_REQUEST_BODY) {
    moodmakerJsonResponse(413, ['error' => 'Request body too large']);
}

$clientIp = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
if (!checkAllowedIp($clientIp)) {
    moodmakerJsonResponse(403, ['error' => 'Forbidden']);
}
if (!moodmakerCheckRateLimit($clientIp)) {
    moodmakerJsonResponse(429, ['error' => 'Too many requests']);
}

if (WEBHOOK_SECRET === '') {
    logError('Webhook Secret Is Not Configured');
    moodmakerJsonResponse(503, ['error' => 'Webhook secret is not configured']);
}
$botToken = TELEGRAM_BOT_TOKEN !== '' ? TELEGRAM_BOT_TOKEN : TELEGRAM_BOT_TOKEN_BACKUP;
if ($botToken === '') {
    logError('Telegram Bot Token Is Not Configured');
    moodmakerJsonResponse(503, ['error' => 'Telegram bot token is not configured']);
}

$providedSecret = isset($_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'])
    ? (string) $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN']
    : '';
if ($providedSecret === '' || !hash_equals(WEBHOOK_SECRET, $providedSecret)) {
    logError('Invalid Webhook Secret');
    moodmakerJsonResponse(401, ['error' => 'Unauthorized']);
}

$inputJson = file_get_contents('php://input', false, null, 0, MAX_REQUEST_BODY + 1);
if ($inputJson === false || strlen($inputJson) > MAX_REQUEST_BODY) {
    moodmakerJsonResponse(413, ['error' => 'Request body too large']);
}

$update = json_decode($inputJson);
if (!is_object($update) || json_last_error() !== JSON_ERROR_NONE) {
    logError('Invalid JSON Received', ['length' => strlen($inputJson)]);
    moodmakerJsonResponse(400, ['error' => 'Invalid JSON']);
}
if (!isset($update->update_id) || !is_numeric($update->update_id)) {
    logError('Update Missing Update ID');
    moodmakerJsonResponse(400, ['error' => 'Missing update_id']);
}

logInfo('Update Received', [
    'update_id' => $update->update_id,
    'has_message' => isset($update->message),
    'has_callback' => isset($update->callback_query),
]);

try {
    $telegram = new TelegramBot($botToken);
    $chatHandler = new ChatHandler($update, $telegram);
    $chatHandler->handle();

    moodmakerJsonResponse(200, ['ok' => true, 'update_id' => $update->update_id]);
} catch (Throwable $e) {
    // Keep exception messages out of the response and out of potentially
    // sensitive logs; the class and location are enough for diagnosis.
    logError('Exception In Webhook Handling', [
        'exception' => get_class($e),
        'file' => basename($e->getFile()),
        'line' => $e->getLine(),
    ]);
    moodmakerJsonResponse(500, ['error' => 'Internal server error']);
}
