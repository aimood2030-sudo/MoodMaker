<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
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

في لوحه الاوامر ألخاصة لبوت نسبة الرجولة
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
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
$start = "*
🧸| اهلا عزيزي (# $name )
🖤| مرحبا بك في بوت نسبة الرجولة
💭| ارسل اسمك لاقوم بحساب رجولتك
------------------------";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}
$array[] = [['text'=>' معرفة النسبه انلاين 🍇','switch_inline_query'=>"احمد"]];
foreach($sttings["azrari"] as $key => $value){
$a = $sttings["type"][$key];
if($a == "callback_data"){
$ar = $value;
}else{
$ar = $sttings["azrar"][$value]["text"];
}
$array[] = [['text'=>$value,$a=>$ar]];
}
if($text == "/start" and $tc == 'private'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$start
*$makertext",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>$array 
])
]);
}
$user = (bot('getme',[])->result->username);
if($text !=="/start"){
$rand = [10,20, 30,40,50,60,70,80,90,100];
$brok = array_rand($rand,1);
$end = $rand[$brok]; 
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
🍇- نسبة رجولة $text هي $end% .
----------------------------*
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>' مشاركة النتيجة 🖇.','switch_inline_query'=>"$text"]],
]
])
]);
}
$inline   = $update->inline_query->query;
$id       = $update->inline_query->from->id;
$msg_id   = $update->inline_query->inline_message_id;
$username = $update->inline_query->from->username;
$cuser    = $update->callback_query->from->username;
$cid      = $update->callback_query->from->id;
if ($inline){
$rand = [10,20, 30,40,50,60,70,80,90,100];
$brok = array_rand($rand,1);
$end = $rand[$brok]; 
$user = (bot('getme',[])->result->username);
bot('answerInlineQuery',[
'inline_query_id'=>$update->inline_query->id,    
'results' => json_encode([[
'type'=>'article',
'id'=>base64_encode(rand(5,555)),
'title'=>"مشاركة النتيجه 💗",
'input_message_content'=>['parse_mode'=>'markdown','message_text'=>"*
🍇- نسبة رجولة $inline هي $end% .
----------------------------*"],
'reply_markup'=>['inline_keyboard'=>[
[['text'=>' احسب رجولتك 🧸','url'=>"t.me/$user"]],
]
]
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