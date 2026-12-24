# MoodMaker — Telegram Bot Factory

يحتوي المشروع على مصنع بوتات تيليجرام وملفات `mood*.php` و`MAKrmof.php`. نقطة الدخول الحديثة `index.php` لبوت أساسي منفصل، وملفات مصنع البوتات legacy وغير مستدعاة منه.

## البنية الأساسية

- `config.php` — تحميل البيئة والإعدادات والسجلات ورؤوس الأمان.
- `database.php` — اتصال mysqli كسول مع Prepared Statements.
- `telegram_api.php` — عميل Telegram Bot API.
- `chat_handler.php` — الأوامر والرسائل وأزرار Callback.
- `moods_handler.php` — الرسائل والأزرار الخاصة بالحالات.
- `utils.php` و`security.php` — أدوات مساعدة وأمان.
- `index.php` — استقبال webhook والتحقق منه.
- `.env.example` — نموذج إعدادات خالٍ من الأسرار.

## الإعداد

```bash
cp .env.example .env
chmod 600 .env
```

املأ `.env` ببياناتك الخاصة فقط. لا تضع التوكنات أو كلمات المرور في `config.php` أو في Git. يجب تعبئة:

- بيانات قاعدة البيانات (`DB_USER`, `DB_PASS`, ...).
- `TELEGRAM_BOT_TOKEN` و`TELEGRAM_ADMIN_ID`.
- `WEBHOOK_SECRET`: قيمة عشوائية طويلة، مثال:

```bash
openssl rand -hex 32
```

يمكن ترك `ALLOWED_USER_IDS` فارغاً للسماح للجميع، أو تعبئته بقائمة IDs مفصولة بفاصلة.

## قاعدة البيانات

أنشئ قاعدة البيانات والجداول المطلوبة قبل استخدام `/stats` أو عمليات الحفظ. على الأقل:

```sql
CREATE DATABASE IF NOT EXISTS bot_maker;
USE bot_maker;

CREATE TABLE IF NOT EXISTS users (
    user_id BIGINT PRIMARY KEY,
    username VARCHAR(255),
    first_name VARCHAR(255),
    mood VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_interaction TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages_log (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    chat_id BIGINT NOT NULL,
    message_text TEXT,
    callback_data VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## إعداد Webhook بأمان

لا تستخدم `?tok=BOT_TOKEN__ADMIN_ID`. عيّن عنوان webhook عبر Telegram مع `secret_token` يساوي `WEBHOOK_SECRET`:

```php
require_once __DIR__ . '/telegram_api.php';
$telegram = new TelegramBot();
$telegram->setWebhook(
    'https://your-domain.com/index.php',
    ['message', 'callback_query'],
    WEBHOOK_SECRET
);
```

سترسل Telegram السر في header `X-Telegram-Bot-Api-Secret-Token`، ويتحقق `index.php` منه باستخدام `hash_equals`.

## الأوامر والاختبار

- `/start`, `/help`, `/stats`, `/settings`, `/admin` (للمسؤول).
- إرسال رقم من `1` إلى `604` لجلب صورة الصفحة عبر HTTPS.

```bash
php check_env.php       # فحص الإعدادات بدون عرض الأسرار
php test.php            # فحص تحميل الكلاسات فقط
php test.php --live     # اختبار DB وTelegram فعلياً
```

## ملفات مصنع البوتات والأمان

ملفات `mood1.php` إلى `mood36.php` و`admin.php` و`telegram.php` و`function.php` و`connect.php` و`Run.php` و`MAKrmof.php` و`ArMoF.php` تحتوي على مصنع البوتات وميزات legacy أخرى، وهي غير مستدعاة من `index.php`، ولا تُضمَّن في `upload_package` الذي يولّده `prepare_upload.sh`. أُضيف `legacy_guard.php` لمنع تشغيلها عبر الويب (HTTP 404)، ولا تشغّلها كمداخل عامة على الإنتاج؛ احتفظ بنسخة احتياطية قبل حذفها.

**مهم:** كانت هناك توكنات وكلمات مرور في ملفات متتبعة سابقاً. إزالتها من الشجرة الحالية لا تمسح تاريخ Git. يجب تدوير التوكنات وكلمة قاعدة البيانات إن كانت حقيقية، ثم عدم إعادة نشرها.
