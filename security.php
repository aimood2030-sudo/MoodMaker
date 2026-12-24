<?php
/**
 * Security Module
 * وحدة الأمان - حماية المشروع من الثغرات الشائعة
 * 
 * يحتوي على:
 * - حماية من XSS
 * - حماية من CSRF
 * - حماية من SQL Injection
 * - التحقق من المدخلات
 * - معالجة الأخطاء الآمنة
 */

// ============================================
// 1. معالجة الأخطاء الآمنة
// ============================================

/**
 * معالج مخصص للأخطاء
 */
function secureErrorHandler($errno, $errstr, $errfile, $errline) {
    logError("PHP Error", [
        'errno' => $errno,
        'message' => $errstr,
        'file' => basename($errfile),  // لا نرسل المسار الكامل
        'line' => $errline
    ]);
    
    // لا نعرض الأخطاء للمستخدمين
    if (!ENABLE_DEBUG) {
        return true;
    }
}

/**
 * معالج مخصص للاستثناءات
 */
function secureExceptionHandler(Throwable $exception) {
    logError("Exception", [
        'message' => $exception->getMessage(),
        'code' => $exception->getCode(),
        'file' => basename($exception->getFile()),
        'line' => $exception->getLine()
    ]);
    
    if (!ENABLE_DEBUG) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal server error']);
        exit;
    }
}

// تفعيل معالجات الأخطاء
set_error_handler('secureErrorHandler');
set_exception_handler('secureExceptionHandler');

// ============================================
// 2. حماية من XSS
// ============================================

/**
 * تنظيف النصوص لعرضها في HTML
 */
function escapeHtml($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * تنظيف النصوص لعرضها في JavaScript
 */
function escapeJs($text) {
    return json_encode($text, JSON_UNESCAPED_UNICODE);
}

/**
 * تنظيف النصوص لعرضها في JSON
 */
function escapeJson($data) {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

// ============================================
// 3. حماية من CSRF
// ============================================

/**
 * إنشاء CSRF Token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * التحقق من CSRF Token
 */
function verifyCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

/**
 * الحصول على CSRF Token من الطلب
 */
function getCsrfTokenFromRequest() {
    return $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
}

// ============================================
// 4. حماية من Directory Traversal
// ============================================

/**
 * التحقق من مسار الملف الآمن
 */
function validateFilePath($filePath, $baseDir) {
    // الحصول على المسار الحقيقي
    $realPath = realpath($filePath);
    $realBaseDir = realpath($baseDir);
    
    if ($realPath === false || $realBaseDir === false) {
        return false;
    }
    
    // التحقق من أن المسار داخل المجلد الأساسي
    return strpos($realPath, $realBaseDir) === 0;
}

/**
 * تنظيف اسم الملف
 */
function sanitizeFilename($filename) {
    // إزالة الأحرف الخطرة
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    
    // منع المسارات النسبية
    $filename = str_replace(['..', './'], '', $filename);
    
    return $filename;
}

// ============================================
// 5. حماية من File Upload
// ============================================

/**
 * التحقق من ملف يتم تحميله بشكل آمن
 */
function validateUploadedFile($fileArray, $allowedTypes = [], $maxSize = 5242880) {
    if (!isset($fileArray['tmp_name']) || !isset($fileArray['type']) || !isset($fileArray['size'])) {
        return false;
    }
    
    // التحقق من حجم الملف
    if ($fileArray['size'] > $maxSize) {
        logError("File too large\", ['size' => $fileArray['size']]);
        return false;
    }
    
    // التحقق من نوع الملف
    if (!empty($allowedTypes)) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);\n        $mimeType = finfo_file($finfo, $fileArray['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            logError(\"Invalid file type\", ['type' => $mimeType]);
            return false;
        }
    }\n    
    // التحقق من أن الملف موجود فعلاً
    if (!is_uploaded_file($fileArray['tmp_name'])) {
        logError(\"Invalid uploaded file\");
        return false;
    }
    
    return true;
}

// ============================================
// 6. حماية من SQL Injection (إضافي)
// ============================================

/**\n * التحقق من صيغة الرقم الصحيح
 */
function validateInteger($value) {
    if (filter_var($value, FILTER_VALIDATE_INT) === false) {
        return null;
    }
    return (int)$value;
}

/**\n * التحقق من صيغة البريد الإلكتروني
 */
function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return null;
    }
    return strtolower($email);
}

/**\n * التحقق من صيغة الرابط
 */
function validateUrl($url) {
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    return $url;
}

// ============================================
// 7. حماية من Brute Force Attacks
// ============================================

/**\n * تسجيل محاولة فاشلة
 */\nfunction recordFailedAttempt($key) {
    $attemptFile = DIR_DATA . '/attempts_' . md5($key) . '.json';
    
    $data = [];
    if (file_exists($attemptFile)) {
        $data = json_decode(file_get_contents($attemptFile), true) ?? [];
    }
    
    $currentTime = time();
    $data[] = $currentTime;
    
    // إزالة المحاولات القديمة (أكثر من ساعة)
    $data = array_filter($data, function($time) use ($currentTime) {
        return ($currentTime - $time) < 3600;
    });
    
    file_put_contents($attemptFile, json_encode(array_values($data)));
    
    return count($data);
}

/**\n * التحقق من عدد المحاولات الفاشلة
 */\nfunction checkFailedAttempts($key, $maxAttempts = 5) {
    $count = recordFailedAttempt($key);
    
    if ($count > $maxAttempts) {
        logError(\"Too many failed attempts\", ['key' => $key, 'count' => $count]);
        return false;
    }
    
    return true;
}

/**\n * إعادة تعيين المحاولات بعد نجاح
 */\nfunction clearFailedAttempts($key) {
    $attemptFile = DIR_DATA . '/attempts_' . md5($key) . '.json';
    if (file_exists($attemptFile)) {\n        unlink($attemptFile);
    }
}

// ============================================
// 8. حماية من Man-in-the-Middle Attacks
// ============================================

/**\n * فرض HTTPS
 */\nfunction enforceHttps() {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])
            && strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'])[0])) === 'https')
        || (isset($_SERVER['HTTP_CF_VISITOR'])
            && strpos($_SERVER['HTTP_CF_VISITOR'], '"https"') !== false);

    if (!$isHttps) {
        if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
            header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
            exit;
        }
    }
}

/**\n * التحقق من IP المسموح\n */\nfunction checkAllowedIp($ip) {
    // قائمة IP المسموح بها (اختياري)\n    $allowedIps = $_ENV['ALLOWED_IPS'] ? explode(',', $_ENV['ALLOWED_IPS']) : [];\n    \n    if (empty($allowedIps)) {\n        return true; // بدون تقييد\n    }\n    \n    return in_array($ip, $allowedIps);\n}\n\n?>\n