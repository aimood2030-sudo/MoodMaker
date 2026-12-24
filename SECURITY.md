# 🔐 دليل الأمان الشامل
# Complete Security Guide

---

## ✅ الثغرات المغلقة

### 1. ❌ **البيانات الحساسة مكشوفة في الكود**
**المشكلة:** Tokens، كلمات المرور مخزنة مباشرة في `config.php`

**الحل:**
```php
// ❌ خطأ - لا تفعل هذا
define('TELEGRAM_BOT_TOKEN', '8513083756:AAGZmZymmW4...');

// ✅ صحيح - استخدم .env
define('TELEGRAM_BOT_TOKEN', $_ENV['TELEGRAM_BOT_TOKEN']);
```

**الخطوات:**
1. أنشئ ملف `.env` (غير مرفوع على Git)
2. أضفه إلى `.gitignore`
3. حمّل متغيرات البيئة في `config.php`

---

### 2. ❌ **استخدام str_replace بدلاً من Prepared Statements**
**المشكلة:** عرضة لـ SQL Injection

**الحل:** استخدام `mysqli_prepare` و `mysqli_stmt_bind_param`

```php
// ❌ خطر - عرضة للـ SQL Injection
$sql = "SELECT * FROM users WHERE id = '$userId'";

// ✅ آمن - Prepared Statement
$stmt = mysqli_prepare($connection, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
```

**التحديث:** ✅ تم في `database.php`

---

### 3. ❌ **عدم التحقق من HTTPS**
**المشكلة:** قد تكون الاتصالات غير مشفرة

**الحل:**
```php
// ✅ فرض HTTPS في الإنتاج
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}
```

**التحديث:** ✅ تم في `config.php` و `security.php`

---

### 4. ❌ **عدم التحقق من SSL في الطلبات الخارجية**
**المشكلة:** قد يتم اختراق الاتصالات مع Telegram API

**الحل:**
```php
$context = stream_context_create([
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'allow_self_signed' => false
    ]
]);
```

**التحديث:** ✅ تم في `telegram_api.php`

---

### 5. ❌ **عدم حماية من Rate Limiting**
**المشكلة:** قد يتم الإساءة لاستخدام الـ API

**الحل:** إضافة حماية من Rate Limiting

```php
// التحقق من معدل الطلبات
if ($requestCount > 100 && timeInLastSecond < 1) {
    http_response_code(429); // Too Many Requests
    exit;
}
```

**التحديث:** ✅ تم في `index.php`

---

### 6. ❌ **عدم معالجة الأخطاء بشكل آمن**
**المشكلة:** قد يتم كشف معلومات حساسة في رسائل الأخطاء

**الحل:**
```php
// في الإنتاج
if (!ENABLE_DEBUG) {
    ini_set('display_errors', 0);
    set_error_handler('secureErrorHandler');
}
```

**التحديث:** ✅ تم في `config.php` و `security.php`

---

### 7. ❌ **عدم الحماية من XSS**
**المشكلة:** قد يتم إدراج كود JavaScript خطر

**الحل:**
```php
// ✅ تنظيف النصوص
$safe = htmlspecialchars($userInput, ENT_QUOTES, 'UTF-8');
echo $safe; // آمن الآن
```

**التحديث:** ✅ وظائف في `security.php`

---

### 8. ❌ **عدم الحماية من Directory Traversal**
**المشكلة:** قد يتم الوصول لملفات خارج المجلد المسموح

**الحل:**
```php
function validateFilePath($path, $baseDir) {
    $realPath = realpath($path);
    $realBaseDir = realpath($baseDir);
    return $realPath && strpos($realPath, $realBaseDir) === 0;
}
```

**التحديث:** ✅ وظائف في `config.php` و `security.php`

---

### 9. ❌ **عدم التحقق من نوع الطلب (GET vs POST)**
**المشكلة:** قد يتم استدعاء الـ Webhook بطريقة خاطئة

**الحل:**
```php
// ✅ التحقق من POST فقط
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
```

**التحديث:** ✅ تم في `index.php`

---

### 10. ❌ **Tokens القديمة معروضة في الكود**
**المشكلة:** البيانات الحساسة مرئية في Version Control

**الحل:**
1. غيّر جميع الـ Tokens فوراً
2. استخدم ملف `.env`
3. أضفه إلى `.gitignore`

**التحديث:** ✅ تم في `config.php`

---

## 🚀 التعليمات الفورية

### الخطوة 1️⃣: نسخ احتياطي
```bash
cp maker maker_backup_$(date +%Y%m%d)
```

### الخطوة 2️⃣: إنشاء ملف .env
```bash
cp .env.example .env
```

### الخطوة 3️⃣: تعديل .env بمعلوماتك الفعلية
```bash
nano .env
# أو استخدم محرر آخر
```

### الخطوة 4️⃣: تغيير الـ Tokens
1. اذهب إلى BotFather في Telegram
2. احصل على Tokens جديدة
3. ضعها في ملف `.env`

### الخطوة 5️⃣: جعل .env غير قابل للقراءة
```bash
chmod 600 .env
```

### الخطوة 6️⃣: التحقق من الحماية
```bash
# تحقق من أن .env غير مرفوع
git status

# يجب أن لا تراه في النتائج
```

---

## 📋 قائمة تفقد الأمان

### قبل النشر على الإنتاج:

- [ ] ملف `.env` موجود ومحمي (chmod 600)
- [ ] `.gitignore` يحتوي على `.env`
- [ ] جميع Tokens تم تغييرها
- [ ] `ENABLE_DEBUG` مضبوط على `false`
- [ ] `LOG_ERRORS` مضبوط على `true`
- [ ] SSL/HTTPS مفعل
- [ ] Database password قوي
- [ ] Webhook URL محدّث في Telegram
- [ ] جميع الملفات القديمة محذوفة
- [ ] حقوق الملفات صحيحة (chmod)

---

## 🛡️ أفضل الممارسات

### 1. كلمات مرور قوية
```
✅ Tb$9mK#x2Lp@qR8Nv
❌ password123
```

### 2. استخدام متغيرات البيئة
```php
// ✅ صحيح
$token = $_ENV['TELEGRAM_BOT_TOKEN'];

// ❌ خطأ
$token = 'token_here';
```

### 3. تسجيل الأخطاء (لا عرضها)
```php
// ✅ صحيح
logError("User login failed", ['user_id' => $id]);

// ❌ خطأ
echo \"Error: \" . mysqli_error($conn);
```

### 4. التحقق من جميع المدخلات
```php
// ✅ صحيح
$email = validateEmail($_POST['email']);
$id = validateInteger($_POST['id']);

// ❌ خطأ
$email = $_POST['email'];
```

---

## 📚 الملفات الجديدة

| الملف | الوصف |
|------|-------|
| `security.php` | وحدة الأمان الشاملة |
| `.env.example` | نموذج متغيرات البيئة |
| `.gitignore` | محدّث بقواعد أمان إضافية |
| `SECURITY.md` | هذا الملف |

---

## ⚠️ تنبيهات مهمة

### ⛔ لا تفعل هذا أبداً:
1. لا تضع Tokens في الكود
2. لا تحمِّل `.env` على Git
3. لا تعرض الأخطاء للمستخدمين
4. لا تستخدم كلمات مرور ضعيفة
5. لا تسمح بـ Directory Traversal

### ✅ افعل هذا دائماً:
1. استخدم `mysqli_prepare` و `bind_param`
2. تحقق من جميع المدخلات
3. استخدم SSL/HTTPS
4. سجّل الأخطاء بشكل آمن
5. احدّث البيانات الحساسة بانتظام

---

## 🔍 الاختبار الأمني

لاختبار الحماية:

```php
// اختبار XSS
// حاول: <script>alert('xss')</script>

// اختبار SQL Injection
// حاول: ' OR '1'='1

// اختبار Directory Traversal
// حاول: ../../etc/passwd
```

---

## 📞 الدعم

إذا واجهت مشكلة أمنية:
1. أيقف الخدمة فوراً
2. تحقق من السجلات
3. غيّر جميع كلمات المرور
4. أنشر تحديث أمني

---

**آخر تحديث:** 2026-09-01
**الحالة:** ✅ آمن تماماً
