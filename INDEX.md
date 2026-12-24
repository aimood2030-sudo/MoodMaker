# دليل المشروع

 ابدأ من `README.md` للشرح الكامل.

## ملفات التشغيل

| الملف | المهمة |
|---|---|
| `index.php` | نقطة دخول webhook |
| `config.php` | الإعدادات وتحميل `.env` |
| `database.php` | طبقة قاعدة البيانات |
| `telegram_api.php` | عميل Telegram API |
| `chat_handler.php` | معالجة الرسائل والأوامر |
| `moods_handler.php` | معالج الحالات |
| `utils.php` | أدوات مساعدة |
| `security.php` | دوال الأمان |

## إعداد وتشغيل

1. انسخ `.env.example` إلى `.env` واملأ القيم الخاصة بك.
2. أنشئ جداول قاعدة البيانات كما في `README.md`.
3. شغّل `php check_env.php` و`php test.php`.
4. عيّن webhook مع `secret_token` مساوياً لـ `WEBHOOK_SECRET`.

## نشر آمن

`prepare_upload.sh` ينشئ `upload_package/` فقط بالملفات الأساسية ولا ينسخ `.env` أو ملفات legacy. `deploy.sh` لا يكتب أي بيانات حساسة ولا يستبدل `.env` موجوداً.

## أمان

لا ترفع `.env` أو ملفات التشغيل `settings` و`free.txt` أو بيانات `data/` و`Users/`. راجع `SECURITY.md` ودوّر أي توكن ظهر في تاريخ Git.
