<?php
require_once __DIR__ . '/legacy_guard.php';

require("admin.php");
include("admin.php");
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$chat_id = $message->chat->id;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$from_id2 = $update->callback_query->from->id;
$data = $update->callback_query->data;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
$username = $update->message->from->username;
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$chat_id = $message->chat->id;
$text = $message->text;
$data = $update->callback_query->data;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 =  $update->callback_query->message->message_id;
$name = $message->from->first_name;
$username = $message->from->username;
$tc = $update->message->chat->type;

mkdir("data");
$toch = json_encode([ 
'inline_keyboard'=>[
[['text'=>'اضف قناة نشر البصمات ' ,'callback_data'=>"AddCh1pasma"]],
[['text'=>'عرض قناة النشر' ,'callback_data'=>"showpos"],['text'=>'حذف قناة النشر' ,'callback_data'=>"depos"]],
[['text'=>"جلب نسخه 🗳" ,'callback_data'=>"geet"]],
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
اهلا بك يا [$name](tg://user?id=$chat_id)   
*في بوت البصمات والاغاني *.
*-------------------------------------------*";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}

if($data == "depos"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'هل أنت متأكد من أنك تريد حذف قناة النشر',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'تأكيد', 'callback_data'=>'okdepos'],['text'=>'الغاء','callback_data'=>'back']],
]])
]);
}
if($data == "okdepos"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'تم حذف قناة نشر البصمات',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
️[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
unset($sttings['AddCh1pasma']);
$Waw = json_encode($sttings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}

if($data == "AddCh1pasma"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'
الآن قم بارسال معرف قناتك مع @
او ايدي القناة ليتم حفظها ⚙
',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings['data'] = "AddCh1pasma";
$Waw = json_encode($sttings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if($text and $sttings['data'] == "AddCh1pasma" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم اضافه القناة [$text]
قم برفع البوت ادمن في القناة",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
$sttings['AddCh1pasma'] = "$text";
$sttings['data'] = "stop";
$Waw = json_encode($sttings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
###
if($data == "showpos"){
if($sttings['AddCh1pasma']){
$ch = $sttings['AddCh1pasma'];
}else{
$ch = "لاتوجد قناة ❌";}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$ch ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"back"]],
]])
]);
}
$info = json_decode(file_get_contents('data/info.json'),true);


$array = [
[['text'=>'البصمات','callback_data'=>"55"]],
[['text'=>'اضافة بصمة','callback_data'=>"op"],['text'=>'حول البوت','callback_data'=>"help"]]];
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
$makertext",
'parse_mode'=>"MarkDown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}}
$sttingsaddk = json_decode(file_get_contents("data/ARMOFadd.json"),true);
$addvoi = $sttingsaddk["$from_id"];
if($message->voice and $tc == 'private'){
$sttings[$from_id]['made'] = "voice";
$sttings[$from_id]['voice'] = $message->voice->file_id;
$Waw = json_encode($sttings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• قم الان بارسال عنوان المقطع الصوتي *",
'parse_mode'=>"MarkDown",'reply_to_message_id'=>$message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'الغاء','callback_data'=>"31"]],
]
])
]);
$sttingsaddk["$from_id"] = "ok";
file_put_contents("data/ARMOFadd.json",json_encode($sttingsaddk));
}
if($message->text and $text !="/start" and $sttings[$from_id]['made'] == "voice" and !in_array($text,$sttings)){
if($addvoi == "ok"){
$sttings[$from_id]['text'] = $text;
unset($sttings[$from_id]['made']);
$Waw = json_encode($sttings, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*
تم ارسال البصمه الى اللادمنيه
انتظر الموافقه عليها لطفا* .  ",'parse_mode'=>"MarkDown",'reply_to_message_id'=>$message->message_id
]);
bot('sendvoice', [
'chat_id' =>$admin,
'voice'=>$sttings[$from_id]['voice'],
'caption'=>$text,
'reply_markup' =>json_encode([
'inline_keyboard'=>[
[['text'=>"موافقه",'callback_data'=>"Kl$from_id"],['text'=>"رفض",'callback_data'=>"LK$from_id"]],
[['text'=>$name,'url'=>"tg://openmessage?user_id=$from_id"]],
]])
]);
$sttingsaddk["$from_id"] = "done";
file_put_contents("data/ARMOFadd.json",json_encode($sttingsaddk));
}
}
if($text and !$data and $sttings[$from_id]['made'] == "voice" and in_array($text,$sttings)){
if($addvoi == "ok"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'- هذا الرد موجود بلفعل في البوت مع بصمه خاصه به ارسل رد اخر للبصمه','reply_to_message_id'=>$message->message_id,
]);
}}
$info = json_decode(file_get_contents('data/info.json'),true);
$YesSher = str_replace("Kl","",$data);
if(preg_match("/(.*?)(Kl)(.*?)/",$data)){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage', [
'chat_id' =>$admin,
'text' =>"تمت الموافقه",'reply_to_message_id'=>$message->message_id,
]);
$vf = $sttings[$YesSher]['text'];
$tvc = $sttings[$YesSher]['voice'];
$info[$vf]["voice"] = $tvc;
file_put_contents('data/info.json', json_encode($info));
$sttings[$API_[0]]['voice'][] = $vf;
SaveAdminBot($sttings);
$vf = $sttings[$YesSher]['text'];
bot('sendvoice',[
'chat_id'=>$YesSher,
'voice'=>$info[$vf]["voice"],
'caption'=>"
تم الموافقه على بصمتك   
",'reply_to_message_id'=>$message->message_id,
]);
bot('sendvoice',[
'chat_id'=>$sttings['AddCh1pasma'],
'voice'=>$info[$sttings[$YesSher]['text']]["voice"],
'caption'=>"
 ".$sttings[$YesSher]['text'],
]);
unset($sttings[$YesSher]);
SaveAdminBot($sttings);
}
$NoDeL = str_replace("LK","",$data);
if(preg_match("/(.*?)(LK)(.*?)/",$data)){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage',[
'chat_id'=>$admin,
'text' =>"*تـم رفض البصمه بنجاح*",'reply_to_message_id'=>$message->message_id,
'parse_mode' =>"Markdown",
]);
bot('sendMessage', [
'chat_id' =>$NoDeL,
'text'=>"* تـم رفض بصمتك $NoDeL، *",'reply_to_message_id'=>$message->message_id,
'parse_mode' =>"Markdown",
]);
unset($sttings[$NoDeL]);
SaveAdminBot($sttings);
}
$inline = $update->inline_query->query; 
if($inline){ 
bot('answerInlineQuery', [ 
'inline_query_id' => $update->inline_query->id, 
'results' => json_encode([[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$inline", 
'title' => "$inline", 
'voice_file_id'=>$info[$inline]["voice"],
]])
]);
}
if($info[$inline]['voice'] == null){
$a = $sttings[$API_[0]]['voice'];
$reply_markup = '[';
$b = $sttings[$API_[0]]['voice'];
for($i=0;$i<count($b);$i++){
if(preg_match("/($inline)/", $b[$i])){
if($b[$i] != null and $info[$b[$i]]['voice'] != null){
$reply_markup .= '["type"=>"voice",
"id"=>base64_encode(rand(5,555)),
"voice_file_id"=>"'.$info[$b[$i]]['voice'].'",
"title"=>"'.$b[$i].'",
],';
}}
}
$id = $update->inline_query->from->id; 
$reply_markup .= ']';
$b = 'bot("answerInlineQuery",
 ["inline_query_id" => $update->inline_query->id,
"results" => json_encode(';
 $b .= $reply_markup;
 $b .= ')]);';
file_put_contents("data/serch$id.php",'<?php'."\n".$b);
include "data/serch$id.php";
}
unlink("serch".$update->chosen_inline_result->from->id.".php");
if($id){
unlink("data/serch$id.php");
}
$hhhhr = $sttings[$API_[0]]['voice'];
$u1 = $hhhhr[array_rand($hhhhr,1)];
$u2 = $hhhhr[array_rand($hhhhr,1)];
$u3 = $hhhhr[array_rand($hhhhr,1)];
$u4 = $hhhhr[array_rand($hhhhr,1)];
$u5 = $hhhhr[array_rand($hhhhr,1)];
$u6 = $hhhhr[array_rand($hhhhr,1)];
$u7 = $hhhhr[array_rand($hhhhr,1)];
$u8 = $hhhhr[array_rand($hhhhr,1)];
$u9 = $hhhhr[array_rand($hhhhr,1)];
$u10 = $hhhhr[array_rand($hhhhr,1)];
$u11 = $hhhhr[array_rand($hhhhr,1)];
$u12 = $hhhhr[array_rand($hhhhr,1)];
$u13 = $hhhhr[array_rand($hhhhr,1)];
$u14 = $hhhhr[array_rand($hhhhr,1)];
$u15 = $hhhhr[array_rand($hhhhr,1)];
$u16 = $hhhhr[array_rand($hhhhr,1)];
$u17 = $hhhhr[array_rand($hhhhr,1)];
$u18 = $hhhhr[array_rand($hhhhr,1)];
$u19 = $hhhhr[array_rand($hhhhr,1)];
$u20 = $hhhhr[array_rand($hhhhr,1)];
if($inline == ''){
bot('answerInlineQuery',[ 
'inline_query_id' => $update->inline_query->id, 
'results' => json_encode([[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u9", 
'title' => "$u9", 
'voice_file_id'=>$info[$u9]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u2", 
'title' => "$u2", 
'voice_file_id'=>$info[$u2]["voice"],   
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u3", 
'title' => "$u3", 
'voice_file_id'=>$info[$u3]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u5", 
'title' => "$u5", 
'voice_file_id'=>$info[$u5]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u6", 
'title' => "$u6", 
'voice_file_id'=>$info[$u6]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u7", 
'title' => "$u7", 
'voice_file_id'=>$info[$u7]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u8", 
'title' => "$u8", 
'voice_file_id'=>$info[$u8]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u9", 
'title' => "$u9", 
'voice_file_id'=>$info[$u9]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u10", 
'title' => "$u10", 
'voice_file_id'=>$info[$u10]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u19", 
'title' => "$u19", 
'voice_file_id'=>$info[$u19]["voice"],   
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u18", 
'title' => "$u18", 
'voice_file_id'=>$info[$u18]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u17", 
'title' => "$u17", 
'voice_file_id'=>$info[$u17]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u16", 
'title' => "$u16", 
'voice_file_id'=>$info[$u16]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u15", 
'title' => "$u15", 
'voice_file_id'=>$info[$u15]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u14", 
'title' => "$u14", 
'voice_file_id'=>$info[$u14]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u13", 
'title' => "$u13", 
'voice_file_id'=>$info[$u13]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u12", 
'title' => "$u12", 
'voice_file_id'=>$info[$u12]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u11", 
'title' => "$u11", 
'voice_file_id'=>$info[$u11]["voice"],
],[ 
'type'=>'voice',
'id' => base64_encode(rand(5,555)), 
'thumb_url'=>"https://t.me/u_nss/113403", 
'description'=>"$u20", 
'title' => "$u20", 
'voice_file_id'=>$info[$u20]["voice"],
]
])]);}
if($data == "55"){
$vo = array_rand($hhhhr,1);
$vo1 = array_rand($hhhhr,1);
$vo2 = array_rand($hhhhr,1);
$vo3 = array_rand($hhhhr,1);
$vo4 = array_rand($hhhhr,1);
$vo5 = array_rand($hhhhr,1);
$vo6 = array_rand($hhhhr,1);
$vo7 = array_rand($hhhhr,1);
$vo8 = array_rand($hhhhr,1);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
• $hhhhr[$vo]
• $hhhhr[$vo1]
• $hhhhr[$vo2]
• $hhhhr[$vo3]
• $hhhhr[$vo4]
• $hhhhr[$vo5]
• $hhhhr[$vo6]
• $hhhhr[$vo7]
• $hhhhr[$vo8]
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎
",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'التالي' ,'callback_data'=>"55"]],
[['text'=>'رجوع' ,'callback_data'=>"31"]],
]])
]);
}
if($data == "31"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$start",'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'. عرض البصمات .📑','callback_data'=>"55"]],
[['text'=>'. اضافة بصمة .❕','callback_data'=>"op"],['text'=>'حول البوت','callback_data'=>"help"]]
]
])
]);
$sttingsaddk["$from_id2"] = "don";
file_put_contents("data/ARMOFadd.json",json_encode($sttingsaddk));
}
if($data == "op" ){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
*
 حسنا عزيزي قم بارسال البصمه *
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'.رجوع.🔜','callback_data'=>"31"]],
]
])
]);
$sttingsaddk["$from_id2"] = "add";
file_put_contents("data/ARMOFadd.json",json_encode($sttingsaddk));
}
if($text == "اضف بصمه" or $text == "اظف بصمة" or $text == "اظف بصمة"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
* حسنا عزيزي قم بارسال البصمه *
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'.رجوع.🔜','callback_data'=>"31"]],
]
])
]);
$sttingsaddk["$from_id"] = "add";
file_put_contents("data/ARMOFadd.json",json_encode($sttingsaddk));
}
if($data == "help" ){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*
اهلا بك عزيزي
في بوت مشاركه الاصوات انلاين 
لعرض البصمات ارسل البصمات 
لعرض بصمه ارسل اسم البصمه
يمكنك استخدامها في المجموعات + الخاص 
قم بارسال البصمات الان  ليتم حفظها لك مباشرة 
ساقوم بالرد بالبصمات او الرد على الشخص ببصمه *
*للرد على شخص ببصمه قم بالرد عليه وارسال اسم البصمه 
لعرض بصمه ارسل اسم البصمه لاضافة بصمه قم بارسال البصمه بخاص البوت 
ثم قم بكتابة وصف للبصمه او اسم لها وانتظر موافقة المطور 
يمكنك عرض وارسال واضافة البصماة في البوت 
ارسل امر اضف بصمه لاضافة بصمة *
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'.رجوع.🔜','callback_data'=>"31"]],
]
])
]);
}
if($text =="/help" or $text =="/help@VOIE_BOT"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"

اهلا بك عزيزي
في بوت مشاركه الاصوات انلاين 
لعرض البصمات ارسل البصمات 
لعرض بصمه ارسل اسم البصمه
يمكنك استخدامها في المجموعات + الخاص 
قم بارسال البصمات الان  ليتم حفظها لك مباشرة 
ساقوم بالرد بالبصمات او الرد على الشخص ببصمه 
للرد على شخص ببصمه قم بالرد عليه وارسال اسم البصمه 
لعرض بصمه ارسل اسم البصمه لاضافة بصمه قم بارسال البصمه بخاص البوت 
ثم قم بكتابة وصف للبصمه او اسم لها وانتظر موافقة المطور 
يمكنك عرض وارسال واضافة البصماة في البوت 
ارسل امر اضف بصمه لاضافة بصمة 
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'. رجوع .🔜','callback_data'=>"31"]],
]
])
]);
}
if($text == "البصمات"){
$vo = array_rand($hhhhr,1);
$vo1 = array_rand($hhhhr,1);
$vo2 = array_rand($hhhhr,1);
$vo3 = array_rand($hhhhr,1);
$vo4 = array_rand($hhhhr,1);
$vo5 = array_rand($hhhhr,1);
$vo6 = array_rand($hhhhr,1);
$vo7 = array_rand($hhhhr,1);
$vo8 = array_rand($hhhhr,1);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
• $hhhhr[$vo]
• $hhhhr[$vo1]
• $hhhhr[$vo2]
• $hhhhr[$vo3]
• $hhhhr[$vo4]
• $hhhhr[$vo5]
• $hhhhr[$vo6]
• $hhhhr[$vo7]
• $hhhhr[$vo8]
﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎
",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'التالي' ,'callback_data'=>"55"]],
[['text'=>'رجوع' ,'callback_data'=>"31"]],
]])
]);
}
$re_msgid = $update->message->reply_to_message->message_id;
$rt = $update->message->reply_to_message;
if($message->text){ 
bot('sendvoice',['chat_id'=>$chat_id,
'voice'=>$info[$text]["voice"],
'caption'=>"
 $text
",'reply_to_message_id'=>$re_msgid,
]);
}
if($message->audio and $tc == 'private'){
$file = "https://api.telegram.org/file/bot".$API_KEY."/".bot('getfile',['file_id'=>$message->audio->file_id])->result->file_path;
file_put_contents('F_PPP.ogg',file_get_contents($file));
bot('sendvoice',[
'chat_id'=>$chat_id,
'voice'=>new CURLFile('F_PPP.ogg'),
'caption'=>"
عذرا لقد ارسلت ملفا صوتيا بترميز .mp3
لا باس قمت بتحويله الى بصمه يمكنك اضافتها للبوت اعد توجيه هذه البصمه لاضافتها لطفا ",
]);
unlink('F_PPP.ogg');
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