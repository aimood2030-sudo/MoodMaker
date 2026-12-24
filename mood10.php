<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");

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
$message_id = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
$name = $update->message->from->first_name;
$from_id = $update->message->from->id;

mkdir("data");
$cheek = file_get_contents("data/$chat_id.txt");
$sttings = json_decode(mys($botID, "Get"),true);
$toch = json_encode([ 
'inline_keyboard'=>[
[['text'=>"جلب نسخه 🗳" ,'callback_data'=>"geet"]],
[['text'=>'تعين قناة الاهداء 🗳' ,'callback_data'=>"setvoice"],['text'=>'عرض القناة 👁' ,'callback_data'=>"sevoice"]],
[['text'=>'حذف قناة الاهداء 🚫' ,'callback_data'=>"delvoice"]],
[['text'=>"رجوع" ,'callback_data'=>"back"]],
]]);
if($data == "toch" and $toch !=null){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
"text"=>"⚙: اهلا بك عزيزي 

في لوحه الاوامر ألخاصة لبوت البصمات",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
if($data == "setvoice" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"‼ ارسل الان ايدي قناة الاهداء 
🖇 او معرف القناة مع ال  @",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings['data'] = "setvoice";
$Waw = json_encode($ARM, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($text and $sttings['data'] == "setvoice" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم حفظ قناة الاهداء $text",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings['voicech'] = "$text";
unset($sttings['data']);
$Waw = json_encode($ARM, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
if($data == "sevoice" and $chat_id2 == $admin){
if($sttings['voicech']){
$ch = $sttings['voicech'];
}else{
$ch = "لاتوجد قناة ❌";}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>$ch,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
}
if($data == "delvoice" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"تم حذف قناة الاهداء".$sttings['voicech'],
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
unset($sttings['voicech']);
$sttings['data'] = "setvoice";
$Waw = json_encode($ARM, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}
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
}if(!$sttings['wellcom']){
$start = "
*❦- اهلا بك يا* "."[$name](tg://user?id=$chat_id)"."
*في بوت اهداء الاغاني*
*❦- قم بارسال الاغنيه الان بشكل بصمه 
❦-وارسل الاهداء لنشره في قناة الاهداء*
*‼️ معرف البوت*  `@".$user."`
-------------------------------";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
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
if($text != null){
 if($text == '/start'){
bot('sendMessage',[
'chat_id'=>$update->message->chat->id,
'text'=>"
$start
$makertext",'parse_mode'=>"MarkDown",'disable_web_page_preview'=>true,
'reply_markup' =>json_encode([
'inline_keyboard'=>$array
])
]);
}}
if($message->voice){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
قم الان بارسال الاهداء
مثال من علي لهدى 🎶.
————*",'parse_mode'=>"MarkDown",
]);
$settings[$chat_id]['made'] = "voice";
$settings[$chat_id]['voice'] = $message->voice->file_id;
file_put_contents("data/settings.json",json_encode($settings));
}
$info = json_decode(file_get_contents("data/info.json"),true);
$u_nss2 = explode("\n",file_get_contents("data/red"));
$u_nss3 = count($u_nss2)-1;
if($message->text and $text !="/start" and !$data and $settings[$chat_id]['made'] == "voice"){
$settings[$chat_id]['text'] = $text;
unset($settings[$chat_id]['made']);
file_put_contents("data/settings.json",json_encode($settings));
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*تم ارسال البصمه الى اللادمنيه انتظر الموافقه*",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
]);
bot('sendvoice', [
'chat_id' =>$admin,
'voice'=>$settings[$chat_id]['voice'],
'caption'=>$text,
'reply_markup' =>json_encode([
'inline_keyboard'=>[
[['text'=>"موافقه",'callback_data'=>"Kl$chat_id"],['text'=>"رفض",'callback_data'=>"LK$chat_id"]],
[['text'=>$name,'url'=>"tg://openmessage?user_id=$from_id"]],
]])
]);
}
$info = json_decode(file_get_contents("data/info.json"),true);
$YesSher = str_replace("Kl","",$data);
if(preg_match("/(.*?)(Kl)(.*?)/",$data)){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage', [
'chat_id' =>$admin,
'text' =>"*تمت الموافقه*",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
]);
$vf = $settings[$YesSher]['text'];
$tvc = $settings[$YesSher]['voice'];
$info[$vf]["voice"] = $tvc;
file_put_contents("data/info.json", json_encode($info));
file_put_contents("data/red", "\n" . $vf, FILE_APPEND);
$vf = $settings[$YesSher]['text'];
bot('sendvoice',[
'chat_id'=>$YesSher,
'voice'=>$info[$vf]["voice"],
'caption'=>"*💕:تم الموافقه ع بصمتك     ❕:قناة البصمات @".$sttings['voicech'],'disable_web_page_preview'=>true,
]);
$m = $settings[$YesSher]['text'];
bot('sendvoice',[
'chat_id'=>$sttings['voicech'],
'voice'=>$info[$settings[$YesSher]['text']]["voice"],
'caption'=>"*$m*",'parse_mode'=>"MarkDown",
]);
unset($settings[$YesSher]);
}
$NoDeL = str_replace("LK","",$data);
if(preg_match("/(.*?)(LK)(.*?)/",$data)){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage',[
'chat_id'=>$admin,
'text' =>"*❌تـم رفض البصمه بنجاح*",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
]);
bot('sendMessage', [
'chat_id' =>$NoDeL,
'text'=>'*❌تـم رفض بصمتك ، *',
'parse_mode' =>"Markdown",
]);
unset($settings[$NoDeL]);
}
if ($message->audio) {
	$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path;
	    file_put_contents("co/$chat_id.ogg",file_get_contents($file));
	    bot('sendvoice',[
	'chat_id'=>$chat_id,
	'voice'=>new CURLFile("co/$chat_id.ogg"),
'caption'=>"* قمت بأرسال mp3 
لابأس قمت بتحويل صيغة الاغنيهة لك
فقط قم بأعادة توجيه هذه الاغنية الى البوت وارسال الاهداء 🎧
*",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id 
]);
unlink("co/$chat_id.ogg");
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
######@x ch @php_aba ####