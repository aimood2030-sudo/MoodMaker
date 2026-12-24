<?php
/**
 * Main Index File - نقطة البداية الرئيسية
 * Telegram Bot Entry Point
 * 
 * يتعامل مع جميع الـ Webhooks الواردة من التيليجرام
 */

// تحميل الملفات الأساسية
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/telegram_api.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/chat_handler.php';

// ============================================
// 1. التحقق من طلب POST (Webhook)
// ============================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// ============================================
// 2. التحقق من الرابط (Webhook Secret)
// ============================================

// استخدم X-Telegram-Bot-Api-Secret-Token header
if (empty($_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN']) && empty($_GET['tok'])) {
    logError("Missing webhook verification");
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// التحقق من التوكن
$token = $_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? ($_GET['tok'] ?? '');

// تنظيف التوكن من الأحرف الخاصة
if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $token) && strpos($token, '__') === false) {
    logError("Invalid token format", ['token' => substr($token, 0, 20) . '...']);
    http_response_code(400);
    echo json_encode(['error' => 'Invalid token format']);
    exit;
}

// استخراج معرّفات البوت من التوكن
$botToken = $token;
$adminId = null;

if (strpos($token, '__') !== false) {
    $tokenParts = explode('__', $token, 2);
    $botToken = $tokenParts[0];
    $adminId = $tokenParts[1];
    
    // التحقق من شكل Admin ID
    if (!preg_match('/^[0-9]+$/', $adminId)) {
        logError("Invalid admin ID format", ['admin_id' => $adminId]);
        http_response_code(400);
        echo json_encode(['error' => 'Invalid admin ID']);
        exit;
    }
}

// التحقق من صحة الـ Token
if (!isValidToken($botToken)) {
    logError("Invalid bot token", ['token' => substr($botToken, 0, 15) . '...']);
    http_response_code(401);
    echo json_encode(['error' => 'Invalid token']);
    exit;
}

// ============================================
// 2. جلب البيانات الواردة من التيليجرام
// ============================================

$inputJson = file_get_contents('php://input');
$update = json_decode($inputJson);

if (!$update) {
    logError("Invalid JSON received", ['input' => substr($inputJson, 0, 100)]);
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

// ============================================
// 3. التحقق من صحة الـ Update
// ============================================

if (!isset($update->update_id)) {
    logError("Update missing update_id");
    http_response_code(400);
    echo json_encode(['error' => 'Missing update_id']);
    exit;
}

logError("Update Received", [
    'update_id' => $update->update_id,
    'has_message' => isset($update->message),
    'has_callback' => isset($update->callback_query)
]);

// ============================================
// 4. معالجة الـ Webhook
// ============================================

try {
    // إنشاء instance من Telegram Bot مع الـ Token المحدد
    $telegram = new TelegramBot($botToken);
    
    // إنشاء معالج المحادثات
    $chatHandler = new ChatHandler($update, $telegram);
    
    // معالجة الرسالة
    $chatHandler->handle();
    
    // الرد بـ Status OK
    http_response_code(200);
    echo json_encode(['ok' => true, 'update_id' => $update->update_id]);
    
} catch (Exception $e) {
    logError("Exception in webhook handling", [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
    
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}

// ============================================
// 5. حماية من Rate Limiting
// ============================================

// تحقق بسيط من Rate Limiting باستخدام IP
$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateFile = DIR_DATA . '/rate_limit_' . md5($clientIp) . '.txt';

if (file_exists($rateFile)) {
    $data = json_decode(file_get_contents($rateFile), true);
    $currentTime = time();
    
    // إعادة تعيين بعد 1 ثانية
    if ($currentTime - $data['last_request'] < 1) {
        $data['count']++;
        if ($data['count'] > 100) {
            logError("Rate limit exceeded", ['ip' => $clientIp, 'count' => $data['count']]);
            http_response_code(429);
            echo json_encode(['error' => 'Too many requests']);
            exit;
        }
    } else {
        $data['count'] = 1;
        $data['last_request'] = $currentTime;
    }
    
    file_put_contents($rateFile, json_encode($data));
} else {
    file_put_contents($rateFile, json_encode(['count' => 1, 'last_request' => time()]));
}

// ============================================
// 6. دوال مساعدة
// ============================================

/**
 * التحقق من صحة الـ Token
 */
function isValidToken($token) {
    // التحقق من أن الـ Token يطابق أحد الـ Tokens المسموح بها
    $allowedTokens = [
        TELEGRAM_BOT_TOKEN,
        TELEGRAM_BOT_TOKEN_BACKUP
    ];
    
    return in_array($token, $allowedTokens);
}

?>
