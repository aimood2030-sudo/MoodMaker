<?php
/**
 * ملف التكوين الرئيسي للمشروع
 * Configuration Master File
 * جميع الإعدادات المركزية في مكان واحد
 */

// ============================================
// تحذير أمني: لا تضع البيانات الحساسة في الكود!
// ============================================
// استخدم ملف .env أو متغيرات البيئة

// تحميل ملف .env بطرق متعددة للتوافق العام
$envFile = __DIR__ . '/.env';
$envLoaded = false;

// الطريقة 1: parse_ini_file (الطريقة الأساسية)
if (file_exists($envFile)) {
    $env = @parse_ini_file($envFile, false, INI_SCANNER_RAW);
    
    if ($env && is_array($env)) {
        foreach ($env as $key => $value) {
            // تنظيف القيم من الأحرف البيضاء والعلامات
            $value = trim($value, " \t\n\r\0\x0B'\"");
            $_ENV[$key] = $value;
            putenv("{$key}={$value}");
        }
        $envLoaded = true;
    }
}

// الطريقة 2: تحميل يدوي (في حالة فشل parse_ini_file)
if (!$envLoaded && file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    if ($lines && is_array($lines)) {
        foreach ($lines as $line) {
            // تخطي التعليقات
            if (strpos(trim($line), '#') === 0) continue;
            
            // البحث عن علامة التساوي
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value, " \t\n\r\0\x0B'\"");
                
                if (!empty($key)) {
                    $_ENV[$key] = $value;
                    putenv("{$key}={$value}");
                }
            }
        }
        $envLoaded = true;
    }
}

// ============================================
// 1. إعدادات قاعدة البيانات
// ============================================
define('DB_HOST', $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? 'localhost');
define('DB_USER', $_ENV['DB_USER'] ?? getenv('DB_USER') ?? 'armof_user');
define('DB_PASS', $_ENV['DB_PASS'] ?? getenv('DB_PASS') ?? '');
define('DB_NAME', $_ENV['DB_NAME'] ?? getenv('DB_NAME') ?? 'bot_maker');
define('DB_PORT', $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? 3306);

// ============================================
// 2. إعدادات التيليجرام
// ============================================
$token = $_ENV['TELEGRAM_BOT_TOKEN'] ?? getenv('TELEGRAM_BOT_TOKEN') ?? '';
$botId = $_ENV['TELEGRAM_BOT_ID'] ?? getenv('TELEGRAM_BOT_ID') ?? '';
$adminId = $_ENV['TELEGRAM_ADMIN_ID'] ?? getenv('TELEGRAM_ADMIN_ID') ?? '';
$tokenBackup = $_ENV['TELEGRAM_BOT_TOKEN_BACKUP'] ?? getenv('TELEGRAM_BOT_TOKEN_BACKUP') ?? '';

define('TELEGRAM_BOT_TOKEN', $token);
define('TELEGRAM_BOT_ID', $botId);
define('TELEGRAM_ADMIN_ID', $adminId);
define('TELEGRAM_BOT_TOKEN_BACKUP', $tokenBackup);

// التحقق من أن Tokens موجودة
if (empty(TELEGRAM_BOT_TOKEN)) {
    // عرض معلومات تشخيصية
    $debugInfo = [
        '.env file exists' => file_exists(__DIR__ . '/.env'),
        'TELEGRAM_BOT_TOKEN in $_ENV' => isset($_ENV['TELEGRAM_BOT_TOKEN']),
        'TELEGRAM_BOT_TOKEN value' => substr($_ENV['TELEGRAM_BOT_TOKEN'] ?? 'EMPTY', 0, 20) . '...',
        'getenv() function' => function_exists('getenv'),
        'PHP version' => phpversion()
    ];
    
    echo '<pre>' . print_r($debugInfo, true) . '</pre>';
    die('⚠️ خطأ: TELEGRAM_BOT_TOKEN غير معرّف. تحقق من ملف .env (راجع التفاصيل أعلاه)');
}

// ============================================
// 3. إعدادات الموقع والاستضافة
// ============================================
define('SITE_URL', 'moodbots.online/maker');
define('SITE_DOMAIN', 'moodbots.online');

// ============================================
// 4. المجلدات الأساسية
// ============================================
define('DIR_DATA', __DIR__ . '/data');
define('DIR_USERS', __DIR__ . '/Users');
define('DIR_ARMOF', __DIR__ . '/armof');

// ============================================
// 5. إعدادات قاعدة البيانات - جداول
// ============================================
define('TABLE_MAKER', 'maker');
define('TABLE_BOTS', 'bots');
define('TABLE_USERS', 'users');

// ============================================
// 6. إعدادات الأمان
// ============================================
define('ENABLE_DEBUG', false); // تعطيل عرض الأخطاء في الإنتاج
define('LOG_ERRORS', true);
define('ERROR_LOG_FILE', DIR_DATA . '/errors.log');

// ============================================
// 7. إعدادات الجلسات
// ============================================
define('SESSION_TIMEOUT', 3600); // ساعة واحدة
define('TOKEN_EXPIRY', 86400); // 24 ساعة

// ============================================
// 8. معدلات التحديث
// ============================================
define('MAX_PENDING_UPDATES', 20);
define('BATCH_SIZE', 30);
define('BATCH_DELAY', 3); // بالثواني

// ============================================
// وظائف مساعدة للتكوين
// ============================================

/**
 * الحصول على رابط API التيليجرام
 */
function getTelegramApiUrl($method, $token = null) {
    $token = $token ?? TELEGRAM_BOT_TOKEN;
    return "https://api.telegram.org/bot{$token}/{$method}";
}

/**
 * التحقق من المجلدات الأساسية وإنشاؤها إن لزم الأمر
 */
function ensureDirectoriesExist() {
    $dirs = [DIR_DATA, DIR_USERS, DIR_ARMOF];
    foreach ($dirs as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

/**
 * تسجيل الأخطاء
 */
function logError($message, $context = []) {
    if (!LOG_ERRORS) return;
    
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? ' | ' . json_encode($context) : '';
    $logMessage = "[{$timestamp}] {$message}{$contextStr}" . PHP_EOL;
    
    error_log($logMessage, 3, ERROR_LOG_FILE);
}

/**
 * تعيين معالجات الأخطاء
 */
function setupErrorHandlers() {
    if (ENABLE_DEBUG) {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
    } else {
        error_reporting(E_ALL);
        ini_set('display_errors', 0);
        set_error_handler(function($errno, $errstr, $errfile, $errline) {
            logError("PHP Error", [
                'errno' => $errno,
                'message' => $errstr,
                'file' => $errfile,
                'line' => $errline
            ]);
            return true;
        });
    }
}

// تهيئة المشروع
ensureDirectoriesExist();
setupErrorHandlers();

// ============================================
// 9. إعدادات معيارية
// ============================================
header('Content-Type: application/json; charset=UTF-8');
date_default_timezone_set('Asia/Baghdad');

// ============================================
// 10. سياسات محتوى الأمان (Security Headers)
// ============================================

// فرض HTTPS في الإنتاج، مع دعم Cloudflare و reverse proxies.
if (!empty($_SERVER['HTTP_HOST']) && strpos($_SERVER['HTTP_HOST'], 'localhost') === false) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])
            && strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'])[0])) === 'https')
        || (isset($_SERVER['HTTP_CF_VISITOR'])
            && strpos($_SERVER['HTTP_CF_VISITOR'], '"https"') !== false);

    if (!$isHttps) {
        header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], true, 301);
        exit;
    }
}

// إضافة Security Headers
if (!headers_sent()) {
    // منع Clickjacking
    header('X-Frame-Options: DENY');
    
    // منع MIME Sniffing
    header('X-Content-Type-Options: nosniff');
    
    // تفعيل XSS Protection
    header('X-XSS-Protection: 1; mode=block');
    
    // Content Security Policy
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline';");
    
    // Referrer Policy
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Strict Transport Security (HSTS)
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// ============================================
// 11. حماية من Path Traversal
// ============================================
function validatePath($path, $baseDir) {
    $real = realpath($path);
    $baseReal = realpath($baseDir);
    return $real && strpos($real, $baseReal) === 0;
}

?>
