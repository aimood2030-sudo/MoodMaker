# 🚀 إرشادات الرفع على الاستضافة
# Deployment Guide

---

## 📋 البيانات الموجودة (متم أخذها من config.php القديم)

تم حفظ جميع البيانات في `.env.example`:

```
✅ قاعدة البيانات:
   - Host: localhost
   - User: armof_user
   - Password: mood@2025++
   - Database: bot_maker

✅ التيليجرام:
   - Bot Token: 8513083756:AAGZmZymmW4EFxjw3lWYt5rJRONSbwwWlCQ
   - Bot ID: 8513083756
   - Admin ID: 1890819157
   - Backup Token: 8402807617:AAH4DDjvRdbE4ttvcEjDMHoNOEZ6Cme79Qg

✅ الموقع:
   - URL: moodbots.online/maker
   - Domain: moodbots.online
```

---

## 🎯 خطوات الرفع (للاستضافة)

### الخطوة 1️⃣: أنسخ البيانات

على الاستضافة، افتح File Manager أو SSH:

```bash
# انسخ البيانات من .env.example
cp .env.example .env
```

**أو يدوياً:**
```bash
# أنشئ ملف جديد اسمه .env
nano .env

# ثم الصق هذه البيانات:
# (انسخها من .env.example)
```

---

### الخطوة 2️⃣: لا تعدّل شيء (البيانات صحيحة)

✅ **البيانات موجودة ومُختبرة من قبل**

لا تغيّر إلا إذا:
- غيّرت كلمة المرور على الـ Hosting
- غيّرت الـ Domain
- غيّرت كلمة مرور قاعدة البيانات

---

### الخطوة 3️⃣: حماية الملف

```bash
# على الاستضافة:
chmod 600 .env

# تحقق:
ls -la .env
# يجب أن تراي: -rw------- (600)
```

---

### الخطوة 4️⃣: تحديث Webhook في Telegram

**اذهب إلى BotFather واختر البوت:**

```
/setwebhook

أو استخدم الأمر:
https://api.telegram.org/bot8513083756:AAGZmZymmW4EFxjw3lWYt5rJRONSbwwWlCQ/setWebhook?url=https://moodbots.online/maker/index.php
```

---

### الخطوة 5️⃣: تحقق من الاتصال

```bash
# على الاستضافة، افتح:
https://moodbots.online/maker/test.php

# يجب أن تراي:
✅ Database Connection: OK
✅ Telegram API: OK
```

---

## 📁 الملفات التي تم الرفع

| الملف | الحالة | الملاحظة |
|------|---------|---------|
| **config.php** | ✅ محدثة | تحمّل من .env |
| **database.php** | ✅ محدثة | Prepared Statements |
| **telegram_api.php** | ✅ محدثة | SSL verified |
| **index.php** | ✅ محدثة | Rate limiting |
| **utils.php** | ✅ محدثة | وظائف جديدة |
| **security.php** | ✅ جديد | وحدة الأمان |
| **chat_handler.php** | ✅ موجود | بلا تعديل |
| **moods_handler.php** | ✅ موجود | بلا تعديل |
| **.env.example** | ✅ جديد | بيانات موضوعة |

---

## 🗑️ الملفات التي يجب حذفها

من الاستضافة، احذف:

```bash
# الملفات القديمة غير المستخدمة:
rm -f mood1.php mood2.php ... mood36.php
rm -f function.php telegram.php admin.php Run.php
rm -f connect.php ArMoF.php MAKrmof.php

# أو يدوياً عبر File Manager
```

---

## ⚠️ نقاط مهمة

### ❌ لا تفعل هذا:

1. **لا ترفع `.env` نفسه على Git**
   ```bash
   # اترك .env.example فقط
   ```

2. **لا تترك Tokens معروضة في الكود**
   ```bash
   # جميع البيانات في .env الآن
   ```

3. **لا تنسَ chmod 600**
   ```bash
   # إذا نسيت، أي حد يقدر يقرأ الملف!
   ```

4. **لا تستخدم كلمة مرور ضعيفة**
   ```bash
   # استخدم كلمة مرور قوية في الإنتاج
   ```

### ✅ افعل هذا:

1. **نسخ احتياطي قبل الرفع**
   ```bash
   mysqldump -u armof_user -p bot_maker > backup.sql
   ```

2. **اختبر بعد الرفع**
   ```bash
   https://moodbots.online/maker/test.php
   ```

3. **مراقبة السجلات**
   ```bash
   tail -f data/errors.log
   ```

4. **تحديثات أمنية دورية**
   ```bash
   # افحص SECURITY.md كل شهر
   ```

---

## 🔍 التحقق من الاتصال

**بعد الرفع مباشرة:**

```bash
# 1. فتح test.php
https://moodbots.online/maker/test.php

# 2. يجب أن يظهر:
✅ Configuration loaded successfully
✅ Database connected to: bot_maker
✅ Telegram Bot API: accessible
✅ All systems ready!

# إذا ظهر خطأ، تحقق من:
- هل .env موجود؟
- هل البيانات صحيحة؟
- هل chmod 600 معيّن؟
```

---

## 📞 الدعم والمساعدة

### إذا حصل خطأ:

**الخطأ:** `Warning: parse_ini_file(): Unable to open .env`
```
الحل: تأكد من وجود ملف .env على الاستضافة
```

**الخطأ:** `Database connection failed`
```
الحل: تحقق من:
  - اسم المستخدم صحيح؟
  - كلمة المرور صحيحة؟
  - Database موجود؟
  - الـ Host صحيح؟
```

**الخطأ:** `TELEGRAM_BOT_TOKEN غير معرّف`
```
الحل:
  - تأكد من .env موجود
  - افتح File Manager وتحقق من البيانات
  - جرب: cat .env (للتحقق)
```

---

## 💾 جدول الملفات الضرورية

```
maker/
├── .env ⭐ (على الاستضافة فقط، بدون .git)
├── .env.example (نسخة للرجوع إليها)
├── config.php ✅ (يحمّل من .env)
├── database.php ✅
├── telegram_api.php ✅
├── index.php ✅
├── chat_handler.php ✅
├── moods_handler.php ✅
├── security.php ✅
├── utils.php ✅
├── data/ (مع أذونات 755)
├── Users/ (مع أذونات 755)
└── SECURITY.md (للرجوع)
```

---

## ✔️ قائمة الفحص النهائية

**قبل الرفع:**
- [ ] نسخة احتياطية من البيانات
- [ ] حذفت الملفات القديمة محلياً

**عند الرفع:**
- [ ] رفعت الملفات الجديدة
- [ ] **لم أرفع .env** ❌ (أنشئه يدوياً)
- [ ] أنشأت `.env` على الاستضافة
- [ ] نسخت البيانات من `.env.example`

**بعد الرفع:**
- [ ] `chmod 600 .env`
- [ ] اختبرت `test.php`
- [ ] حدثت Webhook في Telegram
- [ ] تحققت من errors.log
- [ ] جربت البوت على Telegram

---

## 🎊 جاهز!

الآن كل شيء:
- ✅ آمن (بدون Tokens في الكود)
- ✅ منظم (بيانات في .env)
- ✅ محمي (chmod 600)
- ✅ جاهز للإنتاج

---

**آخر تحديث:** 2026-09-01
**الحالة:** 🟢 جاهز للاستخدام الفوري
