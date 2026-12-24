<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");

include("admin.php");
if(isset($update->callback_query)){
$up = $update->callback_query;
$name = $up->from->first_name;
$id = $up->from->id;
$usem = "@".$up->from->username;
}
if(isset($update->message)){
$up = $update->message;
$name = $up->from->first_name;
$id = $up->from->id;
$usem = "@".$up->from->username;
}
if(!$sttings['wellcom']){
$start = "*
- بسم الله الرحمن الرحيم 

- اهلا بك في بوت القرآن الكريم
- يقوم البوت بجلب صفحات القرآن صفحة صفحة
- كل ما عليك هوه ارسال رقم الصفحة لاقوم بجلبه بشكل صورة لك .،
- ارسل الارقام باللغة الانكليزية (1.2..4..الخ)
-------------------------------*";
}else{
$start = str_replace(['##name','##username','##id'],[$name,$usem,$id],$sttings['wellcom']);
}
$toch = json_encode([ 
'inline_keyboard'=>[
[['text'=>"جلب نسخه 🗳" ,'callback_data'=>"geet"]],
[['text'=>"رجوع" ,'callback_data'=>"back"]],
]]);
if($data == "toch" and $toch !=null){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
"text"=>"*⚙: اهلا بك عزيزي 

في لوحه الاوامر ألخاصة لبوت القرآن
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}

$user = (bot('getme',[])->result->username);
$array = [
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• تصفح القرآن",'callback_data'=>"1🍋1"]]
];
foreach($sttings["azrari"] as $key => $value){
$a = $sttings["type"][$key];
if($a == "callback_data"){
$ar = $value;
}else{
$ar = $sttings["azrar"][$value]["text"];
}
$array[] = [['text'=>$value,$a=>$ar]];
}
 if($text == "/start"){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"http://www.daily-quran.com/static/quran.jpg",
'caption'=>"*
- بسم الله الرحمن الرحيم 

- اهلا بك في بوت القرآن الكريم
- يقوم البوت بجلب صفحات القرآن صفحة صفحة
- كل ما عليك هوه ارسال رقم الصفحة لاقوم بجلبه بشكل صورة لك .،
- ارسل الارقام باللغة الانكليزية (1.2..4..الخ)
-------------------------------*
",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode(['inline_keyboard'=>$array
])
]);
}
if($data == "back"){

bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"http://www.daily-quran.com/static/quran.jpg",
'caption'=>"*
- بسم الله الرحمن الرحيم 

- اهلا بك في بوت القرآن الكريم
- يقوم البوت بجلب صفحات القرآن صفحة صفحة
- كل ما عليك هوه ارسال رقم الصفحة لاقوم بجلبه بشكل صورة لك .،
- ارسل الارقام باللغة الانكليزية (1.2..4..الخ)
• يمكنك الاستماع الى السور ايضا
------‐------------------------
- نسألكم الدعاء 
-------------------------------*
",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
 if($data == "show"){

bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"http://www.daily-quran.com/static/quran.jpg",
'caption'=>"*
- بسم الله الرحمن الرحيم 

- اهلا بك في بوت القرآن الكريم
- يقوم البوت بجلب صفحات القرآن صفحة صفحة
- كل ما عليك هوه ارسال رقم الصفحة لاقوم بجلبه بشكل صورة لك .،
- ارسل الارقام باللغة الانكليزية (1.2..4..الخ)
-------------------------------*
",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"الانتقال الى الموقع",'url'=>"https://www.daily-quran.com/quran/page/1.jpg"]],
[["text"=>"سورة الفاتحة","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/001.mp3"],["text"=>"سورة البقرة","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/002.mp3"]],
[["text"=>"  سورة آل عمران","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/003.mp3"],["text"=>"سورة النساء","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/004.mp3"]],
[["text"=>"سورة المائدة","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/005.mp3"],["text"=>"سورة الأنعام","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/006.mp3"]],
[["text"=>"سورة الأعراف","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/007.mp3"],["text"=>"سورة الأنفال","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/008.mp3"]],
[["text"=>" سورة التوبة","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/009.mp3"],["text"=>"سورة يونس","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/010.mp3"]],
[["text"=>"  سورة هود","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/011.mp3"],["text"=>"سورة يوسف","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/012.mp3"]],
[["text"=>"سورة الرعد","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/013.mp3"],["text"=>"سورة إبراهيم","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/014.mp3"]],
[["text"=>"سورة النحل","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/016.mp3"],["text"=>"سورة الإسراء","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/017.mp3"]],
[["text"=>"سورة الكهف","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/018.mp3"],["text"=>"  سورة مريم","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/019.mp3"]],
[["text"=>"سورة طه","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/020.mp3"],["text"=>"سورة الأنبياء","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/021.mp3"]],
[["text"=>"سورة الحج","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/022.mp3"],["text"=>"سورة المؤمنون","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/023.mp3"]],
[["text"=>"سورة النّور","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/024.mp3"],["text"=>"سورة الفرقان","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/025.mp3"]],
[["text"=>"سورة الشعراء","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/026.mp3"],["text"=>"سورة النّمل","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/027.mp3"]],
[["text"=>"سورة القصص","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/028.mp3"],["text"=>"سورة العنكبوت","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/029.mp3"]],
[["text"=>"سورة الرّوم","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/030.mp3"],["text"=>"سورة لقمان","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/031.mp3"]],
[["text"=>"سورة السجدة","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/032.mp3"],["text"=>"سورة الأحزاب","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/033.mp3"]],
[["text"=>" سورة سبأ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/034.mp3"],["text"=>"سورة فاطر","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/035.mp3"]],
[["text"=>"سورة يس","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/036.mp3"],["text"=>"سورة الصافات","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/037.mp3"]],
[["text"=>"سورة ص","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/038.mp3"],["text"=>"سورة الزمر","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/039.mp3"]],
[["text"=>"سورة غافر","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/040.mp3"],["text"=>"سورة فصّلت","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/041.mp3"]],
[["text"=>"سورة الشورى","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/042.mp3"],["text"=>"سورة الزخرف","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/043.mp3"]],
[["text"=>"سورة الدّخان","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/044.mp3"],["text"=>"سورة الجاثية","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/045.mp3"]],
[["text"=>"سورة الأحقاف","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/046.mp3"],["text"=>"سورة محمد","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/047.mp3"]],
[["text"=>"سورة الفتح","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/048.mp3"],["text"=>"سورة الحجرات","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/049.mp3"]],
[["text"=>"سورة ق","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/050.mp3"],["text"=>"سورة الذاريات","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/051.mp3"],["text"=>"سورة الطور","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/052.mp3"]],[["text"=>"سورة الحجر","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/015.mp3"]],
[["text"=>"باقي السور","callback_data"=>"next"]],
[['text'=>"• تصفح القرآن",'callback_data'=>"1🍋1"]],

]
])
]);
}
if($data == "next"){

bot('sendMessage',[
'chat_id'=>$chat_id2,'message_id'=>$message_id2,
'text'=>"• تم استعراض جميع الايات المتبقية 
~ اضغط للاستمتاع 💡",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[["text"=>"سورة النجم ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/053.mp3"],["text"=>"سورة القمر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/054.mp3"]],
[["text"=>"سورة الرحمن ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/055.mp3"],["text"=>"سورة الواقعة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/056.mp3"]],
[["text"=>"سورة الحديد ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/057.mp3"],["text"=>"سورة المجادلة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/058.mp3"]],
[["text"=>"سورة الحشر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/059.mp3"],["text"=>"سورة الممتحنة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/060.mp3"]],
[["text"=>"سورة الصف ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/061.mp3"],["text"=>"سورة الجمعة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/062.mp3"]],
[["text"=>"سورة المنافقون ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/063.mp3"],["text"=>"سورة التغابن ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/064.mp3"]],
[["text"=>"سورة الطلاق ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/065.mp3"],["text"=>"سورة التحريم ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/066.mp3"]],
[["text"=>"سورة الملك ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/067.mp3"],["text"=>"سورة القلم ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/068.mp3"]],
[["text"=>"سورة الحاقة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/069.mp3"],["text"=>"سورة المعارج ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/070.mp3"]],
[["text"=>"سورة نوح ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/071.mp3"],["text"=>"سورة الجن ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/072.mp3"]],
[["text"=>"سورة المزّمّل ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/073.mp3"],["text"=>"سورة المدّثر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/074.mp3"]],
[["text"=>"سورة القيامة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/075.mp3"],["text"=>"سورة الإنسان ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/076.mp3"]],
[["text"=>"سورة المرسلات ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/077.mp3"],["text"=>"سورة النبأ ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/078.mp3"]],
[["text"=>"سورة النازعات ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/079.mp3"],["text"=>"سورة عبس ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/080.mp3"]],
[["text"=>"سورة التكوير ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/081.mp3"],["text"=>"سورة الإنفطار ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/082.mp3"]],
[["text"=>"سورة المطفّفين ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/083.mp3"],["text"=>"سورة الإنشقاق ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/084.mp3"]],
[["text"=>"سورة البروج ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/085.mp3"],["text"=>"سورة الطارق ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/086.mp3"]],
[["text"=>"سورة الأعلى ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/087.mp3"],["text"=>"سورة الغاشية ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/088.mp3"],["text"=>"سورة الفجر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/089.mp3"]],
[["text"=>"سورة البلد ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/090.mp3"],["text"=>"سورة الشمس ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/091.mp3"]],
[["text"=>"سورة الليل ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/092.mp3"],["text"=>"سورة الضحى ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/093.mp3"]],
[["text"=>"سورة الشرح ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/094.mp3"],["text"=>"سورة التين ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/095.mp3"]],
[["text"=>"سورة العلق ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/096.mp3"],["text"=>"سورة القدر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/097.mp3"]],
[["text"=>"سورة البينة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/098.mp3"],["text"=>"سورة الزلزلة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/099.mp3"]],
[["text"=>"سورة العاديات ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/100.mp3"],["text"=>"سورة القارعة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/101.mp3"]],
[["text"=>"سورة التكاثر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/102.mp3"],["text"=>"سورة العصر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/103.mp3"]],
[["text"=>"سورة الهمزة ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/104.mp3"],["text"=>"سورة الفيل ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/105.mp3"]],
[["text"=>"سورة قريش ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/106.mp3"],["text"=>"سورة الماعون ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/107.mp3"]],
[["text"=>"سورة الكوثر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/108.mp3"],["text"=>"سورة الكافرون ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/109.mp3"]],
[["text"=>"سورة النصر ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/110.mp3"],["text"=>"سورة المسد ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/111.mp3"]],
[["text"=>"سورة الإخلاص ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/112.mp3"],["text"=>"سورة الفلق ","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/113.mp3"]],
[["text"=>"سورة النّاس","url"=>"https://server7.mp3quran.net/basit/Almusshaf-Al-Mojawwad/114.mp3"]],
[['text'=>"• تصفح القرآن",'callback_data'=>"1🍋1"]],
[["text"=>"• رجوع ","callback_data"=>"back"]],
]
])
]);
}

if($text < 10){
$num = $text+1;
$null = $text-1;
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://www.daily-quran.com/static/pages/page-00$text.jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- الانتقال الى الموقع - ❤",'url'=>"https://www.daily-quran.com/quran/page/$text.jpg"]],
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• التالي",'callback_data'=>"1🍋$num"],['text'=>"• السابق",'callback_data'=>"1🍋$null"]],
[['text'=>"• رجوع",'callback_data'=>"back"]]
]
])
]);
}
if($text >= 10 and $text <100){
$num = $text+1;
$null = $text-1;
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://www.daily-quran.com/static/pages/page-0$text.jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/0$text.jpg"]],
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• التالي",'callback_data'=>"1🍋$num"],['text'=>"• السابق",'callback_data'=>"1🍋$null"]],
[['text'=>"• رجوع",'callback_data'=>"back"]]
]
])
]);
}
if($text >= 100){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://www.daily-quran.com/static/pages/page-$text.jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/$text.jpg"]],
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• التالي",'callback_data'=>"1🍋$num"],['text'=>"• السابق",'callback_data'=>"1🍋$null"]],
[['text'=>"• رجوع",'callback_data'=>"back"]]
]
])
]);
}
$exdata = explode("🍋",$data);
if($exdata[1] < 10 ){
$num = $exdata[1]+1;
$null = $exdata[1]-1;

bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://www.daily-quran.com/static/pages/page-00$exdata[1].jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/0$exdata[1].jpg"]],
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• التالي",'callback_data'=>"1🍋$num"],['text'=>"• السابق",'callback_data'=>"1🍋$null"]],
[['text'=>"• رجوع",'callback_data'=>"back"]]
]
])
]);}
if($exdata[1] >= 10 and $exdata[1] <100){
$num = $exdata[1]+1;
$null = $exdata[1]-1;

bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://www.daily-quran.com/static/pages/page-0$exdata[1].jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/0$exdata[1].jpg"]],
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• التالي",'callback_data'=>"1🍋$num"],['text'=>"• السابق",'callback_data'=>"1🍋$null"]],
[['text'=>"• رجوع",'callback_data'=>"back"]]

]
])
]);}
if($exdata[1] >= 100){
$num = $exdata[1]+1;
$null = $exdata[1]-1;

bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://www.daily-quran.com/static/pages/page-0$exdata[1].jpg",
'caption'=>"*- تم العرض  للعرض من داخل الموقع،
- اضغط على الزر من الاسفل  نسألكم الدعاء .
------------*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- الانتقال الى الموقع -❤",'url'=>"https://www.daily-quran.com/quran/page/0$exdata[1].jpg"]],
[['text'=>"• استمع الى القرآن",'callback_data'=>"show"]],
[['text'=>"• التالي",'callback_data'=>"1🍋$num"],['text'=>"• السابق",'callback_data'=>"1🍋$null"]],
[['text'=>"• رجوع",'callback_data'=>"back"]]
]
])
]);
}

if($data =="homeerxd"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>$start."\n".$makertext,'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
if($data == "what"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>" • *مرحبا بك في قسم رساله الترحيب* (/start) 🌾
- ستظهر هذه الرساله عند ارسال (/start) الى البوت الخاص بك   

• رسالة الترحيب : 

`".$GLOBALS['start']."`",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين الرساله",'callback_data'=>"pthi"],['text'=>"مسح الرساله",'callback_data'=>"delhi"]],
[['text'=>"رجوع" ,'callback_data'=>"back"]]
]])
]);
}
