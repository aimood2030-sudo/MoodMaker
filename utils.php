<?php
/**
 * Utility Functions
 * وظائف مساعدة عامة للمشروع
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/security.php';

// ============================================
// وظائف التعامل مع النصوص
// ============================================

/**
 * تنظيف المدخلات النصية
 */
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    if (!is_scalar($input) && $input !== null) {
        return '';
    }

    return htmlspecialchars(trim((string) $input), ENT_QUOTES, 'UTF-8');
}

/**
 * قص النص إلى طول محدد
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . $suffix;
    }
    return $text;
}

/**
 * تقسيم النص إلى أسطر
 */
function splitText($text, $limit = 4096) {
    $lines = explode("\n", $text);
    $chunks = [];
    $current = '';
    
    foreach ($lines as $line) {
        if (strlen($current) + strlen($line) + 1 > $limit) {
            if (!empty($current)) {
                $chunks[] = $current;
            }
            $current = $line;
        } else {
            $current .= (empty($current) ? '' : "\n") . $line;
        }
    }
    
    if (!empty($current)) {
        $chunks[] = $current;
    }
    
    return $chunks;
}

// ============================================
// وظائف التعامل مع البيانات
// ============================================

/**
 * قراءة ملف JSON
 */
function readJsonFile($filePath) {
    if (!file_exists($filePath)) {
        return null;
    }
    
    $content = file_get_contents($filePath);
    return json_decode($content, true);
}

/**
 * كتابة ملف JSON
 */
function writeJsonFile($filePath, $data, $pretty = true) {
    $options = JSON_UNESCAPED_UNICODE;
    if ($pretty) {
        $options |= JSON_PRETTY_PRINT;
    }
    
    $json = json_encode($data, $options);
    
    // إنشاء المجلد إذا لم يكن موجوداً
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    return file_put_contents($filePath, $json);
}

/**
 * قراءة ملف نصي سطر تلو الآخر
 */
function readLinesFromFile($filePath) {
    if (!file_exists($filePath)) {
        return [];
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    return $lines ?: [];
}

/**
 * إضافة سطر إلى ملف
 */
function appendLineToFile($filePath, $line) {
    // إنشاء المجلد إذا لم يكن موجوداً
    $dir = dirname($filePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    return file_put_contents($filePath, $line . PHP_EOL, FILE_APPEND);
}

// ============================================
// وظائف التعامل مع الوقت والتاريخ
// ============================================

/**
 * الحصول على الوقت الحالي بصيغة ISO 8601
 */
function getCurrentTimestamp() {
    return date('Y-m-d H:i:s');
}

/**
 * تحويل التاريخ إلى صيغة عربية
 */
function formatArabicDate($timestamp) {
    $months = [
        'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو',
        'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'
    ];
    
    $date = new DateTime($timestamp);
    $day = $date->format('j');
    $month = $months[(int)$date->format('m') - 1];
    $year = $date->format('Y');
    
    return "$day $month $year";
}

/**
 * حساب الفرق بين تاريخين
 */
function getTimeDifference($startTime, $endTime = null) {
    $end = $endTime ? new DateTime($endTime) : new DateTime();
    $start = new DateTime($startTime);
    $diff = $start->diff($end);
    
    if ($diff->days > 0) return $diff->days . ' يوم';
    if ($diff->h > 0) return $diff->h . ' ساعة';
    if ($diff->i > 0) return $diff->i . ' دقيقة';
    return $diff->s . ' ثانية';
}

// ============================================
// وظائف التحقق والتأكد
// ============================================

/**
 * التحقق من صحة البريد الإلكتروني
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * التحقق من صحة رقم الهاتف
 */
function isValidPhoneNumber($phone) {
    // تطبيق بسيط للتحقق من أرقام الهاتف
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) >= 10 && strlen($phone) <= 15;
}

/**
 * التحقق من صحة معرّف المستخدم
 */
function isValidUserId($userId) {
    return is_numeric($userId) && $userId > 0;
}

/**
 * التحقق الآمن من المدخلات (يوصى به)
 */
function validateInput($input, $type = 'string', $maxLength = 255) {
    if (!is_scalar($input) && $input !== null) {
        return null;
    }

    // التنظيف الأساسي
    $input = trim((string) $input);
    
    // التحقق من الطول
    if (strlen($input) > $maxLength) {
        logError("Input too long", ['max' => $maxLength, 'actual' => strlen($input)]);
        return null;
    }
    
    // التحقق حسب النوع
    switch($type) {
        case 'email':
            return filter_var($input, FILTER_VALIDATE_EMAIL) ? $input : null;
        
        case 'integer':
        case 'int':
            return filter_var($input, FILTER_VALIDATE_INT) !== false ? (int)$input : null;
        
        case 'float':
        case 'decimal':
            return filter_var($input, FILTER_VALIDATE_FLOAT) !== false ? (float)$input : null;
        
        case 'url':
            return filter_var($input, FILTER_VALIDATE_URL) ? $input : null;
        
        case 'phone':
            $phone = preg_replace('/[^0-9+\-\s]/', '', $input);
            return (strlen($phone) >= 10 && strlen($phone) <= 15) ? $phone : null;
        
        case 'alphanumeric':
            return preg_match('/^[a-zA-Z0-9]+$/', $input) ? $input : null;
        
        case 'username':
            return preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $input) ? $input : null;
        
        case 'string':
        default:
            return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
}

/**
 * التحقق من المصفوفة الآمن
 */
function validateArray($data, $schema) {
    if (!is_array($data) || !is_array($schema)) {
        return null;
    }

    $validated = [];
    
    foreach ($schema as $key => $rules) {
        if (!isset($data[$key])) {
            if ($rules['required'] ?? false) {
                logError("Required field missing", ['field' => $key]);
                return null;
            }
            continue;
        }
        
        $value = validateInput($data[$key], $rules['type'] ?? 'string', $rules['max'] ?? 255);
        
        if ($value === null && ($rules['required'] ?? false)) {
            logError("Invalid field value", ['field' => $key]);
            return null;
        }
        
        $validated[$key] = $value;
    }
    
    return $validated;
}

// ============================================
// وظائف التحويل والصيغ
// ============================================

/**
 * تحويل الأرقام الإنجليزية إلى عربية
 */
function toArabicNumbers($text) {
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    
    return str_replace($english, $arabic, $text);
}

/**
 * تحويل الأرقام العربية إلى إنجليزية
 */
function toEnglishNumbers($text) {
    $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
    $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    
    return str_replace($arabic, $english, $text);
}

/**
 * تحويل الحروف الكبيرة/الصغيرة
 */
function reverseCase($text) {
    return lcfirst(strtoupper($text)) . strtolower(substr($text, 1));
}

// ============================================
// وظائف الأمان
// ============================================

/**
 * توليد token آمن عشوائي
 */
function generateSecureToken($length = 32) {
    $length = max(1, (int) $length);
    $bytes = (int) ceil($length / 2);
    return substr(bin2hex(random_bytes($bytes)), 0, $length);
}

/**
 * إنشاء hash آمن للبيانات
 */
function hashData($data) {
    return hash('sha256', $data);
}

/**
 * التحقق من التوقيع
 */
function verifySignature($data, $signature, $secret) {
    if (!is_string($signature)) {
        return false;
    }
    $expectedSignature = hash_hmac('sha256', (string) $data, (string) $secret);
    return hash_equals($expectedSignature, $signature);
}

// ============================================
// وظائف الصفحات والتنقل
// ============================================

/**
 * بناء قائمة inline keyboard للتيليجرام
 */
function buildInlineKeyboard($buttons) {
    return [
        'inline_keyboard' => $buttons
    ];
}

/**
 * بناء زر واحد
 */
function buildButton($text, $data, $type = 'callback_data') {
    return [
        'text' => $text,
        $type => $data
    ];
}

/**
 * بناء صف من الأزرار
 */
function buildButtonRow($buttons) {
    return [$buttons];
}

// ============================================
// وظائف البحث والتصفية
// ============================================

/**
 * البحث في مصفوفة
 */
function searchInArray($array, $key, $value) {
    return array_filter($array, function($item) use ($key, $value) {
        return isset($item[$key]) && $item[$key] === $value;
    });
}

/**
 * ترتيب مصفوفة
 */
function sortArray($array, $key, $order = 'asc') {
    usort($array, function($a, $b) use ($key, $order) {
        $cmp = strnatcmp($a[$key], $b[$key]);
        return $order === 'desc' ? -$cmp : $cmp;
    });
    return $array;
}

// ============================================
// وظائف التنبيهات والإخطارات
// ============================================

/**
 * إرسال تنبيه للمسؤول
 */
function notifyAdmin($message, $context = []) {
    global $telegram;

    $text = "🚨 <b>تنبيه</b>\n\n";
    $text .= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8');

    if (!empty($context) && is_array($context)) {
        $text .= "\n\n<b>التفاصيل:</b>\n";
        foreach ($context as $key => $value) {
            $safeKey = htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8');
            $safeValue = htmlspecialchars((string) json_encode($value, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
            $text .= '<code>' . $safeKey . ':</code> ' . $safeValue . "\n";
        }
    }

    if (isset($telegram) && is_object($telegram) && TELEGRAM_ADMIN_ID !== '') {
        $telegram->sendMessage(TELEGRAM_ADMIN_ID, $text);
    }
}
