<?php
/**
 * Reusable security helpers.
 *
 * Including this file does not change global error handlers. Call
 * setupSecurityHandlers() explicitly when an application needs them.
 */

require_once __DIR__ . '/config.php';

function secureErrorHandler($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        return false;
    }

    logError('PHP Error', [
        'errno' => $errno,
        'message' => $errstr,
        'file' => basename($errfile),
        'line' => $errline,
    ]);
    return !ENABLE_DEBUG;
}

function secureExceptionHandler(Throwable $exception) {
    logError('Uncaught Exception', [
        'exception' => get_class($exception),
        'file' => basename($exception->getFile()),
        'line' => $exception->getLine(),
    ]);

    if (!ENABLE_DEBUG) {
        if (PHP_SAPI !== 'cli') {
            http_response_code(500);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['error' => 'Internal server error']);
        }
        exit;
    }
}

function setupSecurityHandlers() {
    set_error_handler('secureErrorHandler');
    set_exception_handler('secureExceptionHandler');
}

function escapeHtml($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function escapeJs($text) {
    return json_encode((string) $text, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function escapeJson($data) {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function generateCsrfToken() {
    if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals((string) $_SESSION['csrf_token'], $token);
}

function getCsrfTokenFromRequest() {
    return isset($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : (isset($_SERVER['HTTP_X_CSRF_TOKEN']) ? $_SERVER['HTTP_X_CSRF_TOKEN'] : null);
}

function validateFilePath($filePath, $baseDir) {
    return validatePath($filePath, $baseDir);
}

function sanitizeFilename($filename) {
    $filename = basename((string) $filename);
    $filename = str_replace(['..', './', '\\'], '', $filename);
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    return $filename === '.' || $filename === '..' ? '' : $filename;
}

function validateUploadedFile($fileArray, $allowedTypes = [], $maxSize = 5242880) {
    if (!is_array($fileArray) || !isset($fileArray['tmp_name'], $fileArray['size'])) {
        return false;
    }
    if (isset($fileArray['error']) && (int) $fileArray['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    if ((int) $fileArray['size'] > (int) $maxSize || !is_uploaded_file($fileArray['tmp_name'])) {
        return false;
    }

    if (!empty($allowedTypes)) {
        if (!function_exists('finfo_open')) {
            return false;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = $finfo ? finfo_file($finfo, $fileArray['tmp_name']) : false;
        if ($finfo) {
            finfo_close($finfo);
        }
        if ($mimeType === false || !in_array($mimeType, $allowedTypes, true)) {
            logError('Invalid File Type');
            return false;
        }
    }

    return true;
}

function validateInteger($value) {
    $validated = filter_var($value, FILTER_VALIDATE_INT);
    return $validated === false ? null : (int) $validated;
}

function validateEmail($email) {
    $validated = filter_var($email, FILTER_VALIDATE_EMAIL);
    return $validated === false ? null : strtolower($validated);
}

function validateUrl($url) {
    $validated = filter_var($url, FILTER_VALIDATE_URL);
    return $validated === false ? null : $validated;
}

function moodmakerAttemptFile($key) {
    return DIR_DATA . '/attempts_' . hash('sha256', (string) $key) . '.json';
}

function recordFailedAttempt($key) {
    $file = moodmakerAttemptFile($key);
    $handle = @fopen($file, 'c+');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        if (is_resource($handle)) {
            fclose($handle);
        }
        return 0;
    }

    $contents = stream_get_contents($handle);
    $attempts = $contents ? json_decode($contents, true) : [];
    if (!is_array($attempts)) {
        $attempts = [];
    }

    $now = time();
    $attempts = array_values(array_filter($attempts, function ($time) use ($now) {
        return is_numeric($time) && ($now - (int) $time) < 3600;
    }));
    $attempts[] = $now;

    rewind($handle);
    ftruncate($handle, 0);
    fwrite($handle, json_encode($attempts));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    return count($attempts);
}

function checkFailedAttempts($key, $maxAttempts = 5) {
    $count = recordFailedAttempt($key);
    if ($count > (int) $maxAttempts) {
        logError('Too Many Failed Attempts', ['count' => $count]);
        return false;
    }
    return true;
}

function clearFailedAttempts($key) {
    $file = moodmakerAttemptFile($key);
    if (is_file($file)) {
        @unlink($file);
    }
}

function enforceHttps() {
    configEnforceHttps();
}

function checkAllowedIp($ip) {
    $allowedIps = array_filter(array_map('trim', explode(',', ALLOWED_IPS)), 'strlen');
    if (empty($allowedIps)) {
        return true;
    }
    return in_array((string) $ip, $allowedIps, true);
}
