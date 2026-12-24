<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


include("admin.php");
@$update = json_decode(file_get_contents('php://input'));
@$message = $update->message;
@$text = $message->text;
@$chat_id = $message->chat->id;
@$username = $message->from->username;
@$from_id = $message->from->id;
@$message_id = $message->message_id;
@$tc = $update->message->chat->type;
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
$start = "مرحبا بك [$name] اختر من الازرار ادناه .";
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

في لوحه الاوامر ألخاصة لبوت الازرار
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array[] = [['text' => "ابدأ انلاين ✉", 'switch_inline_query' => "اكتب اسمك واسم حبيبتك بدل النص مثال احمد وفاطمه"]];
foreach($sttings["azrari"] as $key => $value){
$a = $sttings["type"][$key];
if($a == "callback_data"){
$ar = $value;
}else{
$ar = $sttings["azrar"][$value]["text"];
}
$array[] = [['text'=>$value,$a=>$ar]];
}



if($update->message){
$from_id = $update->message->from->id;
}else{
$from_id = $update->callback_query->from->id;
}

 function save($arr){
global $db;
global $botID;
 $Waw = json_encode($arr, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
function set($arr){
global $db;
global $botID;
 $Waw = json_encode($arr, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
function kep($arr){
$k = [];
$k = ['resize_keyboard'=>true];
for($i =0;$i<count($arr);$i++){
$y = [];
for($x=0;$x<count($arr[$i]);$x++){
$n = $arr[$i][$x]["text"];
if($n != null){
$y[] = ["text"=>$n];
}else{
unset($arr[$i]);
}
}
$y[] = ["text"=>"+|$i"];
$k["keyboard"][] = $y;
}
$k["keyboard"][] = [["text"=>"END | +"]];
return $k;
}
function kep3($arr){
$k = [];
$k = ['resize_keyboard'=>true];
for($i =0;$i<count($arr);$i++){
$y = [];
for($x=0;$x<count($arr[$i]);$x++){
$n = $arr[$i][$x]["text"];
if($n != null){
$y[] = ["text"=>$n];
}else{
unset($arr[$i]);
}
}
$y[] = ["text"=>"+|$i"];
$k["keyboard"][] = $y;
}
$k["keyboard"][] = [["text"=>"END | +"]];
$k["keyboard"][] = [["text"=>"رجوع"]];
return $k;
}


function kepu($arr){
$k = [];
$k = ['resize_keyboard'=>true];
for($i =0;$i<count($arr);$i++){
$y = [];
for($x=0;$x<count($arr[$i]);$x++){
$n = $arr[$i][$x]["text"];
if($n != null){
$y[] = ["text"=>$n];
}else{
unset($arr[$i]);
}
}
$k["keyboard"][] = $y;
}
$k["keyboard"][] = [["text"=>"رجوع"]];
return $k;
}
function kepustart($arr){
$k = [];
$k = ['resize_keyboard'=>true];
for($i =0;$i<count($arr);$i++){
$y = [];
for($x=0;$x<count($arr[$i]);$x++){
$n = $arr[$i][$x]["text"];
if($n != null){
$y[] = ["text"=>$n];
}else{
unset($arr[$i]);
}
}
$k["keyboard"][] = $y;
}
return $k;
}
function removeFromArr($arr,$val){
for($i=0;$i<count($arr);$i++){
for($y=0;$y<count($arr[$i]);$y++){
if($arr[$i][$y]["text"] == $val){
         unset($arr[$i][$y]);
     $arr[$i] = array_values($arr[$i]);  
if($arr[$i] == null){
unset($arr[$i]);
$arr = array_values($arr);  
     }
    return($arr);        
    }
   }
  }
}
function editarray($arr,$val,$new){
for($i=0;$i<count($arr);$i++){
for($y=0;$y<count($arr[$i]);$y++){
if($arr[$i][$y]["text"] == $val){
    $arr[$i][$y]["text"] = $new;
    return($arr);     
     }   
    }
   }
  }
if($message->text){
$a = $update->message->text;
$b = 'message';}
elseif($message->photo){
$a = $message->photo[2]->file_id;
$b = 'photo';}elseif($message->voice){
$a = $message->voice->file_id;
$b = 'voice';}elseif($message->audio){
$a = $message->audio->file_id;
$b= 'audio';}elseif($message->video){
$a = $message->video->file_id;
$b = 'video';}
elseif($message->sticker){
$a = $message->sticker->file_id;
$b = 'sticker';}
elseif($message->document){
$a = $message->document->file_id;
$b = 'document';}
$caption = $update->message->caption;

if($text == 'رجوع'){
$text = "/start";
}
$arrrm = ["رجوع","/start","END | +"];
$sttings = json_decode(mys($botID, "Get"),true);
$sttings = json_decode(mys($botID, "Get"),true);

if($from_id == $admin){
if(isset($sttings["mkeinfo"][$text]["button"]) and $text != "/start"){
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>"اسم الزر : $text
نوع الزر : قائمة 
 كليشة الترحيب والوصف : ".$sttings["mkeinfo"][$text]["start"]."

",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• تعديل اسم زر القائمة •",'callback_data'=>$sttings["myopt"].":".$text]],
[['text'=>"• تعديل وصف زر القائمة •",'callback_data'=>$sttings["myopt"]."◇".$text]],
[['text'=>"• حذف زر القائمة •",'callback_data'=>$sttings["myopt"]."-".$text]],
]
])
]);
}
$edu = explode("°",$data);
if($edu[0] == "bak"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
"text"=>"اسم الزر : ".$edu[1]."
نوع الزر : قائمة 
 كليشة الترحيب والوصف : ".$sttings["mkeinfo"][$edu[1]]["start"]."

",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• تعديل اسم زر القائمة •",'callback_data'=>$sttings["myopt"].":".$edu[1]]],
[['text'=>"• تعديل وصف زر القائمة •",'callback_data'=>$sttings["myopt"]."◇".$edu[1]]],
[['text'=>"• حذف زر القائمة •",'callback_data'=>$sttings["myopt"]."-".$edu[1]]],
]
])
]);
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if($sttings["datakey"] == "chmnvd"){
if($text !="/start" and $text !="رجوع" and $text !="END | +"){
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>"• تم تعديل اسم القائمة •",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
$sttings["mkeinfo"][$text] = $sttings["mkeinfo"][$sttings["last"]];
$sttings[$sttings["first"]] = editarray($sttings[$sttings["first"]],$sttings["last"],$text);
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
}
if($sttings["datakey"] == "changgh"){
if($text !="/start" and $text !="رجوع" and $text !="END | +"){
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>"• تم تعديل الوصف •",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
$sttings["mkeinfo"][$sttings["last3"]]["start"] = $text;
$sttings["datakey"] = "done";
Unset($sttings["last3"]);
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
}
if(preg_match('#(.*)◇(.*)#',$data)){
$efx = explode("◇",$data);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
• ارسل كليشة الترحيب والوصف الجديد
• المحتوى الحالي {".$sttings["mkeinfo"][$efx[1]]["start"]."}",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع •",'callback_data'=>"bak°".$efx[1]]],
]
])
]);
$sttings["datakey"] = "changgh";
$sttings["last3"] = $efx[1];
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}


if(preg_match('#(.*):(.*)#',$data)){
$efx = explode(":",$data);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
• ارسل الان الاسم الجديد
",'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع •",'callback_data'=>"bak°".$efx[1]]],
]
])]);
$sttings["datakey"] = "chmnvd";
$sttings["last"] = $efx[1];
$sttings["first"] = $efx[0];
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
exit();
}



if(!in_array($arrrm,$text) and $sttings["datakey"] == "dropstart"){
$array = ["text"=>$sttings["text"]];
$sttings[$sttings["myopt"]][$sttings["num"]][] = $array;
$sttings["mkeinfo"][$sttings["text"]] = ['key'=>"list","button"=>$sttings["text"],"start"=>$text];
$sttings["datakey"] = "done";
unset($sttings["text"]);
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح",
]);
}

if(!in_array($arrrm,$text) and $sttings["datakey"] == "dropstart1"){
$array = [["text"=>$sttings["text"]]];
$sttings[$sttings["myopt"]][] = $array;
$sttings["mkeinfo"][$sttings["text"]] = ['key'=>"list","button"=>$sttings["text"],"start"=>$text];
$sttings["datakey"] = "done";
unset($sttings["text"]);
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح",
]);
}

$dae = explode("🙃",$data);
if($dae[1] == "any"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل الان المحتوى المراد اضافته . 
• يمكنك ارسال ( نص او ملف او صوره او فديو او ملصق pdf او متحركه )",
]);
$sttings["datakey"] = "text2";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}


if($dae[1] == "any1"){
$sttings["datakey"] = "text";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل الان المحتوى المراد اضافته . 
• يمكنك ارسال ( نص او ملف او صوره او فديو او ملصق pdf او متحركه )",
]);
}
if($dae[1] == "list"){
$sttings["datakey"] = "dropstart";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• أرسل الان كليشة الترحيب ووصف القائمة .",
]);
}
if($dae[1] == "list1"){
$sttings["datakey"] = "dropstart1";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• أرسل الان كليشة الترحيب ووصف القائمة .",
]);
}
if($sttings["datakey"] == "ok"){
if($text !="/start" and $text !="رجوع" and $text !="END | +"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"•- يمكنك انشاء التالي : 

• يمكنك انشاء قائمة جديده عن طريق اختيار : قائمة
• يمكنك انشاء اكثر من محتوى عن طريق اختيار : محتوى",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"قائمة","callback_data"=>"1🙃list1"]],[['text'=>"محتوى","callback_data"=>"1🙃any1"]]
]
])
]);
$sttings["text"] = $text;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}}
if($message and $sttings["datakey"] == "text"){
$sttings["mkeinfo"][$sttings["text"]] = ['key'=>$a,'type'=>$b,'caption'=>$caption];
$array = [["text"=>$sttings["text"]]];
$sttings[$sttings["myopt"]][] = $array;
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
}



if($text == "END | +"){
$sttings["datakey"] = "ok";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
 bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• ارسل الان اسم الزر المراد اضافته .",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
}


if($text == "/start"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• مرحبا عزيزي الادمن يمكنك التحكم في ازرار البوت الخاص بك عن طريق الكيبورد 🦾

- اضغط على ( + ) لاضافه زر جديد
- اضغط على زر لاظهار قائمه التعديل الخاصه بال زر ( حذف - تعديل المحتوى - تعديل اسم الزر )

🤖",
'reply_markup'=>json_encode(kep($sttings["$text"]))
]);
$sttings["myopt"] = "$text";
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}

if(isset($sttings["mkeinfo"][$text]["button"]) and $text != "/start" and $text !="رجوع"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$sttings["mkeinfo"][$text]["start"],
'reply_markup'=>json_encode(kep3($sttings["$text"]))
]);
$sttings["myopt"] = "$text";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}

if($message and $sttings["datakey"] == "text2"){
$array = ["text"=>$sttings["text"]];
$sttings[$sttings["myopt"]][$sttings["num"]][] = $array;
$sttings["mkeinfo"][$sttings["text"]] = ['key'=>$a,'type'=>$b,'caption'=>$caption];
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
}



if( $sttings["datakey"] == "ok2" and $sttings["datakey"] != Null){
if($text !="/start" and $text !="رجوع" and $text !="END | +"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"- يمكنك انشاء التالي : 

• يمكنك انشاء قائمة جديده عن طريق اختيار : قائمة
• يمكنك انشاء اكثر من محتوى عن طريق اختيار : محتوى",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"قائمة","callback_data"=>"1🙃list"]],[['text'=>"محتوى","callback_data"=>"1🙃any"]]
]
])
]);
$sttings["text"] = $text;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
}
if($text != "END | +"){
 if(strpos($text,'|')!==false){
$ex = explode("|",$text)[1];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• ارسل الان اسم الزر المراد اضافته .",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
$sttings["datakey"] = "ok2";
$sttings["num"] = "$ex";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}}
if(isset($sttings["mkeinfo"][$text])){
if(!isset($sttings["mkeinfo"][$text]["button"])){
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>"
اسم الزر : {$text}
نوع الزر : محتوى
 ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• تعديل اسم الزر •",'callback_data'=>$sttings["myopt"]."▪︎".$text]],
[['text'=>"• حذف الزر • ",'callback_data'=>$sttings["myopt"]."-".$text]],
[['text'=>"• اضافة محتوى جديد •",'callback_data'=>$sttings["myopt"]."♡".$text]],
[['text'=>"• عرض المحتوى •",'callback_data'=>$sttings["myopt"]."♧".$text]]
]
])
]);
}
}
$exmdata = explode("₩",$data);
if($exmdata[0] == "bak"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
"text"=>"
اسم الزر : {$exmdata[1]}
نوع الزر : محتوى
 ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• تعديل اسم الزر •",'callback_data'=>$sttings["myopt"]."▪︎".$exmdata[1]]],
[['text'=>"• حذف الزر • ",'callback_data'=>$sttings["myopt"]."-".$exmdata[1]]],
[['text'=>"• اضافة محتوى جديد •",'callback_data'=>$sttings["myopt"]."♡".$exmdata[1]]],
[['text'=>"• عرض المحتوى •",'callback_data'=>$sttings["myopt"]."♧".$exmdata[1]]]
]
])
]);
Unset($sttings["last"]);
Unset($sttings["first"]);
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(preg_match('#(.*)♧(.*)#',$data)){
$ex = explode("♧",$data);
if(isset($sttings["mkeinfo"][$ex[1]]) and $from_id ==$admin){
if($sttings["mkeinfo"][$ex[1]]['type'] != "message"){
bot('send'.$sttings["mkeinfo"][$ex[1]]['type'],[
'chat_id'=>$chat_id2,
$sttings["mkeinfo"][$ex[1]]['type']=>$sttings["mkeinfo"][$ex[1]]['key'],
'caption'=>$sttings["mkeinfo"][$ex[1]]['caption']
]);}else{
bot('sendmessage',[
'chat_id'=>$chat_id2,
"text"=>$sttings["mkeinfo"][$ex[1]]['key']
]);
}
}
}
if(preg_match('#(.*)-(.*)#',$data)){
$ex = explode("-",$data);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم الحذف /start .",
]);
$sttings[$ex[0]] = removeFromArr($sttings[$ex[0]],$ex[1]);
unset($sttings[$ex[1]]);
unset($sttings["mkeinfo"][$ex[1]]);
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(!in_array($arrrm,$text) and $sttings["datakey"] == "change"){
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>"~ اسم الزر $text تم التعديل •",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
$sttings["datakey"] = "done";
$sttings["mkeinfo"][$text] = $sttings["mkeinfo"][$sttings["last"]];
$sttings[$sttings["first"]] = editarray($sttings[$sttings["first"]],$sttings["last"],$text);
unset($sttings["mkeinfo"][$sttings["last"]]);
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(preg_match('#(.*)▪︎(.*)#',$data)){
$ex = explode("▪︎",$data);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل اسم الزر الجديد •",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع •",'callback_data'=>"bak₩".$ex[1]]],
]
])
]);
$sttings["datakey"] = "change";
$sttings["last"] = $ex[1];
$sttings["first"] = $ex[0];
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if($message and $sttings["datakey"] == "changecon"){
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>"• تم تعديل محتوى الزر {$b} •",
'reply_markup'=>json_encode([
'keyboard'=>[
[['text'=>"رجوع"]]
],'resize_keyboard'=>true
])
]);
$sttings["mkeinfo"][$sttings["last"]] = ['key'=>$a,'type'=>$b,'caption'=>$caption];
$sttings["datakey"] = "done";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(preg_match('#(.*)♡(.*)#',$data)){
$ex = explode("♡",$data);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
• ارسل الان المحتوى المراد اضافته . 
• يمكنك ارسال ( نص او ملف او صوره او فديو او ملصق pdf او متحركه )

• المحتوى الحالي :  {".$sttings["mkeinfo"][$ex[1]]["type"]."}",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع •",'callback_data'=>"bak₩".$ex[1]]],
]
])
]);
$sttings["datakey"] = "changecon";
$sttings["last"] = $ex[1];
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
}
#endadmin
if($from_id  != $admin){
if($text == "/start"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$start."\n".$makertext,'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_markup'=>json_encode(kepustart($sttings["$text"]))
]);
$sttings["myopt"] = "$text";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}elseif(isset($sttings["mkeinfo"][$text]["button"]) and $text != "/start"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$sttings["mkeinfo"][$text]["start"],
'reply_markup'=>json_encode(kepu($sttings["$text"]))
]);
$sttings["myopt"] = "$text";
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if(isset($sttings["mkeinfo"][$text]) and $from_id !=$admin){
if($sttings["mkeinfo"][$text]['type'] != "message"){
bot('send'.$sttings["mkeinfo"][$text]['type'],[
'chat_id'=>$chat_id,
$sttings["mkeinfo"][$text]['type']=>$sttings["mkeinfo"][$text]['key'],
'caption'=>$sttings["mkeinfo"][$text]['caption']
]);}else{
bot('sendmessage',[
'chat_id'=>$chat_id,
"text"=>$sttings["mkeinfo"][$text]['key']
]);
}}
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

if($text == "fo"){
$sttings = null;
$Waw = json_encode($sttings, true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);}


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


?>
 