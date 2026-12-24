<?php
/**
 * Quick Start & Testing
 * اختبار سريع والبدء الفوري
 * 
 * استخدم هذا الملف لاختبار الإعدادات بسرعة
 */

// تحميل الملفات
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/telegram_api.php';

echo "<h1>🧪 اختبار سريع - Quick Test</h1>";
echo "<hr>";

// ============================================
// 1. اختبر الإعدادات
// ============================================
echo "<h2>✅ اختبار الإعدادات</h2>";
echo "المجلدات المتوقعة:<br>";
echo "- config.php: <b>" . (defined('DB_HOST') ? '✅' : '❌') . "</b><br>";
echo "- TELEGRAM_BOT_TOKEN: <b>" . (defined('TELEGRAM_BOT_TOKEN') ? '✅' : '❌') . "</b><br>";
echo "- TELEGRAM_ADMIN_ID: <b>" . (defined('TELEGRAM_ADMIN_ID') ? '✅' : '❌') . "</b><br>";
echo "<hr>";

// ============================================
// 2. اختبر قاعدة البيانات
// ============================================
echo "<h2>💾 اختبار قاعدة البيانات</h2>";
try {
    $db = Database::getInstance();
    echo "✅ الاتصال بـ Database نجح<br>";
    
    // حاول جلب بيانات
    $result = $db->query("SELECT 1");
    echo "✅ الاستعلام البسيط نجح<br>";
} catch (Exception $e) {
    echo "❌ خطأ: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// ============================================
// 3. اختبر API التيليجرام
// ============================================
echo "<h2>📡 اختبار Telegram API</h2>";
try {
    $telegram = new TelegramBot();
    $bot = $telegram->call('getMe');
    
    if ($bot && isset($bot->ok) && $bot->ok) {
        echo "✅ اتصال API نجح<br>";
        echo "معرّف البوت: <b>" . $bot->result->id . "</b><br>";
        echo "اسم البوت: <b>@" . $bot->result->username . "</b><br>";
    } else {
        echo "❌ خطأ في API<br>";
        if (isset($bot->description)) {
            echo "الخطأ: " . $bot->description . "<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ استثناء: " . $e->getMessage() . "<br>";
}
echo "<hr>";

// ============================================
// 4. اختبر المتغيرات المهمة
// ============================================
echo "<h2>⚙️ المتغيرات الرئيسية</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>المتغير</th><th>القيمة</th></tr>";
echo "<tr><td>DB_HOST</td><td>" . DB_HOST . "</td></tr>";
echo "<tr><td>DB_USER</td><td>" . DB_USER . "</td></tr>";
echo "<tr><td>DB_NAME</td><td>" . DB_NAME . "</td></tr>";
echo "<tr><td>TELEGRAM_BOT_ID</td><td>" . TELEGRAM_BOT_ID . "</td></tr>";
echo "<tr><td>TELEGRAM_ADMIN_ID</td><td>" . TELEGRAM_ADMIN_ID . "</td></tr>";
echo "<tr><td>SITE_DOMAIN</td><td>" . SITE_DOMAIN . "</td></tr>";
echo "</table>";
echo "<hr>";

// ============================================
// 5. اختبر المجلدات
// ============================================
echo "<h2>📂 المجلدات</h2>";
echo "DIR_DATA: <b>" . DIR_DATA . "</b> - " . (is_dir(DIR_DATA) ? '✅' : '❌') . "<br>";
echo "DIR_USERS: <b>" . DIR_USERS . "</b> - " . (is_dir(DIR_USERS) ? '✅' : '❌') . "<br>";
echo "DIR_ARMOF: <b>" . DIR_ARMOF . "</b> - " . (is_dir(DIR_ARMOF) ? '✅' : '❌') . "<br>";
echo "<hr>";

// ============================================
// 6. اختبر حفظ الأخطاء
// ============================================
echo "<h2>📝 اختبر Logging</h2>";
logError("Test Log Message", ['test' => 'data']);
echo "✅ تم حفظ رسالة اختبار في logs<br>";
echo "ملف السجل: <b>" . ERROR_LOG_FILE . "</b><br>";

if (file_exists(ERROR_LOG_FILE)) {
    $lastLines = array_slice(file(ERROR_LOG_FILE), -3);
    echo "آخر 3 أسطر من السجل:<br>";
    echo "<pre>";
    echo implode("", $lastLines);
    echo "</pre>";
} else {
    echo "ملف السجل لم ينشأ بعد<br>";
}

echo "<hr>";

// ============================================
// 7. إرشادات الخطوات التالية
// ============================================
echo "<h2>🚀 الخطوات التالية</h2>";
echo "<ol>";
echo "<li>تأكد من أن جميع الاختبارات السابقة نجحت ✅</li>";
echo "<li>إذا كان هناك ❌ فقراءة رسالة الخطأ بعناية</li>";
echo "<li>اقرأ ملف MIGRATION.md</li>";
echo "<li>أنشئ جداول قاعدة البيانات إذا لم تكن موجودة</li>";
echo "<li>عيّن الـ Webhook الخاص بك</li>";
echo "<li>اختبر بإرسال رسالة للبوت</li>";
echo "</ol>";

echo "<hr>";
echo "<p>✅ <b>الاختبار مكتمل!</b></p>";

?>
