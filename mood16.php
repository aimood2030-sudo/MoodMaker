<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");

require("admin.php");
 
$bot = '@'.bot('getme',['bot'])->result->username;

$bi = "@$bot";

@$statjson = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$text&user_id=".$from_id),true);
@$status = $statjson['result']['status'];
@$statjsonn = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$from_id),true);
@$statuss = $statjsonn['result']['status'];
$sttings = json_decode(mys($botID,"Get"),1);
$rt = $update->message->reply_to_message;
$re_id = $update->message->reply_to_message->from->id;
$re_name = $update->message->reply_to_message->from->first_name;
$first_name = $update->message->from->first_name;
$channeladmin = json_decode(file_get_contents("admin.txt"),1);
$up = json_decode(file_get_contents("https://api.telegram.org/bot$API_KEY/getChatAdministrators?chat_id=".$chat_id),true);
$result = $up['result'];
foreach($result as $key=>$value){
$found = $result[$key]['status'];
if($found == "creator"){
$owner = $result[$key]['user']['id'];
$owner2 = $result[$key]['user']['username'];
}
}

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
$start = "
مرحبا بك عزيزي [$name].
اهلا بك في بوت زيادة اعضاء قناتك من خلال كروبك.
اضفني الى مجموعتك وقم برفعي مشرف.
بعدها ارسل تفعيل البوت واتبع التعليمات ارسلها اليك.
لتعطيل البوت ارسل داخل مجموعتك كلمة تعطيل البوت.
اذا واجهتك مشكلة راسلني.
----------------------";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}
$botuser = (bot('getme',[])->result->username);
$array[] = [['text'=>"اضفني الى مجموعتك",'url'=>"https://t.me/$botuser?startgroup=new"]];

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
$user = (bot('getme',[])->result->username);
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"
$start
$makertext",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>$array
])
]);
}

$status= file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$from_id);
$statusres= json_decode($status, true);
$stch = $statusres['result']['status'];
$userfech = json_decode(file_get_contents("usemes.json"),1);
$ICHFACK = json_decode(file_get_contents("data/ish"),true);
$ch = $ICHFACK["$chat_id"];
function getlink($ch,$API_KEY){
$url = "https://api.telegram.org/bot".$API_KEY."/getChat?chat_id=$ch";
$result = file_get_contents($url);
$result = json_decode($result);
$result = $result->result->invite_link;
return $result;
}
$join = file_get_contents("https://api.telegram.org/bot".$API_KEY."/getChatMember?chat_id=$ch&user_id=".$from_id);
if($message && (strpos($join,'"status":"left"') or strpos($join,'"Bad Request: USER_ID_INVALID"') or strpos($join,'"status":"kicked"'))!== false){
bot('DeleteMessage',[
'chat_id'=>$chat_id,
'message_id'=>$update->message->message_id
]);
$ch = $ICHFACK["$chat_id"];
$link = getlink($ch,$API_KEY);
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"عذرا عزيزي [$first_name](tg://user?id=$from_id) 
• لايمكنك ارسال الرسائل هنا •
💘 الا بعد الاشتراك بالقناة 💘
[اضغط هنا للاشتراك 🇮🇹]($link)
",'parse_mode'=>"MarkDown",
'disable_web_page_preview' =>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"اشــــتࢪڪ •",'url'=>$link]]
]
])
]);return false;
}
$status= file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$id);
$statusres= json_decode($status, true);
$stch = $statusres['result']['status'];
$chat_forward  = $update->message->forward_from_chat;
$chat_forward_id   = $chat_forward->id;
if($chat_forward and $ICHFACK["$chat_id $from_id"] == "ok"){
if($stch == "creator" or $stch == "administrator"){
bot("sendMessage",[
"chat_id"=>$chat_id,
"text"=>"
*⚙- حسنا* [$name](tg://user?id=$from_id).
*• تم حفظ قناة المجموعة بنجاح.
• الان تأكد من ان البوت ادمن في القناة والمجموعة
*",
'parse_mode'=>"MarkDown",
'disable_web_page_preview' =>true,
]);
Unset($ICHFACK["$chat_id $from_id"]);
$ICHFACK["$chat_id"]="$chat_forward_id";
file_put_contents("data/ish",json_encode($ICHFACK));
}
}
$status= file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$from_id);
$statusres= json_decode($status, true);
$stch = $statusres['result']['status'];
if($text == "تفعيل البوت" or $text == "تفعيل"){
if($stch == "creator" or $stch == "administrator"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
~ قم برفع البوت مشرف في قناتك وقم بتوجيه منشور منها
",
'parse_mode'=>"MarkDown",
'disable_web_page_preview' =>true,
]);
$ICHFACK["$chat_id $from_id"] = "ok";
file_put_contents("data/ish",json_encode($ICHFACK));
}
}

$message_id = $message->message_id;
$status= file_get_contents("https://api.telegram.org/bot$API_KEY/getChatMember?chat_id=$chat_id&user_id=".$from_id);
$statusres= json_decode($status, true);
$stch = $statusres['result']['status'];
if($text == "تعطيل البوت" or $text == "تعطيل"){
if($stch == "creator" or $stch == "administrator"){
$ICHFACK["$chat_id"] = "ok";
file_put_contents("data/ish",json_encode($ICHFACK));
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
☭- حسنا [$name](tg://user?id=$from_id).
☍- تم تعطيل البوت بنجاح
------------------------",
'parse_mode'=>"MarkDown",
'disable_web_page_preview' =>true,
]);
}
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

في لوحه الاوامر ألخاصة لبوت دعم القنوات
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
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