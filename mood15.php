<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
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
📉 اهلا بك في بوت سايت مي 

من خلال البوت يمكنك تلقي الرسائل
 من الاشخاص دون معرفة المرسل";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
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

في لوحه الاوامر ألخاصة لبوت الترجمة
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array = [[['text'=>"سايت مي رابط",'callback_data'=>"mysite"],['text'=>"سايت مي انلاين",'switch_inline_query'=>"$chat_id"]]];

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
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}

$id = $update->message->from->id;
$chat_id = $update->message->chat->id;
$bot = '@'.bot('getme',['bot'])->result->username;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
$from_id = $update->message->from->id;
$from_id2 = $update->callback_query->from->id;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$bi = "@$bot";
$sttings = json_decode(mys($botID,"Get"),true);
$chanelat = json_decode(mys($botID,"Get"),true);
 


 $mychannel = json_decode(mys($botID,"Get"),true)?? Null;
if($mychannel != Null ){
$x = $mychannel;
}
@$statjson = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$text&user_id=".$from_id),true);
@$status = $statjson['result']['status'];
@$statjsonn = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$from_id),true);
@$statuss = $statjsonn['result']['status'];
$message_id2 = $update->callback_query->message->message_id;
$from_id = $update->message->from->id;
$from_id2 = $update->callback_query->from->id;
$message_id2 = $update->callback_query->message->message_id;
$sttings = json_decode(mys($botID,"Get"),1);
$rt = $update->message->reply_to_message;
$re_id = $update->message->reply_to_message->from->id;
$re_name = $update->message->reply_to_message->from->first_name;
$first_name = $update->message->from->first_name;
$channeladmin = json_decode(file_get_contents("admin.txt"),1);
$up = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatAdministrators?chat_id=".$chat_id),true);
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





$user = (bot('getme',[])->result->username);

$ibot  = (bot('getme',[])->result->username);
$a = json_decode(file_get_contents("a.json"),1);
$b = json_decode(file_get_contents("b.json"),1);

if($data == "backup"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$start
$makertext ",'parse_mode'=>"MarkDown",'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array])
]);
}
if($data == "mysite"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"`
🧸:مرحبا اكتب لي بصورة سرية عبر سايتي
💗: $namr
https://t.me/$ibot?start=$from_id2
——————————`",'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"انسخ الرسالة وشاركها",'callback_data'=>"o0"],
['text'=>"رجوع",'callback_data'=>"backup"]]]
])
]);
}
$max = explode("●", $data);
if($max[0] == "rd"){
bot('deletemessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"حسنا قم بأرسال الرد الان",
]);
$b[$from_id2] = $max[1];
$b["rdm".$from_id2] = "ok";
file_put_contents("b.json",json_encode($b));
}
elseif($message and $b["rdm".$from_id] == "ok"  and $b["rdm".$from_id] !=null and $b[$from_id]!=null){
bot('copymessage',[
'chat_id'=>$b[$from_id],
'from_chat_id'=>$chat_id,
'message_id'=>$message->message_id,
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[
['text'=>"رد",'callback_data'=>"rd●".$from_id]
],
]
])
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم الرد ",
]);
$b["rdm".$from_id]= "done";
unset($b[$from_id]);
file_put_contents("b.json",json_encode($b));
}
if($message and $a["d".$from_id] == "ok" and  $a["d".$from_id] !=null and $a[$from_id] !=null){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم ارسال رسالتك بصورة سرية",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"سايت لنفسي",'callback_data'=>"backup"],['text'=>"رجوع",'callback_data'=>"backup"]]
]
])
]);
bot('sendmessage',[
'chat_id'=>$a[$from_id],
'text'=>"لديك رسالة جديده من مستخدم",
]);
bot('copymessage',[
'chat_id'=>$a[$from_id],
'from_chat_id'=>$chat_id,
'message_id'=>$message->message_id,
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[
['text'=>"رد",'callback_data'=>"rd●".$from_id]],
]
])
]);
$a["d".$from_id] = "done";
unset($a[$from_id]);
file_put_contents("a.json",json_encode($a));
}
if(strpos($text , '/start ') !== false){
$start = str_replace("/start ","",$text);
$first_name = $message->from->first_name;
$from_id = $message->from->id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"قم بارسال رسالتك الى الشخص 
ملاحظه لم يتم التعرف على هويتك من قبل المستلم 💗🙇‍♂️"
]);
$a["d".$from_id] = "ok";
$a[$from_id] = $start;
file_put_contents("a.json",json_encode($a));
}

$inline   = $update->inline_query->query;
$id       = $update->inline_query->from->id;
$namer      = $update->inline_query->from->first_name;
if ($inline) {
bot('answerInlineQuery',[
'inline_query_id'=>$update->inline_query->id,    
'results' => json_encode([[
'type'=>'article',
'id'=>base64_encode(rand(5,555)),
'title'=>"مرحبا اكتب لي بصورة سرية عبر سايتي ❤",
'input_message_content'=>[
'message_text'=>"
*🧸: مرحبا اكتب لي بصورة سرية عبر سايتي*
🖤: [$namer](https://t.me/$ibot?start=$id)
——————————",'parse_mode'=>'markdown',
'disable_web_page_preview'=>true
],
'reply_markup'=>[
'inline_keyboard'=>[[['text'=>'اكتب لي 💕','url'=>"https://t.me/$ibot?start=$id"]],
]]
]])
]);
}

$toch = json_encode([ 
'inline_keyboard'=>[
[['text'=>"جلب نسخه 🗳" ,'callback_data'=>"geet"]],
[['text'=>"رجوع" ,'callback_data'=>"back"]]
]]);
if($data == "toch" and $toch !=null){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
"text"=>"*⚙: اهلا بك عزيزي 

في لوحه الاوامر ألخاصة لبوت السايت
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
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