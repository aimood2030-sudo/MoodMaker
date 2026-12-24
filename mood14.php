<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");
require("admin.php");
$sttings = json_decode(mys($botID, "Get"),true);

echo $x;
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
 انا بوت هَمسة :
تسطيع أرسال هَمسة ( رسالة سرية ) في اي مكان
طريقة الأستخدام سهلة جدًا :
———————
📨 هَمسة لشَخص واحد فقط :
———————*
`@$userxxx سلام عليكم @user`
*———————*
*📨 هَمسة لـ اكثر من شَخص :
———————*
`@$userxxx سلام عليكم @user1 @user2 `
*———————
📨 هَمسة للكل :
———————*
`@$userxxx سلام عليكم @all`
*———————*
• اضغط على همسة بالميديا لمعرفة طرقة الهمس";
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

في لوحه الاوامر ألخاصة لبوت الهمسة
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array = [
[['text'=>"هَمسة لشخص", 'switch_inline_query_current_chat'=>'سلام عليكم @user1'],['text'=>"هَمسة لأشخاص", 'switch_inline_query_current_chat'=>'سلام عليكم @user1 @user2 ']],
 [['text'=>"هَمسة بالإيدي", 'switch_inline_query_current_chat'=>'سلام عليكم @296369326'],['text'=>"هَمسة بأكثر من إيدي", 'switch_inline_query_current_chat'=>'سلام عليكم @234444322 @987543332']],
[['text'=>"• همسه الميديا ", 'callback_data'=>'2m']]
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

$update = json_decode(file_get_contents("php://input"));
$message = $update->message;
$text = $message->text;
$chat_id = $message->chat->id;
$adminz = $admin;
$from_id = $message->from->id;
$message_id = $message->message_id;
$name = $message->from->first_name.' '.$message->from->last_name;
$user = strtolower($message->from->username);
$t =$message->chat->title; 

if(isset($update->callback_query)){
$up = $update->callback_query;
$chat_id = $up->message->chat->id;
$from_id = $up->from->id;
$user = strtolower($up->from->username); 
$name = $up->from->first_name.' '.$up->from->last_name;
$namerx = $up->from->first_name;
$message_id = $up->message->message_id;
$data = $up->data;
}
if(isset($update->inline_query)){
$chat_id = $update->inline_query->chat->id;
$from_id = $update->inline_query->from->id;
$name = $update->inline_query->from->first_name.' '.$update->inline_query->from->last_name;
$namerx = $update->inline_query->from->first_name;
$text_inline = $update->inline_query->query;
$message_id = $update->inline_query->inline_message_id; 
$user = strtolower($update->inline_query->from->username); 
}
$lasthamsa = json_decode(file_get_contents("hi.json"),1);
$hamsat = json_decode(file_get_contents("data/hamsat.json"),1);
$media = json_decode(file_get_contents("data/media.json"),true);
$uh = json_decode(file_get_contents("u.json"),true);
mkdir("data");
$ch="@cccmccc";
$status = bot('getChatMember',['chat_id'=>$ch,'user_id'=>$from_id,])->result->status;
$userjson = json_decode(file_get_contents("data/userhmsa.json"),true);
if (!file_exists("data/userhmsa.json")) {
 $put = [];
 file_put_contents("data/userhmsa.json", json_encode($put));
}
$fromjson = json_decode(file_get_contents("data/userr.json"),true);
if (!file_exists("data/userr.json")) {
 $put = [];
 file_put_contents("data/userr.json", json_encode($put));
}
if($update){
$users=str_replace('@','',$user);
if($users!=null){
$userjson["info"]["$users"]['id']="$from_id";
$userjson["info"]["$users"]['name']="$name";
file_put_contents("data/userhmsa.json", json_encode($userjson));
}
}
if($text_inline==null) { 
 bot('answerInlineQuery',[ 
'switch_pm_text' => "الدعم الفني",
'switch_pm_parameter' => 'Help',
'inline_query_id'=>$update->inline_query->id,
'results' => json_encode([[ 
 'type'=>'article', 
 'id'=>base64_encode(rand(5,555)), 
  'title'=>"أكتب محتوى الهمسة ثم يوزر الشخص", 
  'description'=>"@$userxxx سلام عليكم @user1 \n\n @$userxxx سلام عليكم @user1 @user2 ",'thumb_url'=>'https://roy.mythstore.net/Fz8/9B5A64A3-56A2-4BA1-AE25-6A95974B0FB8.jpeg','input_message_content'=>['parse_mode'=>'HTML','message_text'=>"طريقة الهمسة : \n لشخص واحد فقط :\n @$userxxx سلام عليكم @user \n لأكثر من شخص : \n @$userxxx سلام عليكم @user1 @user2 "], 
  ]]) 
]); 
}

if($text_inline and strpos($text_inline,'send')!==false ){ 
if(strpos($text_inline,'@')!==false){
$ex = explode("@", $text_inline);
$txt = $ex[0];
$us = str_replace($txt,"", $text_inline);
$co = count($ex);
if($co <= 2){
for($i=1;$i<count($ex);$i++){
$user_for =strtolower($ex[$i]);
$name_user = $userjson["info"]["$user_for"]['name'];
if($name_user!=null){
$l++;
$nn= $nn."@".$user_for;}else{$nn=$nn."@".$user_for;}}
}else{
$nn=$us;
}
$vo = str_replace(' ',"",$txt);
$ex3 = explode("-",$vo);
$code = $ex3[1];
$rand = rand(1111111111,9999999999);
$userh=str_replace(' ',"",$us);
$userh = strtolower($userh);
$hamsat["ok"][$code] = "$userh".'~@'.$user;
file_put_contents("data/hamsat.json",json_encode($hamsat,128|34|256));
$title = $media["info"]["$code"]['title'];
$no3= $media["info"]["$code"]['no3'];
$description = $media["info"]["$code"]['description'];
bot('answerInlineQuery',[ 
'inline_query_id'=>$update->inline_query->id, 
'cache_time'=>'0',
'results' => json_encode([[ 
'type'=>'article', 
'id'=>base64_encode(rand(5,555)), 
'title'=>"$title سرية الى { $nn }", 
'description'=>"هـو فقـط مـن يستطـيع $description", 
 'input_message_content'=>['message_text'=>"$title سرية الى { $nn }"], 
'reply_markup'=>['inline_keyboard'=>[ 
[ 
['text'=>'- عرض الهمسه ','switch_inline_query_current_chat'=>'get'.$no3.'-'.$code] 
], 
 ]] 
]]) 
]);
}else{
bot('answerInlineQuery',[ 
'inline_query_id'=>$update->inline_query->id,
 'cache_time'=>'0',
'results' => json_encode([[ 
'type'=>'article', 
'id'=>base64_encode(rand(5,555)), 
'title'=>"همسة ميديا ..", 
'description'=>"قم باضافة معرفات الاشخاص الذين تريد ارسال همستك  لهم ", 
 'input_message_content'=>['message_text'=>"."], 
]]) 
]); 
} 
}
$userrr = strtolower($update->inline_query->from->username); 
if(strpos($text_inline,'get')!==false) { 
$media = json_decode(file_get_contents("data/media.json"),true);
$hamsat = json_decode(file_get_contents("data/hamsat.json"),1);
$vo = str_replace(' ',"",$text_inline);
$ex3 = explode("-",$vo);
$code = $ex3[1];
$title = $media["info"]["$code"]['title'];
$description = $media["info"]["$code"]['description'];
$no3 = $media["info"]["$code"]['no3'];
$url = $media["info"]["$code"]['url'];
$file_idd = $media["info"]["$code"]['file_id'];
$mime_type = $media["info"]["$code"]['mime_type'];
$txt = $hamsat["ok"]["$code"];
$e = explode("~",$txt); 
$g = str_replace("@","",$e[0]);
$gg = str_replace("@","",$e[1]);
$userrr = strtolower($update->inline_query->from->username); 
if($userrr == $g or $userrr == $gg or $from_id == $admin){
bot('answerInlineQuery',[ 
'inline_query_id'=>$update->inline_query->id,   
  'cache_time'=>'0',
'results'=>json_encode([[ 
'type'=>$no3, 
 'id'=>base64_encode(rand(5,555)), 
"$url"=>"$file_idd", 
"thumb_url"=>"$file_idd", 
"mime_type"=>"$mime_type", 
'title'=>"$title..", 
'input_message_content'=>['message_text'=>"تم إستعراض الهمسة"], 
]]) 
]);return false;
}
else
{
bot('answerInlineQuery',[ 
'inline_query_id'=>$update->inline_query->id,
 'cache_time'=>'0',
'results' => json_encode([[ 
'type'=>'article', 
'id'=>base64_encode(rand(5,555)), 
'title'=>"همسة ميديا ..", 
'description'=>"الهمسة ليست لك لا تستطيع استعراضها  ", 
 'input_message_content'=>['parse_mode'=>'HTML','message_text'=>".لا تصير فضولي ؟"], 
]]) 
]);return false;
}
}
if($update->message->voice){
$file_id = $update->message->voice->file_id;
$rand=rand(1111111111,9999999999);
$media["info"]["$rand"]['no3']="voice";
$media["info"]["$rand"]['url']="voice_file_id";
$media["info"]["$rand"]['file_id']="$file_id";
$media["info"]["$rand"]['title']="🎙 هذه همسة صوت";
$media["info"]["$rand"]['description']=" سماعها";
$media["info"]["$rand"]['from_id']="$from_id";
file_put_contents("data/media.json", json_encode($media,128|34|256));
bot('sendvoice',[
'chat_id'=>$chat_id, 
'voice'=>$file_id,
'caption'=>"•  تم حفظ الهمسة الصوتية  . ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"مشاركة الهمسة",'switch_inline_query'=>'sendvoice-'.$rand]],
]
])
]);
}

if($update->message->photo){
$file_id = $update->message->photo[2]->file_id;
$rand=rand(1111111111,9999999999);
$media["info"]["$rand"]['no3']="photo";
$media["info"]["$rand"]['url']="photo_file_id";
$media["info"]["$rand"]['file_id']="$file_id";
$media["info"]["$rand"]['title']="• هذه همسة بـ صـورة";
$media["info"]["$rand"]['description']=" رؤية الصورة";
$media["info"]["$rand"]['from_id']="$from_id";
file_put_contents("data/media.json", json_encode($media,128|34|256));
bot('sendphoto',[
'chat_id'=>$chat_id, 
'photo'=>$file_id,
'caption'=>"•  تم حفظ الهمسة بــ الصورة . ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"مشاركة الهمسة",'switch_inline_query'=>'sendphoto-'.$rand]],
]
])
]);
}
if($update->message->video){
$file_id = $update->message->video->file_id;
$rand=rand(1111111111,9999999999);
$media["info"]["$rand"]['no3']="video";
$media["info"]["$rand"]['url']="video_file_id";
$media["info"]["$rand"]['file_id']="$file_id";
$media["info"]["$rand"]['title']="• هذه همسة بـ فيديو";
$media["info"]["$rand"]['description']=" مشاهدتة";
$media["info"]["$rand"]['from_id']="$from_id";
file_put_contents("data/media.json", json_encode($media,128|34|256));
bot('sendvideo',[
'chat_id'=>$chat_id, 
'video'=>$file_id,
'caption'=>"•  تم حفظ الهمسة بـ الفيديو  . ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"مشاركة الهمسة",'switch_inline_query'=>'sendvideo-'.$rand]],
]
])
]);
}
if($update->message->sticker){
$file_id = $update->message->sticker->file_id;
$rand=rand(1111111111,9999999999);
$media["info"]["$rand"]['no3']="sticker";
$media["info"]["$rand"]['url']="sticker_file_id";
$media["info"]["$rand"]['file_id']="$file_id";
$media["info"]["$rand"]['title']="• هذه همسة ملصق";
$media["info"]["$rand"]['description']=" رؤية الملصق";
$media["info"]["$rand"]['from_id']="$from_id";
file_put_contents("data/media.json", json_encode($media,128|34|256));
bot('sendsticker',[
'chat_id'=>$chat_id, 
'sticker'=>$file_id,
'caption'=>"•  تم حفظ الهمسة بــ الملصق . ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"مشاركة الهمسة",'switch_inline_query'=>'sendsticker-'.$rand]],
]
])
]);
}
if($update->message->document){
$r = $update->message->animation;
if($r){
$file_id = $update->message->document->file_id;
$rand=rand(1111111111,9999999999);
$media["info"]["$rand"]['no3']="gif";
$media["info"]["$rand"]['url']="gif_url";
$media["info"]["$rand"]['file_id']="$file_id";
$media["info"]["$rand"]['title']="• هذه همسة متحركة";
$media["info"]["$rand"]['description']=" مشاهدة الصورة المتحركة";
$media["info"]["$rand"]['from_id']="$from_id";
file_put_contents("data/media.json", json_encode($media,128|34|256));
bot('senddocument',[
'chat_id'=>$chat_id, 
'document'=>$file_id,

'caption'=>"• تم حفظ الهمسة بـ صورة متحركة  . ",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"مشاركة الهمسة",'switch_inline_query'=>'senddocument-'.$rand]],
]
])
]);
}}
if($text_inline) { 
if(strpos($text_inline,'@')!==false and strpos($text_inline,'send')==false and strpos($text_inline,'get')==false){
 $ex = explode("@", $text_inline);
 #if($ex)
 $txt= $ex[0];
 $us= str_replace($txt,"", $text_inline);
for($i=1;$i<count($ex);$i++){
$user_for =strtolower($ex[$i]);
$name_user=$userjson["info"]["$user_for"]['name'];
if($name_user!=null){
$l++;
$nn=$nn."".$name_user;
}else{
$nn=$nn." @".$user_for;
}}
$rand=rand(111111,999999);
mkdir("code");
$hamsat[$rand] = $txt;
file_put_contents("data/hamsat.json",json_encode($hamsat,128|34|256));
$userh=str_replace(' ',"", $us);
 $userh =strtolower($userh);
 $mb_str=mb_strlen($text,"utf-8");#str#$mb_str=mb_strlen($text_inline,"utf-8");
if(!preg_match("/(@all)/",$nn)){
bot('answerInlineQuery',[ 
'switch_pm_text' => "الدعم الفني",
'switch_pm_parameter' => 'Help',
'inline_query_id'=>$update->inline_query->id,
'results' => json_encode([[ 
 'type'=>'article', 
 'id'=>base64_encode(rand(5,555)), 
 'title'=>" هذه الهمسة سرية الى $nn ", 
 'description'=>"هو فقط من سيتمكن من رؤيتها",'thumb_url'=>'https://roy.mythstore.net/Fz8/9B5A64A3-56A2-4BA1-AE25-6A95974B0FB8.jpeg','input_message_content'=>['message_text'=>" همسة سرية الى ($nn) "], 
'reply_markup'=>['inline_keyboard'=>[
[['text'=>'إظهار الهمسة ','callback_data'=>$rand.'to'.$userh.'to'.$from_id]],
[['text'=>" اهمس ل $namerx ",'switch_inline_query_current_chat'=>" هلا @$user"]],
]] 
]]) 
]); return false;
}else{
bot('answerInlineQuery',[ 
'switch_pm_text' => "الدعم الفني",
'switch_pm_parameter' => 'Help',
'inline_query_id'=>$update->inline_query->id,
'results' => json_encode([[ 
 'type'=>'article', 
 'id'=>base64_encode(rand(5,555)), 
 'title'=>" هذه الهمسة للجميع🥳", 
 'description'=>"تسطيع المجموعة بأكملها فتح الهمسة",'thumb_url'=>'https://roy.mythstore.net/Fz8/9B5A64A3-56A2-4BA1-AE25-6A95974B0FB8.jpeg','input_message_content'=>['message_text'=>"هذه الهمسة للجميع🥳"], 
'reply_markup'=>['inline_keyboard'=>[ 
 [['text'=>'إظهار الرسالة 🥳','callback_data'=>$rand.'to'.$userh.'to'.$from_id]],]]]]) 
]); 
}
}else{
$rand=rand(111111,999999);
mkdir("code");
$hamsat[$rand] = $text_inline;
file_put_contents("data/hamsat.json",json_encode($hamsat,128|34|256));
$fromjson = json_decode(file_get_contents("data/userr.json"),true);
$member = $fromjson["info"]["member"];
$member = array_reverse($member);
for($i=0;$i<count($member);$i++){
$mem=$member[$i];
if(!preg_match("/(@all)/",$mem)){
$res[$i] = [
 'type'=>'article', 
 'id'=>base64_encode(rand(5,555)), 
 'title'=>"  هذه الهمسة سرية الى $mem ", 
 'description'=>"هو فقط من سيتمكن من رؤيتها",'thumb_url'=>'https://roy.mythstore.net/Fz8/9B5A64A3-56A2-4BA1-AE25-6A95974B0FB8.jpeg','input_message_content'=>['message_text'=>" همسة سرية الى ($mem) "], 
'reply_markup'=>['inline_keyboard'=>[ 
 [['text'=>'إظهار الهمسة ','callback_data'=>$rand.'to'.$mem.'to'.$from_id]], 
[['text'=>" اهمس ل $namerx ",'switch_inline_query_current_chat'=>" هلا @$user"]],
 ]]];
}else{
$res[$i] = [
 'type'=>'article', 
 'id'=>base64_encode(rand(5,555)), 
 'title'=>" هذه الهمسة للجميع🥳", 
 'description'=>"تسطيع المجموعة بأكملها فتح الهمسة",'thumb_url'=>'https://roy.mythstore.net/Fz8/9B5A64A3-56A2-4BA1-AE25-6A95974B0FB8.jpeg','input_message_content'=>['parse_mode'=>'HTML','message_text'=>"هذه الهمسة للجميع🥳"], 
'reply_markup'=>['inline_keyboard'=>[ 
 [['text'=>'إظهار الرسالة 🥳','callback_data'=>$rand.'to'.$mem.'to'.$from_id]], 
]]];
}
if($i==5){
break;
}
}
$r = json_encode($res);
 file_put_contents("r.txt",$r);
 bot('answerInlineQuery',[
'inline_query_id'=>$update->inline_query->id, 
'results' =>($r)
]);
} 
}
if (preg_match("#(.*)to(.*)#",$data)) { 
$ex = explode("to", $data); 
$rand=$ex[0];
$from=$ex[1];
$custom=$ex[2];
$e=explode("@",$from); 
$user=str_replace("@","",$user);
$txt=$hamsat[$rand];
if(in_array($user,$e) and $user!=null or in_array($from_id,$e) or $from_id==$custom or $from_id== $admin or $from_id== $adminz or in_array("all",$e) or $data =="home" or $data == "2m"){
$mb_str=mb_strlen($txt,"utf-8");
if($mb_str<=200){
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>$txt, 
'show_alert'=>true 
]);return false;
}else{
 bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"عذرًا الهمسة طويلة جدًا سيتم إرسالها في خاص البوت ", 
'show_alert'=>true 
]); 
bot('sendMessage',[
  'chat_id'=>$from_id,
  'text'=>"محتوى الهمسة : 
  $txt
",
  ]);return false;
}
}else{ 
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"ناسف, لا يمكنك رؤية هذه الهمسة لانها 
غير موجهة لك .", 
'show_alert'=>true 
]); 
} 


 $cjson = json_decode(file_get_contents("data/custom.json"),true);
$ex2 = explode("@", $from);
for($i=0;$i<count($ex2);$i++){
$user_for =strtolower($ex2[$i]);
if($user_for!=null){
if(!in_array('@'.$user_for,$cjson[$custom])){
$cjson[$custom][]="@$userxxx_for";}
}}
file_put_contents("data/custom.json", json_encode($cjson));
}
if($text == "/start"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text' =>"$start

$makertext",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
 'reply_markup'=>json_encode([
 'inline_keyboard' =>$array])]);}
if(preg_match("/(Help)(.*?)/",$text)){
 bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>"أهلًا بك في الدعم الفني الخاص بالبوت
  إذا واجهتك مشكلة لا تتردد في إبلاغنا
  أيضًا إذا خطرت على بالك فكرة لا تتردد في مشاركتها معنا:
  1 - @ArMoF",
  'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"ArMoF", 'url'=>'t.me/ArMoF']],
]
])
]);
}
if($data=="2m" ){
bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id,
 'text'=>"
معرف استخدم الهمسـه

اول بـوت فـي التليجرام تقدر تهمس
صوت + صوره + ملصـق + متحرك

فقـط ادخل البـوت ارسل اي شي ملصق صور الخ...

بعدين اضغط مشاركه الهمسه وحدد الشخص راح تكون كذا بس انت ضيف معرف الشخص  

@$userxxx sendsticker-12346677643@x",
'disable_web_page_preview'=> true ,
 'parse_mode'=>"Markdown",
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
 [['text'=>"• رجوع ", 'callback_data'=>'home']],
]
])
]);
}
if($data=="home"){
bot('editMessageText',[
 'chat_id'=>$chat_id,
 'message_id'=>$message_id,
 'text'=>"
*
 انا بوت هَمسة :
تسطيع أرسال هَمسة ( رسالة سرية ) في اي مكان
طريقة الأستخدام سهلة جدًا :
———————
📨 هَمسة لشَخص واحد فقط :
———————*
`@$userxxx سلام عليكم @user`
*———————*
*📨 هَمسة لـ اكثر من شَخص :
———————*
`@$userxxx سلام عليكم @user1 @user2 `
*———————
📨 هَمسة للكل :
———————*
`@$userxxx سلام عليكم @all`
*———————*
• اضغط على همسة بالميديا لمعرفة طرقة الهمس",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
 'reply_markup'=>json_encode([
 'inline_keyboard' =>[
[['text'=>"هَمسة لشخص", 'switch_inline_query_current_chat'=>'سلام عليكم @user1'],['text'=>"هَمسة لأشخاص", 'switch_inline_query_current_chat'=>'سلام عليكم @user1 @user2 ']],
 [['text'=>"هَمسة بالإيدي", 'switch_inline_query_current_chat'=>'سلام عليكم @296369326'],['text'=>"هَمسة بأكثر من إيدي", 'switch_inline_query_current_chat'=>'سلام عليكم @234444322 @987543332']],
[['text'=>"• همسه الميديا ", 'callback_data'=>'2m']],
]])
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

`[".$GLOBALS['start']."]`",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين الرساله",'callback_data'=>"pthi"],['text'=>"مسح الرساله",'callback_data'=>"delhi"]],
[['text'=>"رجوع" ,'callback_data'=>"back"]]
]])
]);
}