<?php
require_once __DIR__ . '/legacy_guard.php';

// إعدادات المطور
$admin_id = getenv('TELEGRAM_ADMIN_ID') ?: ''; // Configure through the environment
$site_url = "moodbots.online"; // رابط موقعك الجديد

$js = json_decode(file_get_contents("js.json"),1);
$set = json_decode(file_get_contents("set.json"),1) ?? NULL;

function save($arr){
    file_put_contents("js.json",json_encode($arr,128|34|256));
}

// يبدأ العمل عند فتح الرابط وكتابة ?text=go
if($text == "go"){
    if(!$js["start"]){
        $js["start"]=0;
        $js["end"]=30; // عدد البوتات في كل دفعة
        save($js);
    }

    // جلب التوكنات من ملف Botat.txt في موقعك أنت
    // تأكد أن ملف Botat.txt موجود في نفس المجلد وفيه توكنات
    $tokenn = explode("\n",file_get_contents("https://$site_url/maker/Botat.txt"));
    
    for($i=$js["start"]; $i<=$js["end"]; $i++){
        if(empty($tokenn[$i])) continue; // تخطي الأسطر الفارغة

        // فحص الويب هوك الحالي للبوت
        $json = json_decode(file_get_contents("https://api.telegram.org/bot".$tokenn[$i]."/getWebhookInfo"),1);

        // هنا نعدل الرابط ليكون على استضافتك الجديدة
        // يفترض الكود أن البوت مربوط بملف اسمه armof.php (يمكنك تعديله حسب ملفاتك)
        $link = "https://$site_url/maker/armof.php?tok=".$tokenn[$i]."__$admin_id";
        
        // إرسال تقرير لك
        bot('sendmessage',[
            'chat_id'=>$admin_id,
            'text'=>"🔄 جاري تحديث البوت رقم $i \n🔗 الرابط الجديد: $link"
        ]);

        // تنفيذ الويب هوك الجديد
        file_get_contents("https://api.telegram.org/bot".$tokenn[$i]."/setwebhook?url=".$link."&allowed_updates=".json_encode(["message","chat_member","my_chat_member","chat_memberchat_join_request","pre_checkout_query","poll","poll_answer","chosen_inline_result","callback_query","shipping_query","channel_post","edited_channel_post","inline_query","callback_query","shipping_query","chosen_inline_result","chosen_inline_result","my_chat_member","pre_checkout_query","callback_query","chat_join_request","chat_member"]));

        // نظام الدفعات (عشان السيرفر ميعلقش)
        if($i >= $js["end"]){
            $js["start"]=$js["end"];
            $js["end"]+=30;
            save($js);
            sleep(3); // استراحة 3 ثواني
            // إعادة توجيه الصفحة لتكملة الباقي
            echo "<meta http-equiv='refresh' content='0;url=?text=go'/>";
            exit;
        }
    }
}

// لتصفير العداد والبدء من جديد
if($text == "un"){
    unlink("js.json");
    echo "تم تصفير العداد.";
}
?>