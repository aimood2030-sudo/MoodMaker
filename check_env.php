#!/usr/bin/env php
<?php
/**
 * اختبار سريع لـ .env والبيانات
 * Quick .env Test Script
 */

echo "\n==============================================\n";
echo "🔍 اختبار ملف .env والتكوين\n";
echo "==============================================\n\n";

$envFile = __DIR__ . '/.env';

// 1. التحقق من وجود الملف
echo "1️⃣ التحقق من وجود ملف .env:\n";
if (file_exists($envFile)) {
    echo "   ✅ الملف موجود: $envFile\n";
    echo "   📊 حجم الملف: " . filesize($envFile) . " bytes\n";
} else {
    echo "   ❌ الملف غير موجود: $envFile\n";
    exit(1);
}

echo "\n";

// 2. قراءة المحتوى
echo "2️⃣ محتوى ملف .env:\n";
$content = file_get_contents($envFile);
$lines = explode("\n", $content);
$dataCount = 0;

foreach ($lines as $line) {
    $line = trim($line);
    // تخطي التعليقات والأسطر الفارغة
    if (empty($line) || strpos($line, '#') === 0) continue;
    
    if (strpos($line, '=') !== false) {
        $dataCount++;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        
        // إظهار البيانات (مع إخفاء الأرقام الحساسة)
        if (strpos($value, ':') !== false) {
            $display = substr($value, 0, 15) . '...(' . strlen($value) . ' chars)';
        } else {
            $display = strlen($value) > 20 ? substr($value, 0, 20) . '...' : $value;
        }
        
        printf("   %-30s = %s\n", $key, $display);
    }
}

echo "   📊 إجمالي البيانات: $dataCount\n";

echo "\n";

// 3. تحميل البيانات
echo "3️⃣ تحميل البيانات من .env:\n";

// الطريقة 1: parse_ini_file
$env = @parse_ini_file($envFile, false, INI_SCANNER_RAW);
if ($env && is_array($env)) {
    echo "   ✅ تم التحميل بنجاح باستخدام parse_ini_file\n";
    echo "   📊 عدد المتغيرات المحملة: " . count($env) . "\n";
    
    // عرض أهم البيانات
    if (isset($env['TELEGRAM_BOT_TOKEN'])) {
        $token = $env['TELEGRAM_BOT_TOKEN'];
        echo "   ✅ TELEGRAM_BOT_TOKEN: " . substr($token, 0, 15) . "...\n";
    }
    
    if (isset($env['DB_USER'])) {
        echo "   ✅ DB_USER: " . $env['DB_USER'] . "\n";
    }
    
    if (isset($env['SITE_DOMAIN'])) {
        echo "   ✅ SITE_DOMAIN: " . $env['SITE_DOMAIN'] . "\n";
    }
} else {
    echo "   ❌ فشل التحميل باستخدام parse_ini_file\n";
}

echo "\n";

// 4. اختبار تحميل config.php
echo "4️⃣ اختبار تحميل config.php:\n";

try {
    require __DIR__ . '/config.php';
    
    echo "   ✅ تم تحميل config.php بنجاح\n";
    
    // التحقق من الثوابت
    if (defined('TELEGRAM_BOT_TOKEN')) {
        $token = constant('TELEGRAM_BOT_TOKEN');
        if (!empty($token)) {
            echo "   ✅ TELEGRAM_BOT_TOKEN محمّل: " . substr($token, 0, 15) . "...\n";
        } else {
            echo "   ⚠️ TELEGRAM_BOT_TOKEN فارغ\n";
        }
    } else {
        echo "   ❌ TELEGRAM_BOT_TOKEN غير معرّف\n";
    }
    
    if (defined('DB_USER')) {
        echo "   ✅ DB_USER محمّل: " . DB_USER . "\n";
    }
    
    if (defined('SITE_DOMAIN')) {
        echo "   ✅ SITE_DOMAIN محمّل: " . SITE_DOMAIN . "\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ خطأ في تحميل config.php: " . $e->getMessage() . "\n";
}

echo "\n";

// 5. ملخص الحالة
echo "5️⃣ ملخص الحالة:\n";
$status = defined('TELEGRAM_BOT_TOKEN') && !empty(constant('TELEGRAM_BOT_TOKEN'));

if ($status) {
    echo "   🟢 كل شيء يعمل بشكل صحيح!\n";
} else {
    echo "   🔴 هناك مشكلة في التحميل\n";
    echo "\n   💡 محاولة الحلول:\n";
    echo "      1. تأكد من أن .env موجود وفي نفس مجلد config.php\n";
    echo "      2. تحقق من صلاحيات الملف (chmod 644)\n";
    echo "      3. تأكد من أن البيانات بصيغة صحيحة: KEY=value\n";
    echo "      4. لا توجد مسافات حول علامة =\n";
    echo "      5. جرب تشغيل test.php عبر المتصفح\n";
}

echo "\n==============================================\n";
echo "انتهى الاختبار\n";
echo "==============================================\n\n";
?>
