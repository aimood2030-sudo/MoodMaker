<?php
/**
 * Central application configuration.
 *
 * Secrets are read from the environment or from an ignored .env file.
 * This file must never contain real bot tokens or database passwords.
 */

/**
 * Read a simple KEY=value env file without parse_ini_file().
 * parse_ini_file() can reject valid passwords containing special characters.
 */
function moodmakerLoadEnv($filePath) {
    $values = [];

    if (!is_file($filePath) || !is_readable($filePath)) {
        return $values;
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        return $values;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) {
            continue;
        }

        if (strpos($line, 'export ') === 0) {
            $line = trim(substr($line, 7));
        }

        $separator = strpos($line, '=');
        if ($separator === false) {
            continue;
        }

        $key = trim(substr($line, 0, $separator));
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $key)) {
            continue;
        }

        $value = trim(substr($line, $separator + 1));
        $length = strlen($value);

        // Remove matching quotes, but do not interpret escape sequences in
        // passwords or tokens.
        if ($length >= 2) {
            $first = $value[0];
            $last = $value[$length - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            } else {
                // A comment starts only after whitespace, so passwords containing
                // # are preserved.
                $value = preg_replace('/\s+#.*$/', '', $value);
                $value = trim($value);
            }
        }

        $values[$key] = $value;
    }

    return $values;
}

if (!isset($_ENV) || !is_array($_ENV)) {
    $_ENV = [];
}

$envFile = __DIR__ . '/.env';
$envValues = moodmakerLoadEnv($envFile);

foreach ($envValues as $key => $value) {
    // Server-provided environment variables take precedence over .env.
    if (!array_key_exists($key, $_ENV) || $_ENV[$key] === '') {
        $_ENV[$key] = $value;
    }
    if (getenv($key) === false) {
        putenv($key . '=' . $value);
    }
}

/** Read one configuration value, treating getenv()'s false correctly. */
function configEnv($key, $default = '') {
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }

    $value = getenv($key);
    return $value === false || $value === '' ? $default : $value;
}

function configBoolean($key, $default = false) {
    $value = configEnv($key, $default ? '1' : '0');
    if (is_bool($value)) {
        return $value;
    }
    return in_array(strtolower((string) $value), ['1', 'true', 'yes', 'on'], true);
}

/** Resolve relative log paths against the project, not the process cwd. */
function configLogPath($path) {
    $path = (string) $path;
    if ($path === '') {
        return $path;
    }
    $isWindowsPath = strlen($path) >= 3 && ctype_alpha($path[0]) && $path[1] === ':'
        && ($path[2] === '\\' || $path[2] === '/');
    if ($path[0] !== '/' && !$isWindowsPath) {
        $path = __DIR__ . DIRECTORY_SEPARATOR . $path;
    }
    return $path;
}

// Database configuration.
define('DB_HOST', configEnv('DB_HOST', 'localhost'));
define('DB_PORT', max(1, (int) configEnv('DB_PORT', 3306)));
define('DB_USER', configEnv('DB_USER', ''));
define('DB_PASS', configEnv('DB_PASS', ''));
define('DB_NAME', configEnv('DB_NAME', 'bot_maker'));

// Telegram configuration. Missing values are reported by the entry point,
// rather than terminating every file that includes this configuration.
define('TELEGRAM_BOT_TOKEN', (string) configEnv('TELEGRAM_BOT_TOKEN', ''));
define('TELEGRAM_BOT_ID', (string) configEnv('TELEGRAM_BOT_ID', ''));
define('TELEGRAM_ADMIN_ID', (string) configEnv('TELEGRAM_ADMIN_ID', ''));
define('TELEGRAM_BOT_TOKEN_BACKUP', (string) configEnv('TELEGRAM_BOT_TOKEN_BACKUP', ''));
define('WEBHOOK_SECRET', (string) configEnv('WEBHOOK_SECRET', ''));
define('ALLOWED_USER_IDS', (string) configEnv('ALLOWED_USER_IDS', ''));

// Site and runtime configuration.
define('SITE_URL', configEnv('SITE_URL', ''));
define('SITE_DOMAIN', configEnv('SITE_DOMAIN', ''));
define('APP_TIMEZONE', configEnv('APP_TIMEZONE', 'Asia/Baghdad'));
define('APP_ENV', configEnv('APP_ENV', 'production'));
define('FORCE_HTTPS', configBoolean('FORCE_HTTPS', false));
define('TRUST_PROXY', configBoolean('TRUST_PROXY', false));

define('DIR_DATA', __DIR__ . '/data');
define('DIR_USERS', __DIR__ . '/Users');
define('DIR_ARMOF', __DIR__ . '/armof');

// Known tables are allow-listed before being used by Database::insert(),
// update(), or delete().
define('TABLE_MAKER', 'maker');
define('TABLE_BOTS', 'bots');
define('TABLE_USERS', 'users');
define('TABLE_MESSAGES_LOG', 'messages_log');

// Logging and request limits.
define('ENABLE_DEBUG', configBoolean('ENABLE_DEBUG', false));
define('LOG_ERRORS', configBoolean('LOG_ERRORS', true));
define('LOG_INFO', configBoolean('LOG_INFO', false));
define('ERROR_LOG_FILE', configLogPath(configEnv('ERROR_LOG_FILE', 'data/errors.log')));
define('INFO_LOG_FILE', configLogPath(configEnv('INFO_LOG_FILE', 'data/info.log')));
define('SESSION_TIMEOUT', (int) configEnv('SESSION_TIMEOUT', 3600));
define('TOKEN_EXPIRY', (int) configEnv('TOKEN_EXPIRY', 86400));
define('MAX_PENDING_UPDATES', (int) configEnv('MAX_PENDING_UPDATES', 20));
define('BATCH_SIZE', (int) configEnv('BATCH_SIZE', 30));
define('BATCH_DELAY', (int) configEnv('BATCH_DELAY', 3));
define('MAX_REQUESTS_PER_SECOND', max(0, (int) configEnv('MAX_REQUESTS_PER_SECOND', 100)));
define('MAX_REQUEST_BODY', max(1, (int) configEnv('MAX_REQUEST_BODY', 1048576)));
define('ALLOWED_IPS', (string) configEnv('ALLOWED_IPS', ''));

/** Build a Telegram Bot API URL without logging the token. */
function getTelegramApiUrl($method, $token = null) {
    if ($token === null) {
        $token = TELEGRAM_BOT_TOKEN !== '' ? TELEGRAM_BOT_TOKEN : TELEGRAM_BOT_TOKEN_BACKUP;
    }
    return 'https://api.telegram.org/bot' . $token . '/' . rawurlencode($method);
}

/** Create runtime directories when possible. */
function ensureDirectoriesExist() {
    $created = true;
    foreach ([DIR_DATA, DIR_USERS, DIR_ARMOF] as $dir) {
        if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
            $created = false;
        }
    }
    return $created;
}

/** Remove credential-shaped strings from free-form log values. */
function moodmakerRedactString($value) {
    if (!is_string($value)) {
        return $value;
    }
    $value = preg_replace('/\d{8,10}:[A-Za-z0-9_-]{20,}/', '[redacted]', $value);
    return preg_replace('/(\b(?:DB_PASS|TELEGRAM_BOT_TOKEN|WEBHOOK_SECRET)\s*=\s*)[^\s&;]+/i', '$1[redacted]', $value);
}

/** Redact common sensitive context keys before writing a log entry. */
function moodmakerRedactContext($context) {
    if (!is_array($context)) {
        return moodmakerRedactString($context);
    }

    $redacted = [];
    foreach ($context as $key => $value) {
        if (is_string($key) && preg_match('/(token|pass|secret|api.?key|authorization|cookie)/i', $key)) {
            $redacted[$key] = '[redacted]';
        } elseif (is_array($value)) {
            $redacted[$key] = moodmakerRedactContext($value);
        } else {
            $redacted[$key] = moodmakerRedactString($value);
        }
    }
    return $redacted;
}

/** Write one log line, creating its directory when necessary. */
function moodmakerWriteLog($file, $message, $context = []) {
    $context = moodmakerRedactContext($context);
    $contextJson = json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($contextJson === false) {
        $contextJson = '{}';
    }

    $line = '[' . date('Y-m-d H:i:s') . '] ' . moodmakerRedactString((string) $message);
    if ($contextJson !== '{}' && $contextJson !== '[]') {
        $line .= ' | ' . $contextJson;
    }
    $line .= PHP_EOL;

    $directory = dirname($file);
    if (!is_dir($directory)) {
        @mkdir($directory, 0750, true);
    }
    @error_log($line, 3, $file);
}

/** Log an actual error or exception. */
function logError($message, $context = []) {
    if (!LOG_ERRORS) {
        return;
    }
    moodmakerWriteLog(ERROR_LOG_FILE, $message, $context);
}

/** Log routine information separately from errors. */
function logInfo($message, $context = []) {
    if (!LOG_INFO) {
        return;
    }
    moodmakerWriteLog(INFO_LOG_FILE, $message, $context);
}

/** Install a non-disclosing PHP error handler. */
function setupErrorHandlers() {
    error_reporting(E_ALL);
    ini_set('display_errors', ENABLE_DEBUG ? '1' : '0');

    set_error_handler(function ($errno, $errstr, $errfile, $errline) {
        if (!(error_reporting() & $errno)) {
            return false;
        }

        logError('PHP Error', [
            'errno' => $errno,
            'message' => $errstr,
            'file' => basename($errfile),
            'line' => $errline,
        ]);
        return true;
    });
}

/** Return whether the current request arrived over HTTPS. */
function configIsHttps() {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }

    if (TRUST_PROXY && !empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
        $protocols = explode(',', strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']));
        return trim($protocols[0]) === 'https';
    }

    return false;
}

/** Redirect only to the configured domain, never to an untrusted Host header. */
function configEnforceHttps() {
    if (PHP_SAPI === 'cli' || !FORCE_HTTPS || configIsHttps()) {
        return;
    }

    $domain = SITE_DOMAIN;
    if (!is_string($domain) || !preg_match('/^[a-z0-9.-]+(?::[0-9]+)?$/i', $domain)) {
        return;
    }

    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    if (!is_string($uri) || $uri === '' || $uri[0] !== '/' || preg_match('/[\r\n]/', $uri)) {
        $uri = '/';
    }

    header('Location: https://' . $domain . $uri, true, 301);
    exit;
}

/** Check that a real path is inside a real base directory. */
function validatePath($path, $baseDir) {
    $real = realpath($path);
    $baseReal = realpath($baseDir);
    if ($real === false || $baseReal === false) {
        return false;
    }

    $baseReal = rtrim($baseReal, DIRECTORY_SEPARATOR);
    return $real === $baseReal || strpos($real, $baseReal . DIRECTORY_SEPARATOR) === 0;
}

ensureDirectoriesExist();
setupErrorHandlers();
@date_default_timezone_set(APP_TIMEZONE);
configEnforceHttps();

// Security headers are useful for web entry points and harmless for CLI.
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
    header('Referrer-Policy: strict-origin-when-cross-origin');
    if (configIsHttps()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}
