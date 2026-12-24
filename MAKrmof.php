<?php
require_once __DIR__ . '/legacy_guard.php';

require("ArMoF.php");
error_reporting(-1);
$API_KEY = $API_KEYMaKer;
$admin = $adminx;
ob_start(); 
define("API_KEY",$API_KEY);
echo file_get_contents("https://api.telegram.org/bot$API_KEY/setwebhook?url=".$_SERVER['SERVER_NAME']."".$_SERVER['SCRIPT_NAME']);

$Token = $API_KEY;
define("API_KEY",$Token);
function bot($method,$datas=[]){
$url = "https://api.telegram.org/bot".API_KEY."/".$method;
$ch = curl_init();
curl_setopt($ch,CURLOPT_URL,$url);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$datas);
$res = curl_exec($ch);
if(curl_error($ch)){
var_dump(curl_error($ch));
}else{
return json_decode($res);
}
}

$db = mysqli_connect($Host, $UserName, $PassWord, $DBName);
#if($db){echo "true";}else{echo "false";}
$chai = "sonicvlp";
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

$Botst = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM maker WHERE userbot ='$botIDD'")) ?? NULL;
$Botset = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM maker WHERE userbot ='mybots'")) ?? NULL;
$Botsall = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM maker WHERE userbot ='ARMOF'")) ?? NULL;
$dbTokens = json_decode(myss($botIDD,"Get"),true) ?? NULL;
$mybot = json_decode(myss("mybots","Get"),true) ?? NULL;
$Bots = json_decode(file_get_contents("settings"),true) ?? NULL;
if(!$Botst){
mysqli_query($db,"INSERT INTO maker(userbot,info) VALUES ('$botIDD','')");
}if(!$Botset){
mysqli_query($db,"INSERT INTO maker(userbot,info) VALUES ('mybots','')");
}if(!$Botsall){
mysqli_query($db,"INSERT INTO maker(userbot,info) VALUES ('ARMOF','')");
}
require "telegram.php";
$update = json_decode(file_get_contents('php://input'));
$message = $update->message ?? NULL; 
$chat_id = $message->chat->id ?? NULL;
$from_id = $update->message->from->id ?? NULL; 
$name = $message->from->first_name ?? NULL;
$text = $message->text ?? NULL;
$mid = $message->message_id ?? NULL;
$name2 = $update->callback_query->from->first_name ?? NULL; 
$message_id = $update->callback_query->message->message_id ?? NULL;
$chat_id2 = $update->callback_query->message->chat->id ?? NULL;
$from_id2 = $update->callback_query->from->id;
$data = $update->callback_query->data ?? NULL;
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo") ?? NULL; 
$info_tokens = json_decode($info_token) ?? NULL;
$dbTokens = json_decode(myss($botIDD,"Get"),true) ?? NULL;




$mybot = json_decode(myss("mybots","Get"),true) ?? NULL;
$Bots = json_decode(file_get_contents("settings"),true) ?? NULL;
$mybotsX = count($dbTokens["info"]["bots"]) ?? NULL;
function Saver($arr){
$botID = $GLOBALS["botIDD"];
$db = $GLOBALS["db"];
$Waw = json_encode($arr);
$Waw = mysqli_real_escape_string($db,$Waw);
myss($botID, "Set", $Waw);
}
function Saveme($arr){
$db = $GLOBALS["db"];
$Waw = json_encode($arr);
$Waw = mysqli_real_escape_string($db,$Waw);
myss('mybots', "Set", $Waw);
}


function SaveBots($arr){
file_put_contents('settings',json_encode($arr));
}
$Tirbo = json_decode(file_get_contents("data/terbo.json"),1);
function SaveTirbo($arr){
file_put_contents("data/terbo.json",json_encode($arr));
}

if($data =="pannel"){
$band = count($ARMOF["band"]);
$allmyy = $SAll+$allusers+$alllch;
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*مرحبا بك في قسم الاحصائيات 📊*

• عدد المسخدمين الكلي :  $allmyy
- عدد المستخدمين في الخاص : $SAll
- عدد الكروبات والقنوات :  $alllch

• عدد المحظورين : $band

- قائمة اخر الاعضاء الذين شتركوا :
▫️ 1- ".$userr[count($userr)-2]."
▫️ 2- ️".$userr[count($userr)-3]."
▫️ 3- ️".$userr[count($userr)-4]."
▫️ 4- ️".$userr[count($userr)-5]."
▫️ 5- ️".$userr[count($userr)-6]."
———
• عدد البوتات المصنوعه : ".$mybotsX."

- عدد مستخدمين البوتات المصنوعه : ".$allusers,'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data == "botss"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"- $mybotsX البوتات المصنوعه 🔎 ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'• رجوع ، ', 'callback_data'=>'ArMoFF']]    
]])
]);    
}


$ARMOF = json_decode(file_get_contents("Users/ArMoFF.json"),true);
if($message and $ARMOF['bot'] == "❎" and $from_id != $admin){
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"*
A‼️: البوت معطل لغرض الصيانه حاول مجددا❎
 — — — — — — — — —
*",'parse_mode'=>'markdown',
]);return false;
}
if($message and in_array($from_id,$ARMOF['band'])){
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>'
A🏷:انت محظور من البوت 
 — — — — — — — — —
',
]);return false;
}
$ch11 = $ARMOF['ch1'];
$ch1 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$ch11."&user_id=".$from_id);
if($message && (strpos($ch1,'"status":"left"') or strpos($ch1,'"Bad Request: USER_ID_INVALID"') or strpos($ch1,'"status":"kicked"'))!== false){
$a = str_replace("@","",$ARMOF['ch1']);
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$ARMOF['ch1']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
⚠️  عذراً عزيزي 
⚙  يجب عليك الاشتراك في قنوات البوت أولا
📮  اشترك ثم ارسل /start ⬇️
[$namech](t.me/$a)
 — — — — — — — — —"
,"parse_mode"=>"MarkDown","disable_web_page_preview"=>true,'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"$namech ⚠️",'url'=>"https://t.me/$a"]]]
])
]);return false;
}
$ch22 = $ARMOF['ch2'];
$ch2 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$ch22."&user_id=".$from_id);
if($message && (strpos($ch2,'"status":"left"') or strpos($ch2,'"Bad Request: USER_ID_INVALID"') or strpos($ch2,'"status":"kicked"'))!== false){
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$ARMOF['ch2']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
$a = str_replace("@","",$ARMOF['ch2']);
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
⚠️  عذراً عزيزي 
⚙  يجب عليك الاشتراك في قنوات البوت أولا
📮  اشترك ثم ارسل /start ⬇️
[$namech](t.me/$a)
 — — — — — — — — —"
,"parse_mode"=>"MarkDown","disable_web_page_preview"=>true,'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"$namech ⚠️",'url'=>"https://t.me/$a"]]]
])
]);return false;
}
$ch111 = $ARMOF['ch1p'];
$ch222 = $ARMOF['ch2p'];
$chp = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$ch111."&user_id=".$from_id);
$ch2p = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$ch222."&user_id=".$from_id);
if($message && (strpos($chp,'"status":"left"') or strpos($chp,'"status":"kicked"') or strpos($chp,'"Bad Request: USER_ID_INVALID"'))!== false){
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$ARMOF['ch1p']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
$chi = $ARMOF['ch1pp'];
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
⚠️  عذراً عزيزي 
⚙  يجب عليك الاشتراك في قنوات البوت أولا
📮  اشترك ثم ارسل /start ⬇️
[$namech](t.me/$chi)
 — — — — — — — — —
",
'parse_mode'=>"MarkDown",
"disable_web_page_preview"=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"$namech ⚠️",'url'=>$ARMOF['ch1pp']]]]
])
]);return false;
}
if($message && (strpos($ch2p,'"status":"kicked"') or strpos($ch2p,'"status":"left"') or strpos($ch2p,'"Bad Request: USER_ID_INVALID"') or strpos($ch2p,'"status":"kicked"'))!== false){
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$ARMOF['ch2p']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
$chi = $ARMOF['ch2pp'];
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"
⚠️  عذراً عزيزي 
⚙  يجب عليك الاشتراك في قنوات البوت أولا
📮  اشترك ثم ارسل /start ⬇️
[$namech](t.me/$chi)
 — — — — — — — — —
"
,"parse_mode"=>"MarkDown","disable_web_page_preview"=>true,'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"$namech ⚠️",'url'=>$ARMOF['ch2pp']]]]
])
]);return false;
}
if($text == "/start"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*$start* 
",'parse_mode'=>'markdown','disable_web_page_preview'=>true,'reply_markup'=>json_encode(['inline_keyboard'=>[
[['text'=>' صنع بوت ','callback_data'=>'bots']],
[['text'=>' الترند ','callback_data'=>'Tir'],['text'=>' بوتاتي ','callback_data'=>'mybots']],
[['text'=>' اشتراك VIP  ','callback_data'=>'vip']],
[['text'=>' كيفية صنع بوت ','callback_data'=>'help'],['text'=>' قناة تحديث البوت ','url'=>"https://t.me/$chai"]],
[['text'=>'  ابلاغ المطور عن مشاكل  ','callback_data'=>'vip2']],
]
])
]);
}
if($data == 'help'){
bot('editMessageText',['chat_id'=>$chat_id2,'message_id'=>$message_id,'text'=>"

*: مرحبآ بك في مصنع البوتات المتطور .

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
*------------------*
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
'message_id'=>$message_id,
'text'=>"*$start*
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' صنع بوت ','callback_data'=>'bots']],
[['text'=>' الترند ','callback_data'=>'Tir'],['text'=>' بوتاتي ','callback_data'=>'mybots']],
[['text'=>' اشتراك VIP  ','callback_data'=>'vip']],
[['text'=>' كيفية صنع بوت ','callback_data'=>'help'],['text'=>' قناة تحديث البوت ','url'=>"https://t.me/$chai"]],
[['text'=>'  ابلاغ المطور عن مشاكل ','callback_data'=>'vip2']],
]
])
]);
unset($Bots["$chat_id2"]);
SaveBots($Bots);}
if($data == "bots" ){
bot('editMessageText',
['chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*
• اختر من القائمة  في الاسفل
- يتم تحديث البوتات باستمرار كل البوتات مجانية *
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' القرآن الكريم ','callback_data'=>'addbot#1']],
[['text'=>' تكتوك ','callback_data'=>'addbot#2'],['text'=>'حجره ورقه','callback_data'=>'addbot#3']],
[['text'=>' بوت الترحيب ','callback_data'=>'addbot#4']],
[['text'=>' زخرفة تمبلر ','callback_data'=>'addbot#5']],
[['text'=>' تواصل ','callback_data'=>'addbot#6']],
[['text'=>' صيغ ','callback_data'=>'addbot#7'],['text'=>' حذف الميديا ','callback_data'=>'addbot#8']],
[['text'=>' اهداء الاغاني ','callback_data'=>'addbot#10'],['text'=>' قياس الوزن ','callback_data'=>'addbot#9']],
[['text'=>' معاني الاسماء ','callback_data'=>'addbot#11'],['text'=>' حساب العمر ','callback_data'=>'addbot#12']],
[['text'=>' البصمات ','callback_data'=>'addbot#13'],['text'=>' همسة ','callback_data'=>'addbot#14']],
[['text'=>' سايت ','callback_data'=>'addbot#15'],['text'=>' دعم القنوات ','callback_data'=>'addbot#16']],
[['text'=>' الازرار ','callback_data'=>'addbot#17']],
[['text'=>'• عرض باقي البوتات •','callback_data'=>'bots2']],
[['text'=>'• رجوع •','callback_data'=>'home']],
]
])
]);
}
if($data == "bots2" ){
bot('editMessageText',
['chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*
• اهلا بك تم عرض باقي البوتات
~ التي يمكن انشائها من خلال الصانع *
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' القرآن الكريم ','callback_data'=>'addbot#1']],
[['text'=>' تكتوك ','callback_data'=>'addbot#2'],['text'=>'حجره ورقه','callback_data'=>'addbot#3']],
[['text'=>' بوت الترحيب ','callback_data'=>'addbot#4']],
[['text'=>' زخرفة تمبلر ','callback_data'=>'addbot#5']],
[['text'=>' تواصل ','callback_data'=>'addbot#6']],
[['text'=>' صيغ ','callback_data'=>'addbot#7'],['text'=>' حذف الميديا ','callback_data'=>'addbot#8']],
[['text'=>' اهداء الاغاني ','callback_data'=>'addbot#10'],['text'=>' قياس الوزن ','callback_data'=>'addbot#9']],
[['text'=>' معاني الاسماء ','callback_data'=>'addbot#11'],['text'=>' حساب العمر ','callback_data'=>'addbot#12']],
[['text'=>' البصمات ','callback_data'=>'addbot#13'],['text'=>' همسة ','callback_data'=>'addbot#14']],
[['text'=>' سايت ','callback_data'=>'addbot#15'],['text'=>' دعم القنوات ','callback_data'=>'addbot#16']],
[['text'=>' الازرار ','callback_data'=>'addbot#17']],
[['text'=>'تعديل الاغاني','callback_data'=>'addbot#18'],['text'=>'حماية قنوات','callback_data'=>'addbot#19']],
[['text'=>'تحليل الشخصيه','callback_data'=>'addbot#20']],
[['text'=>'فحص معرفات','callback_data'=>'addbot#21']],
[['text'=>'نسبة الحب','callback_data'=>'addbot#22'],['text'=>'الاكواد الشفافة','callback_data'=>'addbot#23']],
[['text'=>'معلومات','callback_data'=>'addbot#24'],['text'=>'فديو نوت ','callback_data'=>'addbot#25']],
[['text'=>'لو خيروك','callback_data'=>'addbot#26']],
[['text'=>'مصنع بوتات','callback_data'=>'addbot#28'],['text'=>' نسبة الرجولة ','callback_data'=>'addbot#27']],
[['text'=>'البلوره السحريه','callback_data'=>'addbot#29']],
[['text'=>'عبارات جداريه','callback_data'=>'addbot#30']],
[['text'=>'قرائة الكف','callback_data'=>'addbot#31'],['text'=>'ترجمه','callback_data'=>'addbot#32']],
[['text'=>'عمل بايوهات','callback_data'=>'addbot#33']],
[['text'=>'كت تويت','callback_data'=>'addbot#34']],
[['text'=>'  الالعاب  ','callback_data'=>'addbot#35']],
[['text'=>'  XO  ','callback_data'=>'addbot#36']],
[['text'=>' • رجوع • ','callback_data'=>'bots']],
]
])
]);
}
$make = explode("#",$data);

if(!preg_match('#(.*)eval(.*)#',$text) and $Bots["x$chat_id"] == "ok" and $Bots["$chat_id"] != "done" and $Bots["$chat_id"] != "null"){
$b = explode("\n",$text);
$tok = $b[3];
$info_tokene = file_get_contents("https://api.telegram.org/bot$tok/getWebhookInfo"); 
$info_tokense = json_decode($info_tokene);
if($info_tokense->ok == "true"){
if(!in_array($tok,$dbTokens["info"]["bots"])){
$dbTokens["info"]["bots"][]=$tok;
Saver($dbTokens);
}

for($i = $mid - 3; $i < $mid; $i++){
bot('deleteMessage',[
'chat_id'=>$chat_id,'message_id'=>$i]);
}
$url_info = file_get_contents("https://api.telegram.org/bot$tok/getMe");
$json_info = json_decode($url_info);
$userr = $json_info->result->username;
$stp = $tok;
if(!in_array($stp,$mybot["botss"]["$chat_id"])){
$mybot["botss"]["$chat_id"][] = "$stp";
Saveme($mybot);
}
$ARMOF = json_decode(file_get_contents("Users/ArMoFF.json"),true);
if($ARMOF['message'] == "✅"){
bot('sendMessage',[
'chat_id'=>$adminx,
'text'=>"

٭ تم صنع بوت جديد في الصانع الخاص بك 📝
            -----------------------
• معلومات الشخص الذي صنع البوت .

• الاسم : [$name](tg://user?id=$from_id)
• المعرف : [@$username](tg://user?id=$from_id)
• الايدي : [$from_id](tg://user?id=$from_id)
            -----------------------
• معرف البوت المصنوع : [$userr](https://t.me/$userr)
• توكن البوت المصنوع : [$tok]
            -----------------------

• عدد البوتات المصنوعة : $mybotsX
",
'disable_web_page_preview'=>'true',
'parse_mode'=>"Markdown",
]);
}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>" *تم صنع بوت الخاص بك يمكنك .⚙
الدخول إلى البوت الخاص بك إضغط على الزر في الأسفل                                
                     
                             ━━━━━━━━━━━━*                
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'• رجوع •','callback_data'=>"home"]],
[['text'=>'• إضغط هنا لدخول إلى البوت •','url'=>"https://t.me/$userr"]],
]])
]); 
$toarmof = $tok."__".$from_id;
file_get_contents("https://api.telegram.org/bot$tok/setwebhook?url=https://$hosting/mood".$Bots["$chat_id"].".php?tok=".$toarmof."&allowed_updates=".json_encode(["message","chat_member","my_chat_member","chat_memberchat_join_request","pre_checkout_query","poll","poll_answer","chosen_inline_result","callback_query","shipping_query","channel_post","edited_channel_post","inline_query","callback_query","shipping_query","chosen_inline_result","chosen_inline_result","my_chat_member","pre_checkout_query","callback_query","chat_join_request","chat_member"])."&drop_pending_updates=true");
unset($Bots["x$chat_id"]);
unset($Bots["$chat_id"]);
SaveBots($Bots);
$stp = $tok;
if($info_tokens->ok == "true" and !in_array($stp,$Bots['bots'])){
$Bots['bots'][] = "$stp";
SaveBots($Bots);
}}}
if(!preg_match('#(.*)eval(.*)#',$text) and $Bots["x$chat_id"] == "ok" and $Bots["$chat_id"] != "done" and $Bots["$chat_id"] != "null" and $info_tokens->ok == "true" ){
$toarmof = $text."__".$from_id;
if(!in_array($text,$dbTokens["info"]["bots"])){
$dbTokens["info"]["bots"][]=$text;
Saver($dbTokens);
}
for($i = $mid - 3; $i < $mid; $i++){
bot('deleteMessage',[
'chat_id'=>$chat_id,'message_id'=>$i
]);
}
if(!in_array($text,$mybot["botss"]["$chat_id"])){
$mybot["botss"]["$chat_id"][] = "$text";
Saveme($mybot);
}
$ARMOF = json_decode(file_get_contents("Users/ArMoFF.json"),true);
$url_info = file_get_contents("https://api.telegram.org/bot$text/getMe");
$json_info = json_decode($url_info);
$userr = $json_info->result->username;
$stp = $text;
if($ARMOF['message'] == "✅"){
bot('sendMessage',[
'chat_id'=>$adminx,
'text'=>"

٭ تم صنع بوت جديد في الصانع الخاص بك 📝
            -----------------------
• معلومات الشخص الذي صنع البوت .

• الاسم : [$name](tg://user?id=$from_id)
• المعرف : [@$username](tg://user?id=$from_id)
• الايدي : [$from_id](tg://user?id=$from_id)
            -----------------------
• معرف البوت المصنوع : [$userr](https://t.me/$userr)
• توكن البوت المصنوع : [$text]
            -----------------------

• عدد البوتات المصنوعة : $mybotsX
",
'disable_web_page_preview'=>'true',
'parse_mode'=>"Markdown",
]);
}
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"تم بنجاح إنشاء البوت الخاص بك ✅\n\nاضغط على الزر في الأسفل للدخول إلى البوت مباشرة.\n\nيمكنك استخدامه فوراً والبدء في تفعيل الرسائل والخيارات المتاحة.",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'• رجوع •','callback_data'=>"home"]],
[['text'=>'• إضغط هنا لدخول إلى البوت •','url'=>"https://t.me/$userr"]],
]])
]); 

file_get_contents("https://api.telegram.org/bot$text/setwebhook?url=https://$hosting/mood".$Bots["$chat_id"].".php?tok=".$toarmof."&allowed_updates=".json_encode(["message","chat_member","my_chat_member","chat_memberchat_join_request","pre_checkout_query","poll","poll_answer","chosen_inline_result","callback_query","shipping_query","channel_post","edited_channel_post","inline_query","callback_query","shipping_query","chosen_inline_result","chosen_inline_result","my_chat_member","pre_checkout_query","callback_query","chat_join_request","chat_member"])."&drop_pending_updates=true");
unset($Bots["x$chat_id"]);
unset($Bots["$chat_id"]);
SaveBots($Bots);
$stp = $text;
if($info_tokens->ok == "true" and !in_array($stp,$Bots['bots'])){
$Bots['bots'][] = "$stp";
SaveBots($Bots);
}
}

if($data == 'home'){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*$start*",
'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' صنع بوت ','callback_data'=>'bots']],
[['text'=>' الترند ','callback_data'=>'Tir'],['text'=>' بوتاتي ','callback_data'=>'mybots']],
[['text'=>' اشتراك VIP  ','callback_data'=>'vip']],
[['text'=>' كيفية صنع بوت ','callback_data'=>'help'],['text'=>' قناة تحديث البوت ','url'=>"https://t.me/$chai"]],
[['text'=>'  ابلاغ المطور عن مشاكل  ','callback_data'=>'vip2']],
]
])
]);
unset($Bots["$chat_id2"]);
SaveBots($Bots);
}

if($make[0] == 'addbot'){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*
• قم بأرسال توكن البوت يمكنك الحصول عليه من *[هنا ](t.me/BOTFATHER) 

*~ او قم بتوجيه الرسالة من بوت فاذر 

• FATHERBOT @BOTFATHER 
                     
                             ━━━━━━━━━━━━*                
",'parse_mode'=>'markdown','reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'• كيف اصنع توكن •','callback_data'=>'bitk']],
[['text'=>'• تراجع •','callback_data'=>'cancle']]
]])
]);
$Bots["$chat_id2"] = "$make[1]";
$Bots["x$chat_id2"] = "ok";
SaveBots($Bots);
}

if ($data == 'mybots') {
  if (!empty($mybot["botss"][$chat_id2])) {
    $keyboard["inline_keyboard"] = [];
    foreach ($mybot["botss"][$chat_id2] as $i => $giv) {
      $url_infoo = file_get_contents("https://api.telegram.org/bot" . $giv . "/getMe");
      $json_infoo = json_decode($url_infoo);
      if ($json_infoo->ok == false) {
        unset($mybot["botss"][$chat_id2][$i]);
        $mybot["botss"][$chat_id2] = array_values($mybot["botss"][$chat_id2]);
        Saveme($mybot);
        continue;
      }
      $userr = $json_infoo->result->username;
      $Name = $json_infoo->result->first_name;
      $idrr = $json_infoo->result->id;
      $keyboard["inline_keyboard"][] = [
        ['text' => $Name, 'url' => "t.me/$userr"],
        ['text' => "🗑", 'callback_data' => "dll#" . $giv]
      ];
    }
    $keyboard["inline_keyboard"][] = [['text' => "رجوع", 'callback_data' => 'home']];
    $reply_markup = json_encode($keyboard);

    bot('editmessagetext', [
      'chat_id' => $chat_id2,
      'message_id' => $message_id,
      'text' => "#️⃣ ⌯ اهلا بك في قائمة بوتات

                             ━━━━━━━━━━━━",
      'reply_markup' => $reply_markup
    ]);
  } else {
    bot('editmessagetext', [
      'chat_id' => $chat_id2,
      'message_id' => $message_id,
      'text' => "‼️ ⌯ *لم تقم بصنع اي بوت *",
      'parse_mode' => "Markdown",
      'reply_markup' => json_encode([
        'inline_keyboard' => [
          [['text' => "رجوع", 'callback_data' => 'home']]
        ]
      ])
    ]);
  }
}



$vss = explode("#",$data);
if($vss[0] == "dll"){
$del = $vss[1];
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*🗑: تم حذف البوت بنجاح *",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>" رجوع ",'callback_data'=>'home']],
]])
]);
$key = array_search($del, $mybot["botss"]["$chat_id2"]);
unset($mybot["botss"]["$chat_id2"][$key]);
$mybot["botss"]["$chat_id2"] = array_values($mybot["botss"]["$chat_id2"]); 
Saveme($mybot);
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
'text'=>"`ABc".$rand."bot`",
'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
]);
}
if($data == "vip"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*
ٴ━━━━━━━━━━━━━

:  اهلا بك في قسم اشتراك الـ VIP

: عند تفعيل اشتراك الـ VIP يتم إزالة جميع حقوق الصانع حيث يتم إزالة الاشتراك الاجباري أو اي اعلانات خاصة في الصانع 

: وأيضاً يمكنك إضافة حقوقك على البوتات مثل الاشتراك الاجباري  أو اعلانات الخاصه بك


: للأشتراك راسـل المطور *[ArMoF](t.me/ArMoF)
*ٴ━━━━━━━━━━━━━*",
'parse_mode'=>"Markdown",'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"رجوع",'callback_data'=>'home']],
]])
]);
}
if($data == "vip2"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*
ٴ━━━━━━━━━━━━━

: اهلا بك شكرا لك للابلاغ عن مشاكل الصانع 🔰


: للابلاغ عن مشكلة قم بمراسلتي بشكل مباشر لطفا 
: معرفي @ARMOF او قم بالضغط على الرابط 

: راسـل المطور *[DEV:ArMoF](t.me/ArMoF) ✅️

*ٴ━━━━━━━━━━━━━*",
'parse_mode'=>"Markdown",'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"رجوع",'callback_data'=>'home']],
]])
]);
}

if($data == 'Tir'){
$Tirbo = json_decode(file_get_contents("data/terbo.json"),1);
$ARR = $Tirbo["info"];
arsort($ARR);
for($i=0;$i<5;$i++){
$m = $i+1;
if(isset($ARR[array_keys($ARR)[$i]])){
$botTirbo .= "[".$m.": @".array_keys($ARR)[$i]." ~ ".$ARR[array_keys($ARR)[$i]]."](t.me/".array_keys($ARR)[$i].")"." 📊\n";
}}

bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>" *⌯ اهلا بك في قائمة افضل واعلى بوتات الصانع *

$botTirbo
                            * ━━━━━━━━━━━━*",'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"رجوع",'callback_data'=>'home']]
]])
]);
}

