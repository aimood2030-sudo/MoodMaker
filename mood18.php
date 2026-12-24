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
$start = "*⚙: اهلا بك عزيزي 

في بوت التعديل على الاغاني ارسل الاغنية لطفاً
*";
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

في لوحه الاوامر ألخاصة لبوت التعديل على الاغاني
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array = [
[['text'=>"$first_name 🧸","switch_inline_query"=>"t.Me/$user"]]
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
$makertext",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
$message = $update->message;
$messageid = $message->message_id;
$chat_id = $message->chat->id;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
$from_id = $message->from->id;
$from_id2 = $update->callback_query->message->from->id;
$from_idd = $update->callback_query->message->from->id;
$setup = json_decode(file_get_contents("ann.json"),1);
if ($message->voice) {
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->voice->file_id])->result->file_path;
file_put_contents("asd.mp3",file_get_contents($file));
bot('sendaudio',[
'chat_id'=>$chat_id,
 'audio'=>new CURLFile("asd.mp3"),
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"name"],['text'=>'- الوصف . 2','callback_data'=>"capit"]],
[['text'=>'- كابشن','callback_data'=>"xc"]],
]
])
]);
}
if($data == "name"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم الاغنيه',
]);
$setup["$chat_id2"]['data'] = "ADDNAME";
file_put_contents("ann.json",json_encode($setup));
}
if($text and $setup["$chat_id"]['data'] == "ADDNAME"){
$setup["$chat_id"]['name'] = "$text";
$setup["$chat_id"]['data'] = "fuck";
file_put_contents("ann.json",json_encode($setup));
$setup = json_decode(file_get_contents("ann.json"),1);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("asd.mp3"),
'performer'=>$setup["$chat_id"]['performer'],
'title'=>$setup["$chat_id"]['name'],
'caption'=>$setup["$chat_id"]['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"name"],['text'=>'- المؤدي . 2','callback_data'=>"capit"]],
[['text'=>'- كابشن','callback_data'=>"xc"]],
]])
]);}
if($data == "capit"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم المؤدي الان',
]);
$setup["$chat_id2"]['data'] = "performer";
file_put_contents("ann.json",json_encode($setup));
}
if($text and $setup["$chat_id"]['data'] == "performer"){
$setup["$chat_id"]['performer'] = "$text";
$setup["$chat_id"]['data'] = "fuck";
file_put_contents("ann.json",json_encode($setup));
$setup = json_decode(file_get_contents("ann.json"),1);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("asd.mp3"),
'performer'=>$setup["$chat_id"]['performer'],
'title'=>$setup["$chat_id"]['name'],
'caption'=>$setup["$chat_id"]['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"name"],['text'=>'- الوصف . 2','callback_data'=>"capit"]],
[['text'=>'- كابشن','callback_data'=>"xc"]],
]])]);}
if($data == "xc"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل الوصف الان ',
]);
$setup["$chat_id2"]['data'] = "caption";
file_put_contents("ann.json",json_encode($setup));
}


if($text and $setup["$chat_id"]['data'] == "caption"){
$setup["$chat_id"]['caption'] = "$text";
$setup["$chat_id"]['data'] = "fuck";
file_put_contents("ann.json",json_encode($setup));
$setup = json_decode(file_get_contents("ann.json"),1);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("asd.mp3"),
'performer'=>$setup["$chat_id"]['performer'],
'title'=>$setup["$chat_id"]['name'],
'caption'=>$setup["$chat_id"]['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"name"],['text'=>'- الوصف . 2','callback_data'=>"capit"]],
[['text'=>'- كابشن','callback_data'=>"xc"]],
]])]);}
if ($message->audio) {
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path;
file_put_contents("asd.mp3",file_get_contents($file));
bot('sendaudio',[
'chat_id'=>$chat_id,
 'audio'=>new CURLFile("asd.mp3"),
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"caption"],['text'=>'- الوصف . 2','callback_data'=>"sob"]],
[['text'=>'- كابشن','callback_data'=>"sol"]],
]
])
]);
}
if($data == "caption"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم الاغنيه',
]);
$setup["$chat_id2"]['data'] = "ADDNAME";
file_put_contents("ann.json",json_encode($setup));
}
if($text and $setup["$chat_id"]['data'] == "ADDNAME"){
$setup["$chat_id"]['name'] = "$text";
$setup["$chat_id"]['data'] = "fuck";
file_put_contents("ann.json",json_encode($setup));
$setup = json_decode(file_get_contents("ann.json"),1);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("asd.mp3"),
'performer'=>$setup["$chat_id"]['performer'],
'title'=>$setup["$chat_id"]['name'],
'caption'=>$setup["$chat_id"]['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"caption"],['text'=>'- المؤدي . 2','callback_data'=>"sob"]],
[['text'=>'- كابشن','callback_data'=>"sol"]],
]])
]);
}
if($data == "sob"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم المؤدي الان',
]);
$setup["$chat_id2"]['data'] = "performer";
file_put_contents("ann.json",json_encode($setup));
}
if($text and $setup["$chat_id"]['data'] == "performer"){
$setup["$chat_id"]['performer'] = "$text";
$setup["$chat_id"]['data'] = "fuck";
file_put_contents("ann.json",json_encode($setup));
$setup = json_decode(file_get_contents("ann.json"),1);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("asd.mp3"),
'performer'=>$setup["$chat_id"]['performer'],
'title'=>$setup["$chat_id"]['name'],
'caption'=>$setup["$chat_id"]['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"caption"],['text'=>'- الوصف . 2','callback_data'=>"sob"]],
[['text'=>'- كابشن','callback_data'=>"sol"]],
]])]);}
if($data == "sol"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل الوصف الان ',
]);
$setup["$chat_id2"]['data'] = "caption";
file_put_contents("ann.json",json_encode($setup));
}
if($text and $setup["$chat_id"]['data'] == "caption"){
$setup["$chat_id"]['caption'] = "$text";
$setup["$chat_id"]['data'] = "fuck";
file_put_contents("ann.json",json_encode($setup));
$setup = json_decode(file_get_contents("ann.json"),1);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("asd.mp3"),
'performer'=>$setup["$chat_id"]['performer'],
'title'=>$setup["$chat_id"]['name'],
'caption'=>$setup["$chat_id"]['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- الاسم','callback_data'=>"caption"],['text'=>'- الوصف . 2','callback_data'=>"sob"]],
[['text'=>'- كابشن','callback_data'=>"sol"]],
]])
]);}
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