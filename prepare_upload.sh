#!/bin/bash
# 🚀 Script لتجهيز الملفات للرفع
# Prepare files for uploading to hosting

echo "📦 تجهيز الملفات للرفع..."
echo ""

# إنشاء مجلد للملفات المُختارة
UPLOAD_DIR="./upload_package"
rm -rf $UPLOAD_DIR
mkdir -p $UPLOAD_DIR

echo "📋 نسخ الملفات المُختارة..."

# الملفات المعدّلة (Modified files)
cp config.php $UPLOAD_DIR/
cp database.php $UPLOAD_DIR/
cp telegram_api.php $UPLOAD_DIR/
cp index.php $UPLOAD_DIR/
cp utils.php $UPLOAD_DIR/
cp chat_handler.php $UPLOAD_DIR/
cp moods_handler.php $UPLOAD_DIR/

# الملفات الجديدة (New files)
cp security.php $UPLOAD_DIR/
cp .gitignore $UPLOAD_DIR/
cp .env.example $UPLOAD_DIR/

# ملفات التوثيق (Documentation)
cp FILES_TO_UPLOAD.md $UPLOAD_DIR/
cp FIX_TOKEN_ERROR.md $UPLOAD_DIR/
cp SOLUTION.txt $UPLOAD_DIR/

echo "✅ تم نسخ $(ls -1 $UPLOAD_DIR | wc -l) ملف"
echo ""

# إنشاء ZIP (إذا كان الأمر متاح)
if command -v zip &> /dev/null; then
    echo "📦 ضغط الملفات..."
    zip -r upload_package.zip $UPLOAD_DIR -q
    echo "✅ تم إنشاء: upload_package.zip ($(du -sh upload_package.zip | cut -f1))"
else
    echo "⚠️ لا يمكن ضغط - تطبيق zip غير مثبت"
fi

echo ""
echo "📋 قائمة الملفات المُختارة:"
echo "================================"
ls -lh $UPLOAD_DIR
echo "================================"
echo ""

echo "✅ جاهز للرفع!"
echo ""
echo "💡 تذكير:"
echo "   1. ✅ انسخ جميع الملفات من upload_package/"
echo "   2. ⚠️ لا تنسَ .env (الملف الحساسة - انسخه يدوياً)"
echo "   3. 🔒 احم .env: chmod 600 .env"
echo "   4. 🧪 اختبر: https://yourdomain.com/maker/test.php"
echo ""
