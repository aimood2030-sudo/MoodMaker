<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
mkdir("data");
$cheek = file_get_contents("data/$chat_id.txt");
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
$start = "*❦- اهلا بك يا*  [$name](tg://user?id=$chat_id)
*❦- في بوت انشاء وفحص لسته معرفات تلجرام *
*❦- قم بالاختيار من الاسفل*
-------------------------------";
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

في لوحه الاوامر ألخاصة لبوت الفحص
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array = [
[['text'=>'☍.عمل لسته ','callback_data'=>"kkl"],['text'=>'☀.فحص معرف','callback_data'=>"cheek"]],
[['text'=>'☍.فحص لسته ','callback_data'=>"cklist"]],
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
 if($text == '/start'){
bot('sendMessage',[
'chat_id'=>$update->message->chat->id,
'text'=>"
$start
$makertext",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
if($data == "backba"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
*❦- اهلا بك مجددا *
-------------------------------",'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'☍.عمل لسته ','callback_data'=>"kkl"],['text'=>'☀.فحص معرف','callback_data'=>"cheek"]],
[['text'=>'☍.فحص لسته ','callback_data'=>"cklist"]],
]
])
]);
}
if($data == "kkl"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*
❕:-حسنا لطفا قم بارسال المعرف بدون {@}
📋:-بهذا الشكل مثلا {aasdd●}
〽️:-يجب ان يحتوي المعرف على {●}*
",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]])
]);
}
if($data == "cklist"){
file_put_contents("data/$chat_id2.txt","ok");
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"حسنا ارسل اللسته #",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]])
]);
}
if($data == "cheek"){
file_put_contents("data/$chat_id2.txt","ok1");
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"حسنا ارسل المعرف #",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]])
]);
}
if($text and $cheek == "ok"){
$armofi = explode("\n",$text);
for($i = 0;$i<count($armofi);$i++){
$v = trim($armofi[$i],'@');
  $dev_a = file_get_contents('http://t.me/'.$v,null,null,0,1334);
preg_match('/property="og:description" content="(.*)">/',$dev_a,$match);
if($match[1] == ""){
$a =  "متاح ✔️ @".$v;
}else{
$a = "🚫";}
$b = $b.$a."\n";
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$b #",
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"♻️ تم اكتمال الفحص",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]])
]);
unlink("data/$chat_id.txt");
}
if($text and $cheek == "ok1"){
$v = trim($text,'@');
  $dev_a = file_get_contents('http://t.me/'.$v,null,null,0,1334);
preg_match('/property="og:description" content="(.*)">/',$dev_a,$match);
if($match[1] == ""){
$a =  "متاح ✔️ @".$v;
}  else{
$a = "🚫";}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$a  #",
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>" ✔ تم اكتمال الفحص",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]])
]);
unlink("data/$chat_id.txt");
}
$armofi = file_get_contents("data/$chat_id.txt");
if(preg_match("/(●)/",$text)){
$a = str_replace('●','a',$text); 
 $b = str_replace('●','b',$text); 
 $c = str_replace('●','c',$text); 
 $d = str_replace('●','d',$text); 
 $e = str_replace('●','e',$text); 
 $f = str_replace('●','f',$text); 
 $g = str_replace('●','g',$text); 
 $h = str_replace('●','h',$text); 
 $i = str_replace('●','i',$text); 
 $j = str_replace('●','j',$text); 
 $k = str_replace('●','k',$text); 
 $l = str_replace('●','l',$text); 
 $m = str_replace('●','m',$text); 
 $n = str_replace('●','n',$text); 
 $o = str_replace('●','o',$text); 
 $p = str_replace('●','p',$text); 
 $q = str_replace('●','q',$text); 
 $r = str_replace('●','r',$text); 
 $s = str_replace('●','s',$text); 
 $t = str_replace('●','t',$text); 
 $u = str_replace('●','u',$text); 
 $v = str_replace('●','v',$text); 
 $w = str_replace('●','w',$text); 
 $x = str_replace('●','x',$text); 
 $y = str_replace('●','y',$text); 
 $z = str_replace('●','z',$text);
 $a1 = str_replace('●','1',$text);
 $a2 = str_replace('●','2',$text);
 $a3 = str_replace('●','3',$text);
 $a4 = str_replace('●','4',$text);
file_put_contents("data/$chat_id.txt","
$a
$b
$c
$d
$e
$f
$g
$h
$i
$g
$k
$l
$m
$n
$o
$p
$q
$r
$t
$u");
bot('sendMessage',[ 
'chat_id'=>$chat_id,
'text'=>"`
@$a
@$b
@$c
@$d
@$e
@$f
@$g
@$h
@$i
@$j
@$h
@$i
@$j
@$k
@$l
@$m
@$n
@$o
@$p
@$r
@$t
@$u`",'parse_mode'=>"MarkDown",
"reply_markup"=>json_encode([
"inline_keyboard"=>[
[['text'=>'- افحص اللسته . 🗣','callback_data'=>'cklistt']],
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]
])
]); 
}
if($data == "cklistt"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"حسنا انتظر لطفا #",
]);
$armo = file_get_contents("data/$chat_id2.txt");
$armofi = explode("\n",$armo);
for($i = 0;$i<count($armofi);$i++){
 $v = trim($armofi[$i],'@');
  $dev_a = file_get_contents('http://t.me/'.$v,null,null,0,1334);
preg_match('/property="og:description" content="(.*)">/',$dev_a,$match);
if($match[1] == ""){
$a =  "متاح ✔️ @".$v;
}  else{
$a = "🚫";}
$b = $b.$a."\n";
}
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"`$b`#",'parse_mode'=>"MarkDown",
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"♻️ تم اكتمال الفحص",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'🔙' ,'callback_data'=>"backba"]],
]])
]);
unlink("data/$chat_id2.txt");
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