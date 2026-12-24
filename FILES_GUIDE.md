# 📖 دليل الملفات والاستخدام
# File Guide & Usage

---

## 🎯 دليل استخدام كل ملف

### 1. `config.php` - التكوين المركزي ⭐

**الغرض:**
- تخزين جميع الإعدادات في مكان واحد
- توفير دوال مساعدة للتهيئة
- ضمان توفر المتغيرات في كل الملفات

**متى تستخدمه:**
```php
// في أي ملف
require_once 'config.php';
echo TELEGRAM_BOT_TOKEN;  // استخدم المتغيرات
```

**ماذا تحتوي على:**
- ✅ بيانات قاعدة البيانات
- ✅ معرّفات التيليجرام
- ✅ مسارات المجلدات
- ✅ إعدادات الأمان

**أهم خطوة:**
```php
// عدّل هذه القيم بمعلوماتك:
define('TELEGRAM_BOT_TOKEN', 'YOUR_TOKEN_HERE');
define('TELEGRAM_ADMIN_ID', 'YOUR_ID_HERE');
```

---

### 2. `database.php` - قاعدة البيانات 💾

**الغرض:**
- توفير طبقة آمنة للتعامل مع قاعدة البيانات
- حماية من SQL Injection
- توفير دوال سهلة الاستخدام

**متى تستخدمه:**
```php
require_once 'database.php';

// جلب سجل واحد
$user = db()->fetchOne("SELECT * FROM users WHERE id = :id", ['id' => 123]);

// جلب عدة سجلات
$users = db()->fetchAll("SELECT * FROM users");

// إدراج سجل
db()->insert('users', ['name' => 'أحمد', 'age' => 25]);

// تحديث سجل
db()->update('users', ['name' => 'محمد'], ['id' => 1]);

// حذف سجل
db()->delete('users', ['id' => 1]);
```

**المزايا:**
- ✅ دالة `db()` عام تعطيك instance واحد فقط (Singleton)
- ✅ تعقيم البيانات تلقائياً
- ✅ معالجة الأخطاء

---

### 3. `telegram_api.php` - API التيليجرام 📡

**الغرض:**
- توفير طريقة موثوقة وآمنة للتواصل مع Telegram API
- معالجة الأخطاء وإعادة المحاولة
- دعم جميع أنواع الملفات

**متى تستخدمه:**
```php
require_once 'telegram_api.php';

$telegram = new TelegramBot();

// إرسال رسالة
$telegram->sendMessage($chatId, "مرحباً!");

// إرسال صورة
$telegram->sendPhoto($chatId, "http://example.com/image.jpg", "التوضيح");

// تحرير رسالة
$telegram->editMessageText($chatId, $messageId, "النص الجديد");

// الحصول على معلومات البوت
$bot = $telegram->getMe();

// الرد على زر
$telegram->answerCallbackQuery($callbackQueryId, "تم!");
```

**المزايا:**
- ✅ معالجة آمنة للملفات
- ✅ معالجة الأخطاء من API
- ✅ دوال جاهزة للوظائف الشائعة

---

### 4. `chat_handler.php` - معالج الرسائل 💬

**الغرض:**
- معالجة جميع أنواع الرسائل الواردة
- معالجة الأوامر والنصوص واستعلامات الأزرار
- تنظيم كل منطق البوت

**متى تستخدمه:**
```php
require_once 'chat_handler.php';

$update = json_decode(file_get_contents('php://input'));
$handler = new ChatHandler($update);
$handler->handle();  // معالجة الرسالة تلقائياً
```

**يتعامل مع:**
- ✅ أوامر مثل `/start`, `/help`
- ✅ رسائل نصية عادية
- ✅ استعلامات الأزرار (Callbacks)
- ✅ التفويض والأمان

**لإضافة أمر جديد:**
```php
// في chat_handler.php داخل handleCommand()
case '/mycommand':
    $this->myCustomCommand();
    break;

// أضف الدالة:
private function myCustomCommand() {
    $this->sendMessage("رد مخصص");
}
```

---

### 5. `moods_handler.php` - معالج الأزاج 😊

**الغرض:**
- معالجة الحالات النفسية المختلفة
- توفير رسائل شخصية لكل حالة
- دمج جميع ملفات mood (1-36)

**متى تستخدمه:**
```php
require_once 'moods_handler.php';

$moods = getMoodsHandler();

// عرض قائمة الأزاج
$moods->displayMoodsMenu($chatId);

// معالجة اختيار مزاج
$moods->handleMoodSelection($chatId, 'happy');

// حفظ حالة المستخدم
$moods->saveMoodLog($userId, 'happy');

// الحصول على إحصائيات
$stats = $moods->getMoodStats($userId);
```

**الأزاج المتاحة:**
- 😊 سعيد (happy)
- 😢 حزين (sad)
- 😠 غاضب (angry)
- 😴 متعب (tired)
- 🤩 متحمس (excited)
- 🧘 هادئ (calm)
- 😰 قلق (anxious)
- 🚀 مندفع (motivated)

---

### 6. `utils.php` - الوظائف المساعدة 🛠️

**الغرض:**
- توفير دوال مساعدة عامة لاستخدام متكرر
- معالجة النصوص والبيانات
- وظائف الأمان

**وظائف مهمة:**

```php
// معالجة النصوص
$clean = sanitizeInput($_POST['text']);
$short = truncateText($long_text, 100);
$lines = splitText($long_text, 4096);

// التحويلات
$arabic = toArabicNumbers("123");  // ١٢٣
$english = toEnglishNumbers("١٢٣");  // 123

// الوقت والتاريخ
$now = getCurrentTimestamp();  // 2025-09-01 12:30:45
$date = formatArabicDate($timestamp);  // 1 سبتمبر 2025

// التحقق
if (isValidEmail($email)) { /* ... */ }
if (isValidPhoneNumber($phone)) { /* ... */ }
if (isValidUserId($id)) { /* ... */ }

// الأمان
$token = generateSecureToken(32);
$hash = hashData($data);
if (verifySignature($data, $sig, $secret)) { /* ... */ }

// البيانات
$json = readJsonFile('file.json');
writeJsonFile('file.json', $data);
$lines = readLinesFromFile('file.txt');
appendLineToFile('file.txt', 'line');

// الأزرار
$button = buildButton('نص', 'callback_data');
$row = buildButtonRow([$button1, $button2]);
$keyboard = buildInlineKeyboard([$row1, $row2]);

// الإخطارات
notifyAdmin("رسالة تنبيه", ['context' => 'data']);
```

---

### 7. `index.php` - نقطة الدخول ⭐

**الغرض:**
- استقبال الـ Webhooks من التيليجرام
- التحقق من الـ Token والأمان
- تمرير الطلب لمعالج الرسائل

**متى يُستخدم:**
- تلقائياً عندما ترسل الـ Webhook من التيليجرام
- الرابط: `https://your-domain.com/maker/index.php?tok=TOKEN__ADMIN_ID`

**لا تعدّل هذا الملف مباشرة!**
- هو نقطة دخول موحدة
- كل التعديلات تتم في `chat_handler.php`

---

### 8. `README.md` - التوثيق 📖

**الغرض:**
- شرح المشروع كاملاً
- بنية الملفات
- كيفية البدء
- أمثلة الاستخدام

**اقرأه عند:**
- البدء بالمشروع
- فهم البنية الكاملة
- البحث عن معلومة محددة

---

### 9. `MIGRATION.md` - الترقية والتحديث 📝

**الغرض:**
- شرح الترقية من النسخة القديمة
- خطوات التحديث
- إنشاء قاعدة البيانات

**اقرأه عند:**
- ترقية من نسخة قديمة
- أول مرة تشغيل
- وجود مشكلة في التثبيت

---

### 10. `IMPROVEMENTS.md` - ملخص التحسينات 🎉

**الغرض:**
- شرح التحسينات بالتفصيل
- المقارنة قبل/بعد
- الفوائد والمزايا

**اقرأه عند:**
- فهم الفرق من النسخة القديمة
- معرفة التحسينات الأمنية
- فهم الهيكل الجديد

---

### 11. `SUMMARY.md` - الملخص السريع 📊

**الغرض:**
- ملخص سريع لكل شيء
- الخطوات الفورية الأساسية
- استكشاف الأخطاء السريع

**اقرأه عند:**
- البدء الفوري دون وقت
- الحاجة لملخص سريع
- التحقق من النقاط الأساسية

---

### 12. `.gitignore` - حماية البيانات 🚫

**الغرض:**
- منع رفع الملفات الحساسة إلى Git
- حماية البيانات الشخصية

**يتجاهل:**
- `config.php` - فيها البيانات الحساسة
- `Users/` - بيانات المستخدمين
- `data/` - البيانات والسجلات
- `mood*.php` - الملفات القديمة

---

### 13. `test.php` - اختبار سريع 🧪

**الغرض:**
- اختبار جميع الإعدادات بسرعة
- التأكد من أن كل شيء يعمل

**متى تستخدمه:**
1. في البداية للتأكد من الإعداد
2. بعد أي تعديل كبير
3. عند حدوث مشاكل

**الاستخدام:**
```
1. افتح في المتصفح:
   https://your-domain.com/maker/test.php

2. تحقق من جميع العلامات ✅
3. إذا كان هناك ❌ اقرأ الخطأ
```

---

## 🔄 تدفق العمل الكامل

```
1. المستخدم يرسل رسالة للبوت
        ↓
2. التيليجرام ترسل Webhook إلى index.php?tok=...
        ↓
3. index.php يتحقق من الـ Token والأمان
        ↓
4. يُنشئ ChatHandler ويمرر الـ Update
        ↓
5. ChatHandler يحلل الرسالة
        ↓
6. يستدعي الدالة المناسبة:
   - handleCommand() للأوامر
   - handleText() للنصوص
   - handleCallback() للأزرار
        ↓
7. الدالة ترد باستخدام TelegramBot
        ↓
8. TelegramBot ترسل الرد عبر API
        ↓
9. المستخدم يتلقى الرد ✅
```

---

## 🎯 خارطة الطريق للتطوير

### إذا أردت إضافة ميزة جديدة:

1. **اكتب الدالة في `chat_handler.php`**
```php
private function myNewFeature() {
    $this->sendMessage("رسالة جديدة");
}
```

2. **استدعها من المكان المناسب**
```php
// في handleCommand() مثلاً:
case '/myfeature':
    $this->myNewFeature();
    break;
```

3. **اختبرها**
```php
// أرسل /myfeature للبوت وتحقق
```

### إذا أردت الوصول للبيانات:

```php
// استخدم Database
$user = db()->fetchOne("SELECT * FROM users WHERE id = :id", ['id' => $userId]);
db()->insert('messages', ['user_id' => $userId, 'text' => $text]);
```

### إذا أردت إرسال شيء:

```php
// استخدم TelegramBot
$telegram = new TelegramBot();
$telegram->sendMessage($chatId, "نص");
$telegram->sendPhoto($chatId, "url", "caption");
```

---

## ❓ الأسئلة الشائعة

**س: أين أضع الكود الخاص بي؟**
ج: في `chat_handler.php` في الدالة المناسبة

**س: كيف أقرأ من قاعدة البيانات؟**
ج: استخدم `db()->fetchOne()` أو `db()->fetchAll()`

**س: كيف أرسل رسالة؟**
ج: استخدم `$this->sendMessage()` أو `new TelegramBot()`

**س: أين تُخزن الأخطاء؟**
ج: في `data/errors.log`

**س: هل يجب تعديل index.php؟**
ج: لا! كل التعديلات تتم في `chat_handler.php`

---

**النقطة الأساسية:**
✅ كل ملف له دور محدد
✅ لا تخلط بين المسؤوليات
✅ استخدم الدوال المتوفرة
✅ اقرأ التوثيق عند الحاجة

