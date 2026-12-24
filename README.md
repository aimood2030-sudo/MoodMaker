# 🤖 بوت القرآن الكريم - النسخة المحسّنة
Quran Bot - Improved Version

---

## 📋 نظرة عامة على المشروع

هذا المشروع عبارة عن بوت تيليجرام متخصص في توفير سور وآيات القرآن الكريم للمستخدمين.

### ✨ التحسينات الجديدة

✅ **هيكل منظم وواضح** - فصل الاهتمامات (Separation of Concerns)
✅ **أمان محسّن** - معالجة آمنة للبيانات والـ Tokens
✅ **كود نظيف** - إزالة التكرار والملفات الزائدة
✅ **معالجة أخطاء أفضل** - تسجيل وتتبع الأخطاء
✅ **قابلية الصيانة** - كود سهل الفهم والتطوير
✅ **دالة أداء** - معالجة أسرع وأكفأ للطلبات

---

## 📁 البنية الجديدة للمشروع

```
maker/
├── config.php              # 🔧 ملف التكوين الرئيسي المركزي
├── database.php            # 💾 معالج قاعدة البيانات (Singleton Pattern)
├── telegram_api.php        # 📡 معالج API التيليجرام
├── chat_handler.php        # 💬 معالج المحادثات والرسائل
├── moods_handler.php       # 😊 معالج الأزاج (دمج mood1-36.php)
├── utils.php               # 🛠️ وظائف مساعدة عامة
├── index.php               # 🎯 نقطة البداية الرئيسية (Webhook)
│
├── data/                   # 📦 مجلد البيانات
│   ├── errors.log          # 📝 سجل الأخطاء
│   ├── SETTINGS            # ⚙️ الإعدادات
│   ├── ArmOFx.json
│   ├── ARMOFzx.json
│   └── terbo.json
│
├── Users/                  # 👥 بيانات المستخدمين
│   ├── allUser.txt
│   ├── user.txt
│   ├── ArMoFF.json
│   └── ArMoFFCH.txt
│
├── armof/                  # 📂 مجلد إضافي
│
├── README.md               # 📖 هذا الملف
└── .gitignore             # 🚫 ملف تجاهل Git
```

---

## 🚀 كيفية البدء

### 1️⃣ **التثبيت والإعداد**

```bash
# 1. استنساخ أو تحميل المشروع
cd maker

# 2. تحديث ملف config.php بإعداداتك
# - تعديل قيم التيليجرام
# - إعدادات قاعدة البيانات
# - معرّفات المسؤولين

# 3. إنشاء قاعدة البيانات والجداول
# استخدم SQL التالي:
```

### 2️⃣ **إعدادات قاعدة البيانات**

```sql
-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS bot_maker;
USE bot_maker;

-- إنشاء جدول المشرفين والـ Bots
CREATE TABLE IF NOT EXISTS maker (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userbot VARCHAR(255) UNIQUE NOT NULL,
    info LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إنشاء جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    user_id BIGINT PRIMARY KEY,
    username VARCHAR(255),
    first_name VARCHAR(255),
    mood VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_interaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إنشاء جدول سجل الرسائل
CREATE TABLE IF NOT EXISTS messages_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    chat_id BIGINT NOT NULL,
    message_text TEXT,
    callback_data VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);
```

### 3️⃣ **تعيين الـ Webhook**

```bash
# استخدم هذا الرابط لتعيين الـ Webhook
https://your-domain.com/maker/index.php?tok=YOUR_BOT_TOKEN__YOUR_ADMIN_ID

# مثال:
https://moodbots.online/maker/index.php?tok=8399352361:AAE4pHUBAPXL5L-qW4LNdw-XDgOHiw1d3As__1890819157
```

---

## 📖 شرح الملفات الرئيسية

### 🔧 `config.php`
- **الوصف**: ملف التكوين المركزي للمشروع
- **يحتوي على**:
  - إعدادات قاعدة البيانات
  - معرّفات وـ Tokens التيليجرام
  - مسارات المجلدات
  - إعدادات الأمان والـ Debug

```php
// مثال على الاستخدام
define('TELEGRAM_BOT_TOKEN', 'YOUR_TOKEN');
define('TELEGRAM_ADMIN_ID', 'YOUR_ID');
```

### 💾 `database.php`
- **الوصف**: معالج قاعدة البيانات الآمن
- **يستخدم Singleton Pattern** لضمان instance واحد فقط
- **الوظائف**:
  - `fetchOne()` - جلب سجل واحد
  - `fetchAll()` - جلب جميع السجلات
  - `insert()` - إدراج سجل
  - `update()` - تحديث سجل
  - `delete()` - حذف سجل

```php
// مثال على الاستخدام
$db = Database::getInstance();
$user = $db->fetchOne("SELECT * FROM users WHERE user_id = :id", ['id' => 123]);
```

### 📡 `telegram_api.php`
- **الوصف**: معالج API التيليجرام الآمن
- **الوظائف الرئيسية**:
  - `sendMessage()` - إرسال رسالة
  - `sendPhoto()` - إرسال صورة
  - `editMessageText()` - تحرير رسالة
  - `getMe()` - الحصول على معلومات البوت

```php
// مثال على الاستخدام
$telegram = new TelegramBot();
$telegram->sendMessage($chatId, "مرحبا!");
$telegram->sendPhoto($chatId, "https://example.com/image.jpg", "التوضيح");
```

### 💬 `chat_handler.php`
- **الوصف**: معالج الرسائل والتفاعلات
- **يتعامل مع**:
  - الأوامر (Commands)
  - الرسائل النصية
  - استعلامات الأزرار (Callbacks)
  - التفويض والأمان

```php
// مثال على الاستخدام
$handler = new ChatHandler($update);
$handler->handle();
```

### 😊 `moods_handler.php`
- **الوصف**: معالج الأزاج (دمج ملفات mood1-36 السابقة)
- **يتضمن**:
  - 8 حالات نفسية مختلفة
  - رسائل شخصية لكل حالة
  - إحصائيات وتحليل النزعات

```php
// مثال على الاستخدام
$moods = getMoodsHandler();
$moods->displayMoodsMenu($chatId);
```

### 🛠️ `utils.php`
- **وظائف مساعدة متعددة**:
  - معالجة النصوص
  - التحويلات والصيغ
  - التحقق والتأكد
  - الأمان والتشفير

### 🎯 `index.php`
- **الوصف**: نقطة الدخول الرئيسية
- **تتعامل مع**:
  - استقبال الـ Webhooks من التيليجرام
  - التحقق من الـ Tokens
  - معالجة الأخطاء

---

## 🔒 ميزات الأمان

### 1. **التحقق من الـ Tokens**
```php
// التحقق من صحة الـ Token
if (!isValidToken($botToken)) {
    logError("Invalid token");
    exit;
}
```

### 2. **SQL Injection Prevention**
```php
// استخدام prepared statements
$db->escape($value); // تعقيم البيانات
```

### 3. **معالجة الأخطاء الآمنة**
```php
// تسجيل الأخطاء دون كشفها للمستخدمين
logError("Error Message", ['context' => 'data']);
```

### 4. **HTTPS Enforcement**
```php
// فرض استخدام HTTPS في الإنتاج
if (empty($_SERVER['HTTPS'])) {
    // إعادة التوجيه
}
```

---

## 📊 أمثلة على الاستخدام

### إرسال رسالة بسيطة
```php
require_once 'index.php';
$telegram->sendMessage(123456, "مرحبا! كيف حالك؟");
```

### معالجة أمر
```php
if ($messageText === '/start') {
    $chatHandler->commandStart();
}
```

### عرض قائمة الأزاج
```php
$moods = getMoodsHandler();
$moods->displayMoodsMenu($chatId);
```

### جلب بيانات المستخدم
```php
$db = Database::getInstance();
$user = $db->fetchOne("SELECT * FROM users WHERE user_id = :id", ['id' => $userId]);
```

---

## 🔄 المتغيرات البيئية

يُفضل استخدام متغيرات البيئة للبيانات الحساسة:

```php
// استخدام .env
define('TELEGRAM_BOT_TOKEN', getenv('TELEGRAM_BOT_TOKEN'));
define('DB_PASS', getenv('DB_PASSWORD'));
```

---

## 📝 سجل التغييرات

### النسخة 2.0 (الحالية)
- ✅ إعادة هيكلة كاملة للمشروع
- ✅ دمج ملفات mood المتكررة
- ✅ تحسين الأمان
- ✅ إضافة نظام logging محسّن
- ✅ توثيق شامل

### النسخة 1.0 (السابقة)
- أساس المشروع الأول

---

## 🐛 استكشاف الأخطاء

### فحص سجل الأخطاء
```bash
tail -f data/errors.log
```

### تفعيل وضع الـ Debug
```php
// في config.php
define('ENABLE_DEBUG', true);
```

### اختبار الـ Webhook
```bash
curl -X POST https://your-domain.com/maker/index.php?tok=TOKEN__ID \
  -H "Content-Type: application/json" \
  -d '{"update_id": 1, "message": {"text": "/start"}}'
```

---

## 📞 الدعم والمساعدة

### للمزيد من المعلومات:
- 📖 [وثائق Telegram Bot API](https://core.telegram.org/bots/api)
- 💻 [دليل PHP](https://www.php.net/manual/en/index.php)
- 🔍 [MySQL Documentation](https://dev.mysql.com/doc/)

---

## 📄 الترخيص

هذا المشروع مفتوح المصدر ومتاح للاستخدام الحر.

---

**آخر تحديث**: 2025-09-01
**الإصدار**: 2.0
**الحالة**: 🟢 جاهز للإنتاج

