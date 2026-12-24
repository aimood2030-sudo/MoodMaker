<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
$cheek = file_get_contents("data/$from_id.txt");
$sttings = json_decode(mys($botID, "Get"),true);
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
📋-
❦-اهلا بك عزيزي
❦-في بوت انشاء فديو نوت 
❦-و اسماء البصمات والموسيقى
----------------------------------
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

في لوحه الاوامر ألخاصة لبوت الفيديو
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array = [
[['text'=>'انشاء فديو نوت ☁','callback_data'=>'ii'],['text'=>'انشاء فديو ☤ ','callback_data'=>'ww']],
[['text'=>'تعديل اسم البصمه او الاغنيه ヅ ','callback_data'=>'oo']],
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
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>$array])
]); 
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.jpg");
unlink("data/$chat_id.txt");
unlink("data/mkmkmk.json");
unlink("data/$chat_id.mp3");
unlink("data/$chat_id.json");
unlink("data/$chat_id2.txt");
unlink("data/$from_id.jpg");
}
if($data == "pp"){
file_put_contents("data/$chat_id2.txt","mk76");
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*لطفا قم بارسال صورة الان*",'parse_mode'=>"markdown",
]);
}
if($message->animation and $cheek == "mk76"){
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->animation->file_id])->result->file_path;
file_put_contents("data/$from_id.gif",file_get_contents($file));
file_put_contents("data/$chat_id.txt","mk761");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*حسنا قم بارسال ميديا يجب ان تكون
 بصمہ او mp3*",'parse_mode'=>"markdown",
]);
}

if($message->audio and $cheek == "mk761"){
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path; file_put_contents("data/$chat_id.mp4",file_get_contents($file));
bot('sendvideo',[
'chat_id'=>$chat_id,
'video'=>new CURLFile("data/$chat_id.mp4"),
'thumb'=>new CURLFile("data/$from_id.gif"),
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'🔙','callback_data'=>'❌']],
]])
]); 
unlink("data/$from_id.gif");
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.txt");
}

if($message->voice and $cheek == "mk761") {
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->voice->file_id])->result->file_path; file_put_contents("data/$chat_id.mp4",file_get_contents($file));
bot('sendvideo',[
'chat_id'=>$chat_id,
'video'=>new CURLFile("data/$chat_id.mp4"),
'thumb'=>new CURLFile("data/$from_id.gif"),
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'🔙','callback_data'=>'❌']],
]])
]); 
unlink("data/$from_id.gif");
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.txt");
}
if($data == "ii"){
file_put_contents("data/$chat_id2.txt","ok");
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*لطفا قم بارسال صورة الان*",'parse_mode'=>"markdown",
]);
}
if($data == "ww"){
file_put_contents("data/$chat_id2.txt","ok76");
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*لطفا قم بارسال صورة الان*",'parse_mode'=>"markdown",
]);
}
if($message->photo and $cheek == "ok76"){
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->photo[0]->file_id])->result->file_path;
file_put_contents("data/$from_id.jpg",file_get_contents($file));
file_put_contents("data/$chat_id.txt","ok761");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*حسنا قم بارسال ميديا يجب ان تكون
 بصمہ او mp3*",'parse_mode'=>"markdown",
]);
}

if($message->audio and $cheek == "ok761"){
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path; file_put_contents("data/$chat_id.mp4",file_get_contents($file));
bot('sendvideo',[
'chat_id'=>$chat_id,
'video'=>new CURLFile("data/$chat_id.mp4"),
'thumb'=>new CURLFile("data/$from_id.jpg"),
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'🔙','callback_data'=>'❌']],
]])
]); 
unlink("data/$from_id.jpg");
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.txt");
}

if($message->voice and $cheek == "ok761") {
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->voice->file_id])->result->file_path; file_put_contents("data/$chat_id.mp4",file_get_contents($file));
bot('sendvideo',[
'chat_id'=>$chat_id,
'video'=>new CURLFile("data/$chat_id.mp4"),
'thumb'=>new CURLFile("data/$from_id.jpg"),
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'🔙','callback_data'=>'❌']],
]])
]); 
unlink("data/$from_id.jpg");
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.txt");
}
if($data == "oo"){
file_put_contents("data/$chat_id2.txt","okvoice");
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage',[
'chat_id'=>$update->callback_query->message->chat->id, 
'message_id'=>$update->callback_query->message->message_id,
'text'=>"*قم بارسال بصمه او اغنيه للتعديل عليها*",'parse_mode'=>"markdown",
]);
}
if($message->photo and $cheek == "ok"){
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->photo[0]->file_id])->result->file_path;
file_put_contents("data/$chat_id.jpg",file_get_contents($file));
file_put_contents("data/$chat_id.txt","ok1");
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*حسنا قم بارسال ميديا يجب ان تكون
 بصمہ او mp3*",'parse_mode'=>"markdown",
]);
}
if($message->audio and $cheek == "ok1"){
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path; file_put_contents("data/$chat_id.mp4",file_get_contents($file));
bot('sendVideoNote',[
'chat_id'=>$chat_id,
'video_note'=>new CURLFile("data/$chat_id.mp4"),
'thumb'=>new CURLFile("data/$from_id.jpg"),
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'🔙','callback_data'=>'❌']],
]])
]); 
unlink("data/$from_id.jpg");
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.txt");
}

if($message->voice and $cheek == "ok1") {
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->voice->file_id])->result->file_path; file_put_contents("data/$chat_id.mp4",file_get_contents($file));
bot('sendVideoNote',[
'chat_id'=>$chat_id,
'video_note'=>new CURLFile("data/$chat_id.mp4"),
'thumb'=>new CURLFile("data/$from_id.jpg"),
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'🔙','callback_data'=>'❌']],
]])
]); 
unlink("data/$from_id.jpg");
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.txt");
}
if($data == "❌"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*❦-  اهلا بك مجددا اختر من الاسفل ✔*",
'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'انشاء فديو نوت','callback_data'=>'ii'],['text'=>'انشاء فديو ','callback_data'=>'ww']],
[['text'=>'تعديل اسم البصمه او الاغنيه','callback_data'=>'oo']],
]])
]); 
unlink("data/$chat_id.mp4");
unlink("data/$chat_id.jpg");
unlink("data/$chat_id.txt");
unlink("data/mkmkmk.json");
unlink("data/$chat_id.mp3");
unlink("data/$chat_id.json");
unlink("data/$chat_id2.txt");
unlink("data/$from_id.jpg");
unlink("data/$chat_id.mp4");
}
$sttings = json_decode(file_get_contents("data/mkmkmk.json"),1);
if ($message->voice and  $cheek == "okvoice") {
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->voice->file_id])->result->file_path;
file_put_contents("data/$chat_id.mp3",file_get_contents($file));
bot('sendaudio',[
'chat_id'=>$chat_id,
'audio'=>new CURLFile("data/$chat_id.mp3"),
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'1'],['text'=>'✘- المؤدي . 2','callback_data'=>'2']],
[['text'=>'₯- الوصف','callback_data'=>'3']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]
])
]);
}
if($data == "1"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم الاغنيه',
]);
$sttings['data'] = "ADDNAME";
file_put_contents("data/mkmkmk.json",json_encode($sttings));
}
if($text and $sttings['data'] == "ADDNAME"){
$sttings['name'] = "$text";
unset($sttings['data']);
file_put_contents("data/mkmkmk.json",json_encode($sttings));
$sttings = json_decode(file_get_contents("data/mkmkmk.json"),true);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("data/$chat_id.mp3"),
'performer'=>$sttings['performer'],
'title'=>$sttings['name'],
'caption'=>$sttings['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'1'],['text'=>'✘- المؤدي . 2','callback_data'=>'2']],
[['text'=>'₯- الوصف','callback_data'=>'3']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]])]);}
if($data == "2"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم المؤدي الان',
]);
$sttings['data'] = "performer";
file_put_contents("data/mkmkmk.json",json_encode($sttings));
}
if($text and $sttings['data'] == "performer"){
$sttings['performer'] = "$text";
unset($sttings['data']);
file_put_contents("data/mkmkmk.json",json_encode($sttings));
$sttings = json_decode(file_get_contents("data/mkmkmk.json"),true);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("data/$chat_id.mp3"),
'performer'=>$sttings['performer'],
'title'=>$sttings['name'],
'caption'=>$sttings['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'1'],['text'=>'✘- المؤدي . 2','callback_data'=>'2']],
[['text'=>'₯- الوصف','callback_data'=>'3']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]])]);}
if($data == "3"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل المؤدي الان ',
]);
$sttings['data'] = "caption";
file_put_contents("data/mkmkmk.json",json_encode($sttings));
}
if($text and $sttings['data'] == "caption"){
$sttings['caption'] = "$text";
unset($sttings['data']);
file_put_contents("data/mkmkmk.json",json_encode($sttings));
$sttings = json_decode(file_get_contents("data/mkmkmk.json"),true);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("data/$chat_id.mp3"),
'performer'=>$sttings['performer'],
'title'=>$sttings['name'],
'caption'=>$sttings['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'1'],['text'=>'✘- المؤدي . 2','callback_data'=>'2']],
[['text'=>'₯- الوصف','callback_data'=>'3']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]])]);}
$sttingsd = json_decode(file_get_contents("data/mkmkmk.json"),true);
if ($message->audio and  $cheek == "okvoice") {
bot('deletemessage',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
]);
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path;
file_put_contents("data/$chat_id.mp3",file_get_contents($file));
bot('sendaudio',[
'chat_id'=>$chat_id,
'audio'=>new CURLFile("data/$chat_id.mp3"),
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'1'],['text'=>'✘- المؤدي . 2','callback_data'=>'2']],
[['text'=>'₯- الوصف','callback_data'=>'3']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]
])
]);
}
if($data == "11"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم الاغنيه',
]);
$sttingsd['data'] = "ADDNAME";
file_put_contents("data/mkmkmk.json",json_encode($sttingsd));
}
if($text and $sttingsd['data'] == "ADDNAME"){
$sttingsd['name'] = "$text";
unset($sttingsd['data']);
file_put_contents("data/mkmkmk.json",json_encode($sttingsd));
$sttingsd = json_decode(file_get_contents("data/mkmkmk.json"),true);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("data/$chat_id.mp3"),
'performer'=>$sttingsd['performer'],
'title'=>$sttingsd['name'],
'caption'=>$sttingsd['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'11'],['text'=>'✘- المؤدي . 2','callback_data'=>'22']],
[['text'=>'₯- الوصف','callback_data'=>'33']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]])]);}
if($data == "22"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل اسم المؤدي الان',
]);
$sttingsd['data'] = "performer";
file_put_contents("data/mkmkmk.json",json_encode($sttingsd));
}
if($text and $sttingsd['data'] == "performer"){
$sttingsd['performer'] = "$text";
unset($sttingsd['data']);
file_put_contents("data/mkmkmk.json",json_encode($sttingsd));
$sttingsd = json_decode(file_get_contents("data/mkmkmk.json"),true);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("data/$chat_id.mp3"),
'performer'=>$sttingsd['performer'],
'title'=>$sttingsd['name'],
'caption'=>$sttingsd['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'11'],['text'=>'✘- المؤدي . 2','callback_data'=>'22']],
[['text'=>'₯- الوصف','callback_data'=>'33']],
[['text'=>'- 🔙','callback_data'=>'❌']],
]])]);}
if($data == "33"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'ارسل الوصف الان ',
]);
$sttingsd['data'] = "caption";
file_put_contents("data/mkmkmk.json",json_encode($sttingsd));
}
if($text and $sttingsd['data'] == "caption"){
$sttingsd['caption'] = "$text";
unset($sttingsd['data']);
file_put_contents("data/mkmkmk.json",json_encode($sttingsd));
$sttingsd = json_decode(file_get_contents("data/mkmkmk.json"),true);
bot("sendaudio",[
"chat_id"=>$chat_id,
"audio"=>new CURLFile("data/$chat_id.mp3"),
'performer'=>$sttingsd['performer'],
'title'=>$sttingsd['name'],
'caption'=>$sttingsd['caption'],
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'ℭ- الاسم','callback_data'=>'11'],['text'=>'✘- المؤدي . 2','callback_data'=>'22']],
[['text'=>'₯- الوصف','callback_data'=>'33']],
[['text'=>'🔙','callback_data'=>'❌']],
]])]);}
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