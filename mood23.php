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
$start = "*
📃- اهلا بك عزيزي في بوت الترجمة 
💘- ارسل النص لاقوم بالترجمه لاكثر من لغة 
💘- welcome to transition bot
💘- send text to transition to many languages.
———————*";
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
$array = [
[['text'=>"$first_name 🧸","callback_data"=>".."]]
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
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}

if($text != "/start"){
$num = $text;
$transar = json_decode(file_get_contents('https://hozory.com/translate/?target=ar&text='.urlencode($num)))->result->translate;
$ru = json_decode(file_get_contents('https://hozory.com/translate/?target=ru&text='.urlencode($num)))->result->translate;
$fa = json_decode(file_get_contents('https://hozory.com/translate/?target=fa&text='.urlencode($num)))->result->translate;
$ch = json_decode(file_get_contents('https://hozory.com/translate/?target=zh&text='.urlencode($num)))->result->translate;
$ja = json_decode(file_get_contents('https://hozory.com/translate/?target=ja&text='.urlencode($num)))->result->translate;
$gr = json_decode(file_get_contents('https://hozory.com/translate/?target=gr&text='.urlencode($num)))->result->translate;
$isp = json_decode(file_get_contents('https://hozory.com/translate/?target=es&text='.urlencode($num)))->result->translate;
$iq = json_decode(file_get_contents('https://hozory.com/translate/?target=ar&text='.urlencode($num)))->result->translate;
$en = json_decode(file_get_contents('https://hozory.com/translate/?target=en&text='.urlencode($num)))->result->translate;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
تم ترجمة *〔 $num 〕* الى 8 لغات .
-------------------------------*
*🇮🇶 | Arabic :* `$iq`
*🇬🇧 | English :* `$en`
*🇷🇺 | Russia :* `$ru`
*🇮🇷 | Persian :* `$fa`
*🇨🇳 | China :* `$ch`
*🇯🇵 | Japan :* `$ja`
*🇩🇪 | Germany :* `$gr`
*🇪🇸 | Spani :* `$isp`
*-------------------------------*",
'reply_to_message_id'=>$message->message_id,
'parse_mode'=>'markdown',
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