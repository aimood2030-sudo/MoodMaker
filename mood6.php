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
$suodo = $sttings['sudoarr'];
if(!$sttings["tawa"]){
$sttings["tawa"] = "❌";
$Waw = json_encode($sttings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}

if(!$sttings["wellcom"]){
$start = "اهلا بك عزيزي قم بارسال رسالتك
 سيتم الرد عليك في اقرب وقت ";
}
else
{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}
$array = [[['text'=>'☍ hi 🫧' ,'callback_data'=>"..*"]]];

foreach($sttings["azrari"] as $key => $value){
$a = $sttings["type"][$key];
if($a == "callback_data"){
$ar = $value;
}else{
$ar = $sttings["azrar"][$value]["text"];
}
$array[] = [['text'=>$value,$a=>$ar]];
}
 if($text == '/start'){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"
$start
$makertext",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
]);
}


if($message and $text !="/start"  and $tc == 'private'){
if($from_id != $admin and !in_array($from_id,$suodo)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم استلام رسالتك لطفا انتظر الرد ✅", 
 ]);
bot('answerCallbackdata',[
    'callback_query_id'=>$chat_id,
   'text'=>"تم استلام رسالتك لطفا انتظر الرد ✅", 
 'show_alert'=>true,
]);
}}
 if($text !="/start" and $tc == 'private'){
if($from_id !=$admin){
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"٭ لديك رسالة جديده من العضو [{#$first_name}](https://t.me/$usernamex)💌

            -----------------------
• الرسالة : [$text]
            -----------------------  
• ايدي العضو :$from_id",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
]);
}}
if(!$text and $from_id !=$admin){
$caption = $update->message->caption;
bot('copymessage',[
'chat_id'=>$admin,
'from_chat_id'=>$chat_id,
'message_id'=>$update->message->message_id,
'caption'=>"٭ لديك رسالة جديده من العضو [{#$first_name}](https://t.me/$usernamex)💌

            -----------------------
• الوصف : [$caption]
            -----------------------  
• ايدي العضو :$from_id",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
]);
}
$captionn = $update->message->reply_to_message->caption;
if(!$captionn && $message->text && $update->message->reply_to_message and $from_id == $admin){
$getid = explode("• ايدي العضو :",$update->message->reply_to_message->text)[1];
bot('copymessage',[
'chat_id'=>$getid,
'from_chat_id'=>$admin,
'message_id'=>$update->message->message_id,
]);
}
if($captionn && $update->message->reply_to_message and $from_id == $admin){
$getid = explode("• ايدي العضو :",$update->message->reply_to_message->caption)[1];
bot('copymessage',[
'chat_id'=>$getid,
'from_chat_id'=>$admin,
'message_id'=>$update->message->message_id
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

في لوحه الاوامر ألخاصة لبوت التواصل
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