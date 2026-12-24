<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$from_id = $message->from->id;
$chat_id = $message->chat->id;
$first_name = $message->from->first_name;
$last_name = $message->from->last_name;
$username = $message->from->userame;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$myx = $update->callback_query->data;
$message_id = $update->callback_query->message->message_id;
$reply = $update->message->reply_to_message;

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
📊 اهلا بك في بوت استعراض المعلومات
✉ لعرض معلوماتك ارسل ايدي
⚙ لعرض معلومات شخص ارسل رساله منه
‼️ لعرض معلومات قناة ارفع البوت مشرف في القناة
💾 ثم قم بتوجيه رساله من القناة الى البوت 
📮 كما يمكنني استعراض معلومات بوتات اخرى 
------------------------";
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

في لوحه الاوامر ألخاصة لبوت المعلومات
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array[] = [['text'=>" $first_name '،𝁫",'url'=>"t.me/$user"]];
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
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array])
]);
}
$id = $update->message->forward_from->id;
$user = $update->message->forward_from->username;
$name = $update->message->forward_from->first_name;
if($update->message->forward_from){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
🖇 معلومات التوجيه 
💳الايدي : $id
📋المعرف :  @$user
💬الاسم  : $name
----------------------- *",
'parse_mode'=>"markdown",
'reply_to_message_id'=>$message->message_id,
]);
}


if($text =="ايدي"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*✉معلوماتك
💳الايدي : $from_id 
📋المعرف : @" .$message->from->username."
💬الاسم  :".$message->from->first_name."
----------------------- *",
'parse_mode'=>"markdown",
'reply_to_message_id'=>$message->message_id,
]);
}
if($update->message->forward_from_chat){
 $link = bot('exportChatInviteLink',['chat_id'=>$message->forward_from_chat->id])->result;
 if(isset($link)){
  bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>"• الرابط ~» $link"
  ]);
 } else {
  bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>"- البوت ليس ادمن في القناة ؛ @".$message->forward_from_chat->username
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