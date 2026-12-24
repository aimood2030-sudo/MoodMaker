<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");

require("admin.php");

$db = mysqli_connect($Host, $UserName, $PassWord, $DBName);
if($db){echo "true";}else{echo "false";}

function myss($key, $type, $value = null){
global $db;
if($type == "Get"){
$value = mysqli_fetch_assoc(mysqli_query($db, "SELECT info FROM maker WHERE userbot='$key'"));
$value = $value['info'];
}else{
mysqli_query($db, "UPDATE maker SET info='$value' WHERE userbot='$key'");
$value = true;
}
return $value;
}

$sttingst = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM maker WHERE userbot ='$botIDD'"));

$dbTokens = json_decode(myss($botID,"Get"),true);

if(!$sttingst){
mysqli_query($db,"INSERT INTO maker(userbot,info) VALUES ('$botIDD','')");
}

$dbTokens = json_decode(myss($botIDD,"Get"),true);
function saver($arr){
$botID = $GLOBALS["botIDD"];
$db = $GLOBALS["db"];
$Waw = json_encode($arr);
$Waw = mysqli_real_escape_string($db,$Waw);
myss($botID, "Set", $Waw);
}
$update = json_decode(file_get_contents('php://input'));
$message = $update->message; 
$chat_id = $message->chat->id;
$from_id = $update->message->from->id; 
$name = $message->from->first_name;
$text = $message->text;
$mid = $message->message_id;
$name2 = $update->callback_query->from->first_name; 
$message_id2 = $update->callback_query->message->message_id;
$chat_id2 = $update->callback_query->message->chat->id;
$from_id2 = $update->callback_query->from->id;
$message_id = $update->callback_query->message->message_id; 
$data = $update->callback_query->data;
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo"); 
$info_tokens = json_decode($info_token);
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
$id = $message->from->id;
$text = $message->text;
$chat_id = $message->chat->id;
$user = $message->from->username;
$message = $update->message;
$chat_id = $message->chat->id;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $message->message_id;
$data = $update->callback_query->data;
$name = $update->message->from->first_name;
$from_id = $update->message->from->id;
$from_id2 = $update->callback_query->from->id;
$tc = $update->message->chat->type;
$data = $update->callback_query->data;
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo"); 
$info_tokens = json_decode($info_token);
$sttingss = count($sttings['sttings']);
mkdir("data");
if(!$sttings["makerish"]){
$sttings["makerish"] = "✅";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if(!$sttings["hoko"]){
$sttings["hoko"] = "✅";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if(!$sttings["mker2hoko"]){
$sttings["mker2hoko"] = $userm;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(!$sttings["ishon"]){
$sttings["ishon"] = "✅";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}elseif(!$sttings["freelist"]){
$sttings["freelist"] = "✅";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(!$sttings["devish"]){
$sttings["devish"] = $admin;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
$istrak = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$bbid'"));
if(!$istrak){
mysqli_query($db,"INSERT INTO bot(userbot,info) VALUES ('$bbid','')");
}
$coin = count($sttings['bots']);
$rip = " البوتات المصنوعة : ".$coin;
$toch = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين قناة اشتراك اجباري",'callback_data'=>"setchmaker"]],
[['text'=>"الاشتراك الاجباري : ".$sttings["makerish"],'callback_data'=>"5#makerish"],['text'=>"اشعارات الاشتراك : ".$sttings["ishon"],'callback_data'=>"5#ishon"]],
[['text'=>"تعين حساب التواصل",'callback_data'=>"setdevish"]],
[['text'=>"الاشتراك المدفوع : ".$sttings["freelist"],'callback_data'=>"5#freelist"]],
[['text'=>"تعين كليشة ( Help )",'callback_data'=>"helmake"]],
[['text'=>"حقوق الصانع : ".$sttings["hoko"],'callback_data'=>"5#hoko"]],
[['text'=>"جلب نسخه للصانع ⁦🗳️⁩" ,'callback_data'=>"geet"]],
[['text'=>" البوتات المصنوعة :  ".$coin,'callback_data'=>"z"],['text'=>"الاحصائيات" ,'callback_data'=>"countall"]],
[['text'=>"رجوع",'callback_data'=>"back"]],
]]);
$ishm = explode("#",$data);
if($ishm[0] == "5"){
if($sttings[$ishm[1]] !="✅"){
$im = "✅";}
else
{
$im = "❌";}
$sttings[$ishm[1]] = $im;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
$toch = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين قناة اشتراك اجباري",'callback_data'=>"setchmaker"]],
[['text'=>"الاشتراك الاجباري : ".$sttings["makerish"],'callback_data'=>"5#makerish"],['text'=>"اشعارات الاشتراك : ".$sttings["ishon"],'callback_data'=>"5#ishon"]],
[['text'=>"تعين حساب التواصل",'callback_data'=>"setdevish"]],
[['text'=>"الاشتراك المدفوع : ".$sttings["freelist"],'callback_data'=>"5#freelist"]],
[['text'=>"تعين كليشة ( Help )",'callback_data'=>"helmake"]],
[['text'=>"جلب نسخه للصانع ⁦🗳️⁩" ,'callback_data'=>"geet"]],
[['text'=>" البوتات المصنوعة :  ".$coin,'callback_data'=>"z"],['text'=>"الاحصائيات" ,'callback_data'=>"countall"]],
[['text'=>"رجوع",'callback_data'=>"back"]],
]]);
bot('editMessageReplyMarkup',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
if($text  and $sttings["data"] == "setdevish"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• تم الحفظ بنجاح *
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings["deveishtart"] = $text;
$sttings["data"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($data == "setdevish"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل معرفك او معرف بوت التواصل الخاص بك . 
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings["data"] = "setdevish";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($data == "relhelp"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم استرجاع الكليشة الافتراضية 
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
unset($sttings["helmakehelp"]);
$sttings["data"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($text  and $sttings["data"] == "helmake"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• تم الحفظ بنجاح *
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings["helmakehelp"] = $text;
$sttings["data"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($data == "helmake"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل الكليشة الان ( يمكنك استخدام الماركدوان ) .
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[[['text'=>'• استرجاع الكليشة الافتراضية ','callback_data'=>'relhelp']],
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings["data"] = "helmake";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($data == "z"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• لا يمكنك عمل ذالك !!*

- يجب ان يتم صنع على القليل 50 بوت في الصانع لكي يمكنك فعل ذالك",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
}
if(preg_match('/@(.*?)/',$text)  and $sttings["data"] == "setchmaker"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• تم الحفظ بنجاح [$text]
• تاكد ان البوت ادمن في القناة*
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings["setchmaker"] = $text;
$sttings["Apisetchmaker"] = $API_KEY;
$sttings["devish"] = $admin;
$sttings["data"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($data == "setchmaker"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• اولا قم برفع البوت ادمن في قناتك 🌟*

*• ومن ثمه قم بارسال معرف القناة فقط * ( ارسل معرف القناة بشكل يوزر وليس رابط )
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings["data"] = "setchmaker";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}

if($data == "toch" and $toch !=null){
if(!$sttings["setchmaker"]){
$chano = "لايوجد قناة";
}else{
$chano = $sttings["setchmaker"];
}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
"text"=>"• مرحبا بك في لوحه تحكم في الصانع الخاص بك 

- يمكنك تعين قناة اشتراك اجباري على جميع البوتات المصنوعه
- يمكنك تفعيل وتعطيل الاشتراك

- اذاعه لجميع مستخدمين البوتات المصنوعه مره واحده كل ساعه

- تعين حساب التواصل : لكي يتواصل معك من يريد نسخه مدفوعه من الصانع

- الاشتراك المدفوع ( مفعل - معطل ) : يمكنك اخفاء او اظهار زر الاشتراك المدفوع

- (اضافه / مسح) اشتراك مدفوع : يمكنك بيع نسخ مدفوعه للمستخدمين من خلالها

- اشتراك مدفوع مجانا ( مفعل - معطل ) : سوف يحصل كل شخص صنع بوت جديد على 24 ساعه بدون علانات

- عموله الارباح : 150 

- عمله دفع الارباح : باي بال

• اختر من الازرار .

• قناة الاشتراك الاجباري  : $chano",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$user = (bot('getme',[])->result->username);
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
$start = "*- اهلا بك عزيزي .
- في بوت مصنع البوتات المتميز.
- يمكنك صناعة مجموعة من البوتات مجانا.
------------------------------*";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}

if($data == "isiellbot"){
if(!$sttings["deveishtart"]){
$iseilllist = "مرحبا بك في قسم النسخة المدفوعة

- يمكنك الاشتراك من خلال التواصل مع مطور البوت : لا يوجد حساب
- الاشتراك ليس مجاني ويتم الدفع شهريا .

~~~~~~~~~~~~~

يمكنك الحصول على المميزات التالية :

1. حذف اي حقوق للصانع في جميع البوتات 
2. ايقاف ظهور اي اعلانات في جميع البوتات 
3. تشغيل جميع البوتات على خوادم اسرع ";
}else{
$iseilllist = "مرحبا بك في قسم النسخة المدفوعة

- يمكنك الاشتراك من خلال التواصل مع مطور البوت : ".$sttings["deveishtart"]."
- الاشتراك ليس مجاني ويتم الدفع شهريا .

~~~~~~~~~~~~~

يمكنك الحصول على المميزات التالية :

1. حذف اي حقوق للصانع في جميع البوتات 
2. ايقاف ظهور اي اعلانات في جميع البوتات 
3. تشغيل جميع البوتات على خوادم اسرع ";
}
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$iseilllist",'disable_web_page_preview'=>"true",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع '🔙،",'callback_data'=>'home']],
]])
]);
}
if($sttings["freelist"] == "✅"){
$strartmaker = [
[['text'=>' صنع بوت جديد','callback_data'=>'bots']],
[['text'=>'HELP ','callback_data'=>'help'],['text'=>'قائمه بوتاتك','callback_data'=>'mybots']],
[['text'=>' النسخة المدفوعة ','callback_data'=>'isiellbot']],
];
}else{
$strartmaker = [
[['text'=>'صنع بوت جديد','callback_data'=>'bots']],
[['text'=>'HELP ','callback_data'=>'help'],['text'=>' قائمه بوتاتك ','callback_data'=>'mybots']],
];
}
$array = $strartmaker;
foreach($sttings["azrari"] as $key => $value){
$a = $sttings["type"][$key];
if($a == "callback_data"){
$ar = $value;
}else{
$ar = $sttings["azrar"][$value]["text"];
}
$array[] = [['text'=>$value,$a=>$ar]];
}

$SEETINNG = json_decode(file_get_contents("data/SETTINGS"),1);
function SaveSeting($arr){
file_put_contents("data/SETTINGS",json_encode($arr,448));
}

if(!$sttings["devish"]){
$sttings["devish"] = $admin;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($text == "/start"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
$start
$makertext 
",'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode(['inline_keyboard'=>$array])
]);
unset($SEETINNG["x$chat_id"]);
unset($SEETINNG["$chat_id"]); 
 SaveSeting($SEETINNG);
}
if($data == 'help'){
if(!$sttings["helmakehelp"]){
$HELmk = "*: مرحبآ بك في مصنع البوتات المتطور .

------------------
: كيفيه_صنع_توكن.
------------------*
1- تدخل لبوت فاذر (`@BotFather`).
2- ترسل الامر  (`/newbot`).
3- راح يطلب منك اسم بوتك الي راح تسويه .
4- وراها معرف بوتك واجباري نهاية المعرف كلمه (`bot`).
5- بعدها راح تطلع كليشة بيها توكن ينسخ ويرسل للصانع.
*------------------*
- BOTFATHER USER ( @BOTFATHER ).
☑ CHOSE ( /newbot ).
*------------------*";
}else{
$HELmk = $sttings["helmakehelp"];
}
bot('editMessageText',['chat_id'=>$chat_id2,'message_id'=>$message_id2,'text'=>"
$HELmk
",'parse_mode'=>"markdown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>'رجوع','callback_data'=>'home']],
]])
]);
}
if($data == 'cancle'){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$start",'parse_mode'=>'markdown',
'reply_markup'=>json_encode(['inline_keyboard'=>$array])
]);
unset($SEETINNG["x$chat_id2"]);
unset($SEETINNG["$chat_id2"]); 
 SaveSeting($SEETINNG);
}
if($data == "bots" ){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*
📊- اهلا بك في قائمة البوتات
✅- اختر بوت لاقوم بانشائة لك عزيزي ...
---------------------------*
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' القرآن الكريم ','callback_data'=>'addbot⏳️42']],
[['text'=>' الابراج ','callback_data'=>'addbot⏳️13'],['text'=>' خيره ','callback_data'=>'addbot⏳️9']],
[['text'=>' سمسمي ','callback_data'=>'addbot⏳️2'],['text'=>' تواصل ','callback_data'=>'addbot⏳️3']],
[['text'=>' صيغ ','callback_data'=>'addbot⏳️4'],['text'=>' حذف الميديا ','callback_data'=>'addbot⏳️7']],
[['text'=>' اهداء الاغاني ','callback_data'=>'addbot⏳️16'],['text'=>' قياس الوزن ','callback_data'=>'addbot⏳️18']],
[['text'=>' معاني الاسماء ','callback_data'=>'addbot⏳️17'],['text'=>' حساب العمر ','callback_data'=>'addbot⏳️34']],
[['text'=>' البصمات ','callback_data'=>'addbot⏳️30'],['text'=>' همسة ','callback_data'=>'addbot⏳️32']],
[['text'=>' سايت ','callback_data'=>'addbot⏳️43'],['text'=>' دعم القنوات ','callback_data'=>'addbot⏳️44']],
[['text'=>' الازرار ','callback_data'=>'addbot⏳️46'],['text'=>'  يوتيوب  ','callback_data'=>'addbot⏳️52']],
[['text'=>'  بوت الترحيب ','callback_data'=>'addbot⏳️56'],['text'=>'  ماسح خلفيات الصور ','callback_data'=>'addbot⏳️57']],
[['text'=>' زخرفة تمبلر ','callback_data'=>'addbot⏳️55'],['text'=>'حجره ورقه','callback_data'=>'addbot⏳️5']],
[['text'=>'تعديل الاغاني','callback_data'=>'addbot⏳️36'],['text'=>'حماية قنوات','callback_data'=>'addbot⏳️6']],
[['text'=>'تحليل الشخصيه','callback_data'=>'addbot⏳️8']],
[['text'=>'فحص معرفات','callback_data'=>'addbot⏳️10'],['text'=>'الثيمات','callback_data'=>'addbot⏳️11']],
[['text'=>'نسبة الحب','callback_data'=>'addbot⏳️12'],['text'=>'الاكواد الشفافة','callback_data'=>'addbot⏳️23']],
[['text'=>'معلومات','callback_data'=>'addbot⏳️15'],['text'=>'فديو نوت ','callback_data'=>'addbot⏳️14']],
[['text'=>'لو خيروك','callback_data'=>'addbot⏳️19'],['text'=>'محيبس','callback_data'=>'addbot⏳️27']],
[['text'=>'مصنع بوتات','callback_data'=>'addbot⏳️20'],['text'=>' نسبة الرجولة ','callback_data'=>'addbot⏳️21']],
[['text'=>'البلوره السحريه','callback_data'=>'addbot⏳️22'],['text'=>'نسخ ملصقات','callback_data'=>'addbot⏳️25']],
[['text'=>'عبارات جداريه','callback_data'=>'addbot⏳️26'],['text'=>'فوتو شوب','callback_data'=>'addbot⏳️28']],
[['text'=>'.من سيربح المليون.','callback_data'=>'addbot⏳️29'],['text'=>'.مصنع فيزات.','callback_data'=>'addbot⏳️31']],
[['text'=>'قرائة الكف','callback_data'=>'addbot⏳️33'],['text'=>'ترجمه','callback_data'=>'addbot⏳️35']],
[['text'=>'عمل بايوهات','callback_data'=>'addbot⏳️37'],['text'=>'الحوت الازرق','callback_data'=>'addbot⏳️38']],
[['text'=>'كت تويت','callback_data'=>'addbot⏳️40'],['text'=>'PDF تحويل صور ل','callback_data'=>'addbot⏳️41']],
[['text'=>' حماية من التفليش ','callback_data'=>'addbot⏳️45'],['text'=>'  الالعاب  ','callback_data'=>'addbot⏳️51']],
[['text'=>' ايميلات وهمية ','callback_data'=>'addbot⏳️70']],
[['text'=>'  XO  ','callback_data'=>'addbot⏳️49'],['text'=>'  روليت  ','callback_data'=>'addbot⏳️47']],
[['text'=>' حظر الاباحي ','callback_data'=>'addbot⏳️61']],
[['text'=>'رجوع','callback_data'=>'home']],
]
])
]);
}
$make = explode("⏳️",$data);
if($make[0] == 'addbot'){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
قم بأرسال توكن البوت يمكنك الحصول عليه من خلال
@BOTFATHER 🛠 ✅
—————
",'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'كيف اصنع توكن ','callback_data'=>'bitk']],
[['text'=>'↩️ - تراجع - ↪️','callback_data'=>'cancle']]
]])
]);
$SEETINNG["$chat_id2"] = "$make[1]";
$SEETINNG["x$chat_id2"] = "ok";
SaveSeting($SEETINNG);}
if(!preg_match('#(.*)eval(.*)#',$text) and $SEETINNG["x$chat_id"] == "ok"  and $info_tokens->ok == "true"){
$apii = file_get_contents("https://api.telegram.org/bot".$text."/getMe");
$json = json_decode($apii);
$bbid = $json->result->id;
$istrak = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$bbid'"));
if(!$istrak){
mysqli_query($db,"INSERT INTO bot(userbot,info) VALUES ('$bbid','')");
}
$istrak["makerid"] = $bot_id;
$Wa = json_encode($istrak, true);
$Wa = mysqli_real_escape_string($db, $Wa);
mys($bbid, "Set", $Wa);
for($i = $mid - 3; $i < $mid; $i++){
bot('deleteMessage',[
'chat_id'=>$chat_id,'message_id'=>$i]);
}
$url_info = file_get_contents("https://api.telegram.org/bot$text/getMe");
$json_info = json_decode($url_info);
$userr = $json_info->result->username;
if(!in_array($text,$sttings["botss"]["$chat_id"])){
$sttings["botss"]["$chat_id"][] = "$text";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
تم صنع بوت الخاص بك يمكنك .📮
الدخول إلى البوت الخاص بك إضغط على الزر في الأسفل 
—————
",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' رجوع ','callback_data'=>"home"],['text'=>'تغير اسم وصورة البوت ','url'=>"https://t.me/intartok21/10"]],
[['text'=>'📮 إضغط هنا لدخول إلى البوت ','url'=>"https://t.me/$userr"]],
]])
]); 
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"

٭ تم صنع بوت جديد في الصانع الخاص بك 📝
            -----------------------
• معلومات الشخص الذي صنع البوت .

• الاسم : [$name](tg://user?id=$from_id)
• المعرف : [@$username](tg://user?id=$from_id)
• الايدي : [$from_id](tg://user?id=$from_id)
            -----------------------
• معرف البوت المصنوع : [$userr](https://t.me/$userr)
            -----------------------

• عدد البوتات المصنوعة : ".count($sttings['bots']),
'disable_web_page_preview'=>'true',
'parse_mode'=>"Markdown",
]);
$tox = $text."__".$from_id;
file_get_contents("https://api.telegram.org/bot$text/setwebhook?url=https://$hosting/x".$sttings["$chat_id"].".php?tok=".$tox);
unset($SEETINNG["x$chat_id"]);
unset($SEETINNG["$chat_id"]); 
 SaveSeting($SEETINNG);
if(!in_array($text,$dbTokens["info"]["bots"])){
$dbTokens["info"]["bots"][]=$text;
saver($dbTokens);
}
}
if(!preg_match('#(.*)eval(.*)#',$text) and $info_tokens->ok == "true" and !in_array($text,$sttings['bots'])){
$sttings['bots'][] = "$text";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($text and $SEETINNG["x$chat_id"] == "ok" and $sttings["$chat_id"] != "done" and $sttings["$chat_id"] != "null"){
$b = explode("\n",$text);
$tok = $b[3];
$info_tokene = file_get_contents("https://api.telegram.org/bot$tok/getWebhookInfo"); 
$info_tokense = json_decode($info_tokene);
if($info_tokense->ok == "true"){
$apii = file_get_contents("https://api.telegram.org/bot".$tok."/getMe");
$json = json_decode($apii);
$bbid = $json->result->id;
$istrak = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$bbid'"));
if(!$istrak){
mysqli_query($db,"INSERT INTO bot(userbot,info) VALUES ('$bbid','')");
}
$istrak["makerid"] = $bot_id;
$Wa = json_encode($istrak, true);
$Wa = mysqli_real_escape_string($db, $Wa);
mys($bbid, "Set", $Wa);
if(!in_array($tok,$dbTokens["info"]["bots"])){
$dbTokens["info"]["bots"][]=$tok;
saver($dbTokens);
}
for($i = $mid - 3; $i < $mid; $i++){
bot('deleteMessage',[
'chat_id'=>$chat_id,'message_id'=>$i]);
}
$url_info = file_get_contents("https://api.telegram.org/bot$tok/getMe");
$json_info = json_decode($url_info);
$userr = $json_info->result->username;
if(!in_array($tok,$sttings["botss"]["$chat_id"])){
$sttings["botss"]["$chat_id"][] = "$tok";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
تم صنع بوت الخاص بك يمكنك .📮
الدخول إلى البوت الخاص بك إضغط على الزر في الأسفل 
—————
",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' رجوع ','callback_data'=>"home"],['text'=>'تغير اسم وصورة البوت ','url'=>"https://t.me/intartok21/10"]],
[['text'=>'📮 إضغط هنا لدخول إلى البوت ','url'=>"https://t.me/$userr"]],
]])
]); 
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"

٭ تم صنع بوت جديد في الصانع الخاص بك 📝
            -----------------------
• معلومات الشخص الذي صنع البوت .

• الاسم : [$name](tg://user?id=$from_id)
• المعرف : [@$username](tg://user?id=$from_id)
• الايدي : [$from_id](tg://user?id=$from_id)
            -----------------------
• معرف البوت المصنوع : [$userr](https://t.me/$userr)
            -----------------------

• عدد البوتات المصنوعة : ".count($sttings['bots']),
'disable_web_page_preview'=>'true',
'parse_mode'=>"Markdown",
]);
$tox = $tok."__".$from_id;
file_get_contents("https://api.telegram.org/bot$tok/setwebhook?url=https://$hosting/x".$sttings["$chat_id"].".php?tok=".$tox);
unset($SEETINNG["x$chat_id"]);
unset($SEETINNG["$chat_id"]); 
 SaveSeting($SEETINNG);
$sttings["devish"] = $admin;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($info_tokens->ok == "true" and !in_array($tok,$sttings['bots'])){
$sttings['bots'][] = "$tok";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}}
if($data == 'home'){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$start",'parse_mode'=>'markdown',
'reply_markup'=>json_encode(['inline_keyboard'=>$array])
]);
unset($SEETINNG["x$chat_id2"]);
unset($SEETINNG["$chat_id2"]); 
 SaveSeting($SEETINNG);
$sttings["devish"] = $admin;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
$sttings = json_decode(mys($botID, "Get"),true);
if($data == 'mybots'){
if($sttings["botss"]["$chat_id2"] != null){
$keyboard["inline_keyboard"]=[];
for($i=0;$i<count($sttings["botss"]["$chat_id2"]);$i++){
$url_infoo = file_get_contents("https://api.telegram.org/bot".$sttings["botss"]["$chat_id2"][$i]."/getMe");
$json_infoo = json_decode($url_infoo);
$userr = $json_infoo->result->username;
$Name = $json_infoo->result->first_name;
$idrr = $json_infoo->result->id;
if($json_infoo->ok == false){
$key = array_search($sttings["botss"]["$chat_id2"][$i],$sttings["botss"]["$chat_id2"]);
unset($sttings["botss"]["$chat_id2"][$key]);
$sttings["botss"]["$chat_id2"] = array_values($sttings["botss"]["$chat_id2"]); 
$sttings = json_encode($sttings,128|34|256);
file_put_contents("x/".$ARM["BOT"].".json",$sttings);
$key = array_search($sttings["botss"]["$chat_id2"][$i],$sttings["bots"]);
unset($sttings["bots"][$key]);
$sttings["bots"] = array_values($sttings["bots"]); 
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
$keyboard["inline_keyboard"][$i] = [['text'=>$Name,'url'=>"t.me/$userr"],['text'=>"🗑",'callback_data'=>"dll#".$sttings["botss"]["$chat_id2"][$i]]];
}
$keyboard["inline_keyboard"][] = [['text'=>"• رجوع '🔙،",'callback_data'=>'home']];
$reply_markup = json_encode($keyboard); 
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"#️⃣ ⌯ اهلا بك في قائمه  بوتات",
'reply_markup'=>$reply_markup,
]);
}
else
{
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"‼️ ⌯ *لم تقم بصنع اي بوت *",'parse_mode'=>"Markdown",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع '🔙،",'callback_data'=>'home']],
]])
]);
}
}
$vss = explode("#",$data);
if($vss[0] == "dll"){
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*🗑: تم حذف البوت بنجاح *",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع '🔙،",'callback_data'=>'home']],
]])
]);
$sttings = json_decode(mys($botID, "Get"),true);
$key = array_search($vss[1] , $sttings["botss"]["$chat_id2"]);
unset($sttings["botss"]["$chat_id2"][$key]);
$sttings["botss"]["$chat_id2"] = array_values($sttings["botss"]["$chat_id2"]); 
$key = array_search($vss[1],$sttings["bots"]);
unset($sttings["bots"][$key]);
$sttings["bots"] = array_values($sttings["bots"]); 
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
$get_url = file_get_contents("https://api.telegram.org/bot".$vss[1]."/getWebhookInfo");
$json = json_decode($get_url);
$url = $json->result->url;
$AP_ = explode(":",$vss[1]);
unlink("data/".$AP_[0].".json");
}



if($data == "bitk"){
$rand = rand(23455,3);
bot('sendvideo',[
'chat_id'=>$chat_id2,
'video'=>"https://t.me/intartok21/208",
'caption'=>"
• شرح لطريقه صنع بوت وجلب توكن البوت

",
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"يمكنك صنع توكن خاص بك عن طريق اتباع الخطوات الآتية :

1. اذهب إلى ( @botfather ) وأرسل /start 
2. قم بتوجيه الرسائل التالية إلى [بوت فاذر ](t.me/BOTFATHER)
3. قم بتوجيه آخر رسالة يقوم بارسالةا بوت فاذر لك إلى هنا .
",
'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"/newbot",
'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"بوت ".$update->callback_query->from->first_name,
'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"`CD".$rand."bot`",
'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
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