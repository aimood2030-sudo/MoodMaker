<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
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
$start = "اهلاََ بكْ 🤾🏻‍♂ [$name](https://telegram.me/$user) 
        
        في لعبة الروليت         
        يمكنك اللعب مع اصدقائك 
بمجرد ارسال كلمه *روليت* 
ارسل الاوامر لعرض اوامر البوت
        ";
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

في لوحه الاوامر ألخاصة لبوت روليت
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$first_name = $message->from->first_name;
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
if($text =="/start"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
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
$json = json_decode(file_get_contents("data/rolet.json"),true);
$ro_id = $json[$chat_id]["id"];
$ro_user = $json[$chat_id]["user"];
$count = count($json[$chat_id]["id"]);
$start = $json[$chat_id]["start"];
$arr = array_rand($ro_user, 1);
$win = $ro_user[$arr];



if($text == 'روليت'){
$json[$chat_id]["start"] = "on" ;
file_put_contents("data/rolet.json",json_encode($json));
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"* حسنا قم بارسال { مشاركه } لتنظم الى اللعبه* 🏌🏻‍♂ √",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
}
if($text == 'مشاركه' and !in_array($from_id ,$ro_id) and $json[$chat_id]["start"] == "on"){
$json[$chat_id]["id"][] = "$from_id" ;
$json[$chat_id]["user"][] = "$username" ;
file_put_contents("data/rolet.json",json_encode($json));
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*- قمت بالاشتراك في اللعبه * 🤽🏿 √",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
}elseif($text == 'مشاركه' and in_array($from_id ,$ro_id)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*قمت بالمشاركه بالفعل
انتظر حتى تبدأ اللعبه * 🤾🏻‍♂√",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
}

if($text == 'المشاركين'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*عدد المشاركين هو : $count * 🤹🏻‍♂ √",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
}

if($text == 'بدء' and $ro_id != null and $start != null and $count >= 2){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*جاري تصنيف الفائز 🥇 √*",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
sleep(4);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"* الفائز هو 🎖:* [@$win] √",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
$json[$chat_id]["start"] = "off" ;
unset($json[$chat_id]["id"]);
unset($json[$chat_id]["user"]);
file_put_contents("data/rolet.json",json_encode($json));
}elseif($text == 'بدء' and $start == "off"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" *انتهت اللعبه ارسل روليت 🤾🏻‍♂*√",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
}elseif($text == "بدء" and $count < 2){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" *لم يكتمل العدد المطلوب لبدأ اللعبه 🤾🏻‍♂*√",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
} 
if($text == 'انهاء اللعبه' and $start == "on"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" * تم انهاء اللعبه ارسل روليت للعب مره اخرى 🤾🏻‍♂*√",
'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 
]);
unset($json[$chat_id]["id"]);
unset($json[$chat_id]["user"]);
unset($json[$chat_id]["start"]);
file_put_contents("data/rolet.json",json_encode($json));
}
if($text == "الاوامر"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" *— — — — — — — — — — — — — —
اوامر اللعبة :
- روليت : لبدأ اللعبه
- مشاركه : للانضمام الى اللعبه 
- بدء : لدوران عجله روليت واختيار الفائز
- انهاء اللعبه : لانهاء اللعبه للرغبه بعدم اللعب
- المشاركين : لعرض عدد المشاركين 
— — — — — — — — — — — — — — *" ,'parse_mode' =>"markdown",
'reply_to_message_id'=>$message->message_id, 

]);}
