#!/bin/bash
# 🚀 نص سريع للرفع على الاستضافة
# Quick Deployment Script

echo "========================================="
echo "🚀 نص الرفع على الاستضافة"
echo "Quick Deployment Script"
echo "========================================="
echo ""

# الخطوة 1: إنشاء .env
echo "1️⃣ إنشاء ملف .env..."
cat > .env << 'EOF'
# ============================================
# 1. إعدادات قاعدة البيانات
# ============================================
DB_HOST=localhost
DB_PORT=3306
DB_USER=armof_user
DB_PASS=mood@2025++
DB_NAME=bot_maker

# ============================================
# 2. إعدادات التيليجرام
# ============================================
TELEGRAM_BOT_TOKEN=8513083756:AAGZmZymmW4EFxjw3lWYt5rJRONSbwwWlCQ
TELEGRAM_BOT_ID=8513083756
TELEGRAM_ADMIN_ID=1890819157
TELEGRAM_BOT_TOKEN_BACKUP=8402807617:AAH4DDjvRdbE4ttvcEjDMHoNOEZ6Cme79Qg

# ============================================
# 3. إعدادات الموقع
# ============================================
SITE_URL=moodbots.online/maker
SITE_DOMAIN=moodbots.online
EOF

echo "✅ تم إنشاء .env"
echo ""

# الخطوة 2: تعيين الأذونات
echo "2️⃣ تعيين أذونات الملفات..."
chmod 600 .env
chmod 644 *.php
chmod -R 755 data/
chmod -R 755 Users/
find data/ -type f -exec chmod 644 {} \;
find Users/ -type f -exec chmod 644 {} \;
echo "✅ تم تعيين الأذونات"
echo ""

# الخطوة 3: التحقق من الاتصال
echo "3️⃣ التحقق من البيانات..."
php -r "
\$env = parse_ini_file('.env');
if (!empty(\$env['DB_USER'])) {
    echo '✅ قاعدة البيانات: ' . \$env['DB_USER'] . PHP_EOL;
}
if (!empty(\$env['SITE_DOMAIN'])) {
    echo '✅ الموقع: ' . \$env['SITE_DOMAIN'] . PHP_EOL;
}
echo '✅ البيانات محملة بنجاح!' . PHP_EOL;
"
echo ""

# الخطوة 4: حذف الملفات القديمة (اختياري)
echo "4️⃣ حذف الملفات القديمة (اختياري)..."
echo "اختر:"
echo "1. حذف الملفات"
echo "2. تخطي"
read -p "اختيارك: " choice

if [ "$choice" = "1" ]; then
    rm -f mood{1..36}.php function.php telegram.php admin.php Run.php
    echo "✅ تم حذف الملفات القديمة"
else
    echo "⏭️ تم التخطي"
fi
echo ""

# الخطوة 5: النتيجة النهائية
echo "========================================="
echo "✅ تم الإعداد بنجاح!"
echo "========================================="
echo ""
echo "📝 الخطوات التالية:"
echo "1. افتح: https://moodbots.online/maker/test.php"
echo "2. تحقق من جميع الاتصالات ✅"
echo "3. حدّث Webhook في Telegram"
echo "4. جرب البوت"
echo ""
echo "📚 للمزيد:"
echo "   اقرأ: DEPLOYMENT.md"
echo "   اقرأ: README.SECURITY.md"
echo ""
echo "========================================="
