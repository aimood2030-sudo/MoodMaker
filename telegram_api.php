<?php
/**
 * Telegram Bot API client.
 *
 * The bot token is used in the API URL but is never written to logs.
 */

require_once __DIR__ . '/config.php';

class TelegramBot {
    private $token;
    private $apiUrl = 'https://api.telegram.org/bot';
    private $lastError = null;

    public function __construct($token = null) {
        if ($token === null) {
            $token = TELEGRAM_BOT_TOKEN !== '' ? TELEGRAM_BOT_TOKEN : TELEGRAM_BOT_TOKEN_BACKUP;
        }
        $this->token = $token;
    }

    /**
     * Call a Telegram method and return its result object/value.
     * Returns null when the request or response is invalid.
     */
    public function call($method, $data = []) {
        $this->lastError = null;

        if (!is_string($method) || !preg_match('/^[A-Za-z0-9_]+$/', $method)) {
            $this->lastError = 'Invalid API method.';
            logError('Telegram API Invalid Method');
            return null;
        }

        if (!is_string($this->token) || $this->token === '') {
            $this->lastError = 'Telegram bot token is not configured.';
            logError('Telegram API Token Missing');
            return null;
        }

        $url = $this->apiUrl . $this->token . '/' . $method;

        try {
            $response = $this->sendRequest($url, $data);
            if ($response === false || $response === '') {
                $this->lastError = 'Telegram API request failed.';
                logError('Telegram API Request Failed', ['method' => $method]);
                return null;
            }

            $decoded = json_decode($response);
            if (!is_object($decoded) || json_last_error() !== JSON_ERROR_NONE) {
                $this->lastError = 'Telegram API returned invalid JSON.';
                logError('Telegram API Invalid JSON', ['method' => $method]);
                return null;
            }

            if (empty($decoded->ok)) {
                $this->lastError = isset($decoded->description)
                    ? $decoded->description
                    : 'Telegram API returned an error.';
                logError('Telegram API Error', [
                    'method' => $method,
                    'error_code' => isset($decoded->error_code) ? $decoded->error_code : 'unknown',
                ]);
                return null;
            }

            return isset($decoded->result) ? $decoded->result : $decoded;
        } catch (Throwable $e) {
            // Do not log the exception message: it can contain the request URL.
            $this->lastError = 'Telegram API exception.';
            logError('Telegram API Exception', [
                'method' => $method,
                'exception' => get_class($e),
            ]);
            return null;
        }
    }

    /** Return the last safe error description for diagnostics. */
    public function getLastError() {
        return $this->lastError;
    }

    private function sendRequest($url, $data) {
        if ($this->hasFileInData($data)) {
            return $this->sendMultipartRequest($url, $data);
        }
        return $this->sendFormRequest($url, $data);
    }

    private function hasFileInData($data) {
        if (!is_array($data)) {
            return false;
        }
        foreach ($data as $value) {
            if (is_object($value) && is_a($value, 'CURLFile')) {
                return true;
            }
        }
        return false;
    }

    /** Normalize values accepted by Telegram's form endpoint. */
    private function normalizeData($data) {
        if (!is_array($data)) {
            return [];
        }

        foreach ($data as $key => $value) {
            if (is_object($value) && is_a($value, 'CURLFile')) {
                continue;
            }
            if (is_array($value) || is_object($value)) {
                $data[$key] = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } elseif (is_bool($value)) {
                $data[$key] = $value ? 'true' : 'false';
            } elseif ($value === null) {
                $data[$key] = '';
            }
        }
        return $data;
    }

    private function sendFormRequest($url, $data) {
        $data = $this->normalizeData($data);
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($data, '', '&', PHP_QUERY_RFC3986),
                'timeout' => 30,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ]);

        // The warning can contain the full URL (including the token), so it is
        // deliberately suppressed and not logged here.
        return @file_get_contents($url, false, $context);
    }

    private function sendMultipartRequest($url, $data) {
        try {
            $boundary = '----MoodMaker' . bin2hex(random_bytes(16));
        } catch (Exception $e) {
            $boundary = '----MoodMaker' . uniqid('', true);
        }

        $body = $this->buildMultipartBody($data, $boundary);
        if ($body === false) {
            return false;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => 'Content-Type: multipart/form-data; boundary=' . $boundary . "\r\n",
                'content' => $body,
                'timeout' => 60,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false,
            ],
        ]);

        return @file_get_contents($url, false, $context);
    }

    private function buildMultipartBody($data, $boundary) {
        $body = '';
        $data = $this->normalizeData($data);

        foreach ($data as $key => $value) {
            $safeKey = addcslashes((string) $key, "\\\"\r\n");
            $body .= '--' . $boundary . "\r\n";

            if (is_object($value) && is_a($value, 'CURLFile')) {
                $filename = basename($value->getFilename());
                $content = @file_get_contents($value->getFilename());
                if ($content === false) {
                    return false;
                }
                $safeFilename = addcslashes($filename, "\\\"\r\n");
                $body .= 'Content-Disposition: form-data; name="' . $safeKey
                    . '"; filename="' . $safeFilename . "\"\r\n";
                $body .= 'Content-Type: ' . $value->getMimeType() . "\r\n\r\n";
                $body .= $content . "\r\n";
            } else {
                $body .= 'Content-Disposition: form-data; name="' . $safeKey . "\"\r\n\r\n";
                $body .= (string) $value . "\r\n";
            }
        }

        return $body . '--' . $boundary . "--\r\n";
    }

    public function sendMessage($chatId, $text, $options = []) {
        return $this->call('sendMessage', array_merge([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ], $options));
    }

    public function sendPhoto($chatId, $photo, $caption = '', $options = []) {
        return $this->call('sendPhoto', array_merge([
            'chat_id' => $chatId,
            'photo' => $photo,
            'caption' => $caption,
        ], $options));
    }

    public function editMessageText($chatId, $messageId, $text, $options = []) {
        return $this->call('editMessageText', array_merge([
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML',
        ], $options));
    }

    public function getMe() {
        return $this->call('getMe');
    }

    public function getWebhookInfo() {
        return $this->call('getWebhookInfo');
    }

    public function setWebhook($url, $allowedUpdates = [], $secretToken = null) {
        if (!is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false || !preg_match('#^https://#i', $url)) {
            $this->lastError = 'Webhook URL must use HTTPS.';
            return null;
        }

        if (($secretToken === null || $secretToken === '') && WEBHOOK_SECRET !== '') {
            $secretToken = WEBHOOK_SECRET;
        }
        if (!is_string($secretToken) || $secretToken === '') {
            $this->lastError = 'A webhook secret is required.';
            return null;
        }

        $data = [
            'url' => $url,
            'allowed_updates' => json_encode($allowedUpdates, JSON_UNESCAPED_UNICODE),
            'drop_pending_updates' => 'true',
            'secret_token' => $secretToken,
        ];
        return $this->call('setWebhook', $data);
    }

    public function deleteWebhook() {
        return $this->call('deleteWebhook', ['drop_pending_updates' => 'true']);
    }

    public function answerCallbackQuery($callbackQueryId, $text = '', $options = []) {
        return $this->call('answerCallbackQuery', array_merge([
            'callback_query_id' => $callbackQueryId,
            'text' => $text,
        ], $options));
    }

    public function forwardMessage($chatId, $fromChatId, $messageId) {
        return $this->call('forwardMessage', [
            'chat_id' => $chatId,
            'from_chat_id' => $fromChatId,
            'message_id' => $messageId,
        ]);
    }
}

// Backwards-compatible global client and helper.
$telegram = new TelegramBot();

function sendTelegram($method, $data = []) {
    global $telegram;
    if (!isset($telegram) || !($telegram instanceof TelegramBot)) {
        $telegram = new TelegramBot();
    }
    return $telegram->call($method, $data);
}
