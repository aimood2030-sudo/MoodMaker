# 💡 أمثلة استخدام - أفضل ممارسات الأمان
# Usage Examples - Security Best Practices

---

## 📌 تحميل البيانات الحساسة بشكل آمن

### الطريقة الصحيحة ✅

```php
<?php
// 1. في config.php - تحميل متغيرات البيئة
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
    }
}

// 2. استخدام المتغيرات
define('DB_USER', $_ENV['DB_USER'] ?? 'default_user');
define('TELEGRAM_BOT_TOKEN', $_ENV['TELEGRAM_BOT_TOKEN'] ?? '');

// 3. التحقق من أن البيانات الضرورية موجودة
if (empty(TELEGRAM_BOT_TOKEN)) {
    die('❌ TELEGRAM_BOT_TOKEN غير معرّف في .env');
}
?>
```

---

## 🔒 التحقق الآمن من المدخلات

### مثال 1: التحقق من بريد إلكتروني

```php
<?php
require_once 'utils.php';

// المدخل من المستخدم
$email = $_POST['email'] ?? '';

// التحقق الآمن
$validatedEmail = validateInput($email, 'email', 254);

if ($validatedEmail === null) {
    echo "❌ البريد الإلكتروني غير صالح";
    exit;
}

// الآن آمن للاستخدام
$user = db()->fetchOne(
    "SELECT * FROM users WHERE email = ?",
    [$validatedEmail]
);
?>
```

### مثال 2: التحقق من الأرقام

```php
<?php
// المدخل من المستخدم
$userId = $_POST['user_id'] ?? '';

// التحقق الآمن
$validatedId = validateInput($userId, 'integer');

if ($validatedId === null) {
    logError("Invalid user ID", ['input' => $userId]);
    echo "❌ رقم المستخدم غير صالح";
    exit;
}

// الآن آمن للاستخدام
$user = db()->fetchOne(
    "SELECT * FROM users WHERE id = ?",
    [$validatedId]
);
?>
```

### مثال 3: التحقق من مصفوفة كاملة

```php
<?php
// البيانات من المستخدم
$formData = $_POST;

// تحديد القواعس
$schema = [
    'name' => ['type' => 'string', 'required' => true, 'max' => 100],
    'email' => ['type' => 'email', 'required' => true, 'max' => 254],
    'age' => ['type' => 'integer', 'required' => false],
    'phone' => ['type' => 'phone', 'required' => false, 'max' => 20]
];

// التحقق الآمن
$validated = validateArray($formData, $schema);

if ($validated === null) {
    echo "❌ بيانات غير صالحة";
    exit;
}

// الآن آمن للاستخدام
db()->insert('contacts', $validated);
?>
```

---

## 💾 SQL آمن مع Prepared Statements

### مثال 1: جلب البيانات

```php
<?php
require_once 'database.php';

$db = Database::getInstance();

// ❌ خطر - لا تفعل هذا
$userId = $_GET['id'];
$user = $db->query("SELECT * FROM users WHERE id = '$userId'");

// ✅ صحيح - استخدم Prepared Statements
$userId = validateInput($_GET['id'], 'integer');
$user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
?>
```

### مثال 2: إدراج البيانات

```php
<?php
require_once 'database.php';

$db = Database::getInstance();
$data = validateArray($_POST, [
    'name' => ['type' => 'string', 'required' => true],
    'email' => ['type' => 'email', 'required' => true]
]);

if ($data === null) exit;

// ✅ آمن - الدالة تستخدم Prepared Statements
$result = $db->insert('users', $data);
?>
```

### مثال 3: تحديث البيانات

```php
<?php
require_once 'database.php';

$db = Database::getInstance();
$userId = validateInput($_POST['id'], 'integer');
$data = validateArray($_POST, [
    'name' => ['type' => 'string'],
    'email' => ['type' => 'email']
]);

if ($userId === null || $data === null) exit;

// ✅ آمن
$result = $db->update('users', $data, ['id' => $userId]);
?>
```

---

## 🛡️ معالجة الأخطاء الآمنة

### الطريقة الخاطئة ❌

```php
<?php
// ❌ خطر - تعرض معلومات حساسة
try {
    $user = db()->fetchOne($sql);
} catch (Exception $e) {
    echo "❌ الخطأ: " . $e->getMessage();  // خطر!
    echo "الملف: " . $e->getFile();         // خطر!
}
?>
```

### الطريقة الصحيحة ✅

```php
<?php
require_once 'security.php';

// ✅ آمن - إخفاء المعلومات الحساسة
try {
    $user = db()->fetchOne($sql);
} catch (Exception $e) {
    // تسجيل الخطأ بشكل آمن
    logError("Database Error", [
        'message' => $e->getMessage(),
        'code' => $e->getCode()
    ]);
    
    // عرض رسالة آمنة للمستخدم
    if (ENABLE_DEBUG) {
        echo "❌ خطأ: " . $e->getMessage();
    } else {
        echo "❌ حدث خطأ. يرجى المحاولة لاحقاً.";
    }
}
?>
```

---

## 📝 إضافة وظائف أمان مخصصة

### حماية من Brute Force

```php
<?php
require_once 'security.php';

$username = validateInput($_POST['username'] ?? '', 'username');
$password = $_POST['password'] ?? '';

if (!$username || !checkFailedAttempts($username)) {
    echo "❌ عدد محاولات كثير. حاول لاحقاً.";
    http_response_code(429);
    exit;
}

// محاولة تسجيل الدخول
$user = db()->fetchOne(
    "SELECT * FROM users WHERE username = ?",
    [$username]
);

if (!$user || !password_verify($password, $user['password'])) {
    recordFailedAttempt($username);
    echo "❌ اسم المستخدم أو كلمة المرور غير صحيحة";
    exit;
}

// نجحت محاولة تسجيل الدخول
clearFailedAttempts($username);
echo "✅ تم تسجيل الدخول بنجاح";
?>
```

---

## 🔐 حماية من XSS في Templates

### مثال: عرض بيانات المستخدم

```php
<?php
// المدخل من المستخدم (قد يحتوي على كود خطر)
$userName = $_POST['name'] ?? '';

// ❌ خطر - XSS
echo "<h1>مرحباً " . $userName . "</h1>";

// ✅ آمن - تنظيف
echo "<h1>مرحباً " . htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') . "</h1>";
?>
```

---

## 📤 حماية من File Upload

### مثال: تحميل صورة بشكل آمن

```php
<?php
require_once 'security.php';

if (!isset($_FILES['photo'])) {
    echo "❌ لا توجد صورة";
    exit;
}

// التحقق الآمن
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxSize = 5 * 1024 * 1024; // 5 MB

if (!validateUploadedFile($_FILES['photo'], $allowedTypes, $maxSize)) {
    echo "❌ الصورة غير صالحة أو كبيرة جداً";
    exit;
}

// تنظيف اسم الملف
$filename = sanitizeFilename($_FILES['photo']['name']);
$uploadPath = DIR_DATA . '/' . md5(time() . $filename) . '_' . $filename;

// التحقق من المسار آمن
if (!validateFilePath($uploadPath, DIR_DATA)) {
    echo "❌ مسار غير آمن";
    exit;
}

// تحميل الملف
if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)) {
    echo "✅ تم تحميل الصورة بنجاح";
} else {
    echo "❌ فشل تحميل الصورة";
}
?>
```

---

## 🔑 توليد وتخزين Tokens آمن

### توليد token آمن

```php
<?php
require_once 'utils.php';

// توليد token عشوائي آمن
$token = generateSecureToken(32);

// تخزين الـ token (مع hash)
$hashedToken = hash('sha256', $token);
$expiresAt = time() + (24 * 3600); // 24 ساعات

db()->insert('tokens', [
    'token' => $hashedToken,
    'user_id' => $userId,
    'expires_at' => $expiresAt
]);

// إرسال الـ token للمستخدم (بدون hash)
echo "التوكن: " . $token;
?>
```

### التحقق من token

```php
<?php
require_once 'utils.php';

$token = validateInput($_GET['token'] ?? '', 'alphanumeric', 64);

if (!$token) {
    echo "❌ توكن غير صالح";
    exit;
}

// البحث عن الـ token (مع hash)
$hashedToken = hash('sha256', $token);
$record = db()->fetchOne(
    "SELECT * FROM tokens WHERE token = ? AND expires_at > ?",
    [$hashedToken, time()]
);

if (!$record) {
    echo "❌ توكن غير صحيح أو منتهي الصلاحية";
    exit;
}

echo "✅ توكن صحيح";
?>
```

---

## 📊 تسجيل الأخطاء بشكل آمن

### مثال

```php
<?php
require_once 'config.php';

// ❌ خطر - تعرض المسار الكامل
error_log("Error in: " . __FILE__);

// ✅ آمن - استخدم دالة مخصصة
logError("User login failed", [
    'username' => $username,  // معلومة غير حساسة
    'ip' => $_SERVER['REMOTE_ADDR'],
    'timestamp' => time()
]);

// ✅ تفاصيل كاملة في السجل (في ملف آمن)
// data/errors.log سيحتوي على:
// [2026-09-01 10:30:45] User login failed | {"username": "john", "ip": "192.168.1.1", ...}
?>
```

---

## ✔️ قائمة التحقق للأمان

عند كل تعديل:
- [ ] هل أستخدم `validateInput()` للمدخلات؟
- [ ] هل استخدمت Prepared Statements؟
- [ ] هل أخفيت المعلومات الحساسة من الأخطاء؟
- [ ] هل تحققت من أنواع الملفات المرفوعة؟
- [ ] هل استخدمت `htmlspecialchars()` قبل العرض؟
- [ ] هل سجلت الأخطاء بشكل آمن؟

---

**آخر تحديث:** 2026-09-01
