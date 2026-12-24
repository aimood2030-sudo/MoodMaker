<?php require("function.php");

require("admin.php");
$update = json_decode(file_get_contents('php://input'));
$edname = $editm ->from->first_name;
$message = $update->message;
$mesid = $message->message_id;
$mid = $message->message_id;
$chat_id = $message->chat->id;
$mtext = $message->text;
$forward = $update->message->forward_from;
$editm = $update->edited_message;
$fadmin = $message->from->id;
$update = json_decode(file_get_contents('php://input'));
$ufname = $efede['message']['from']['first_name'];
$uname = $efede['message']['from']['last_name'];
$channel = $update->channel_post;
$channel_text = $channel->text;
$channel_mid = $channel->message_id;
$channel_id = $channel->chat->id;
$channel_user = $channel->chat->username;
$chanel_doc = $channel->document;
$chanel_video = $channel->video;
$channel_Title = $channel->chat->title;
$channel_audio = $channel->audio;
$channel_audioTitle = $channel_audio->title;
$message_ch = $update->channel_post;
$message_ch_photo = $message_ch->photo;
$channel_id = $channel->chat->id;
$channel_poto = $channel->photo;
$name = $message ->from->first_name;
$message = $update->message;
$mesid = $message->message_id;
$mid = $message->message_id;
$chat_id = $message->chat->id;
$mtext = $message->text;
$forward = $update->message->forward_from;
$editm = $update->edited_message;
$fadmin = $message->from->id;
$step=file_get_contents("data/$fadmin/name.txt");
if(isset($update->message)){
$message = $update->message;
$text = $message->text;
$chat_id = $message->chat->id;
$from_id = $message->from->id;
$message_id = $message->message_id;
$first_name = $message->from->first_name;
$username = $message->from->username;}
$cannel = "@$channel_user";
if(isset($update->channel_post)){
$chid  = $update->channel_post->chat->id;
$chtext = $update->channel_post->text;
$messageid = $update->channel_post->message_id;
$document = $update->channel_post->document;
$sticker = $update->channel_post->sticker;
$photo = $update->channel_post->photo;
$video = $update->channel_post->video;
$forward = $update->channel_post->forward_from_chat;
$contact = $update->channel_post->contact;
$audio = $update->channel_post->audio;
$voice = $update->channel_post->voice;
}

$bi = "@$userxxx";
$documents = "المتحركة";
$stickers = "الملصقات";
$photos = "الصور";
$videos = "الفيديو";
$forwards = "التوجيه";
$contacts = "المواقع";
$audios = "الصوت";
$links = "الروابط";
$voicasds = "حقوق الصوت";
$usernames = "المعرفات";
mkdir("data");
$chtext = $update->channel_post->text;
$messageid2 = $update->callback_query->message_id;
$data = $update->callback_query->data;
$channel = "@$userxxx";

if($update->channel_post){
$from_id = $update->channel_post->from->id;
$chid  = $update->channel_post->chat->id;
}else{
$from_id = $update->callback_query->from->id;
$chid  = $update->callback_query->message->chat->id;
}

$statjson = json_decode(file_get_contents("https://api.telegram.org/bot".$API_KEY."/getChatMember?chat_id=$chid&user_id=".$from_id),1);
$status = $statjson['result']['status'];

$setHemaia = json_decode(file_get_contents("data/hm"),1);
function SavehemaiaCh($arr){
	file_put_contents("data/hm",json_encode($arr));
	}
if($setHemaia[$chid]["administrator"]=="❎"){
$administrato = ❎;
}else{
$administrato = $status;
}
if(!$setHemaia[$chid]['text']){
$setHemaia[$chid]["text"]="✅";
$setHemaia[$chid]["photo"]="✅";
$setHemaia[$chid]["video"]="✅";
$setHemaia[$chid]["sticker"]="✅";
$setHemaia[$chid]["document"]="✅";
$setHemaia[$chid]["forward"]="✅";
$setHemaia[$chid]["audio"]="✅";
$setHemaia[$chid]["contact"]="✅";
$setHemaia[$chid]["link"]="✅";
$setHemaia[$chid]["username"]="✅";
$setHemaia[$chid]["voicasd"]="✅";
$setHemaia[$chid]["forward"]="✅";
$setHemaia[$chid]["eidtmidia"]="✅";
$setHemaia[$chid]["administrator"]="✅";
SavehemaiaCh($setHemaia);
}

if(preg_match('/^(مسح) (.*)/', $chtext, $deleter)){
for($m=$messageid; $m>=$messageid-$deleter[2]; $m--){
bot('deletemessage',[
'chat_id' => $chid,
'message_id' =>$m,]);
}
bot('sendmessage',[
'chat_id' => $chid,
'text' =>"🕷: تم *$chtext* من رسائل المنشورات",'parse_mode'=>"markdown",
]);
}

if(!$sttings['wellcom']){
$start = "• 👋🏻 مرحباً بك ، في بوت حماية القنوات من الميديا الأفضل والأقوى والأول في التيليجرام 🍃

⬜️ عن طريق هذا البوت تستطيع حماية قناتك وقفل وفتح الميديا ألخ

⬜️ أرفع البوت أدمن بـ قناتك مباشرة ، ثم أرسل تفعيل في القناة ثم أرسل  الاوامر لـ عرض أوامر القفل والفتح ✔️--------------------------------
✅ HELPERS ➧ (/hellp)🧸.
✅ BOTUSER ➧ ([@".$userxxx.")]🧸.
--------------------------------";
}else{
$start = str_replace(['¤name','¤username','¤id'],[$name,$usem,$id],$sttings['wellcom']);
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

في لوحه الاوامر ألخاصة لبوت الحماية
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}

$first_name = $update->message->from->first_name;
$array[] = [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]];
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
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"$start
$makertext",'parse_mode'=> 'markdown','disable_web_page_preview'=>true,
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

if($chtext == "/admin" or $chtext == "مساعده" or $chtext == "/sttings" or $chtext == "/setting" or $chtext == "الاعدادات" or $chtext == "الاوامر"){
if($status = 'creator' or $administrato == 'administrator'){
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"*⚙: CHANNEL STTING
-------------------
❎: تعني مقفول     .
✅: تعني مفتوح     .
-------------------*",'parse_mode'=>'markdown','message_id'=>$message_ch_mid,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• الصور ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["photo"],'callback_data'=>"1¤photo"]],
[['text'=>'• الفديو ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["video"],'callback_data'=>"1¤video"]],
[['text'=>'• الموسيقى ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["audio"],'callback_data'=>"1¤audio"]],
[['text'=>'• الملفات ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["document"],'callback_data'=>"1¤document"]],
[['text'=>'• الحقوق ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["eidtmidia"],'callback_data'=>"1¤eidtmidia"]],
[['text'=>'• التوجيه ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["forward"],'callback_data'=>"1¤forward"]],
[['text'=>'• الرسائل ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["text"],'callback_data'=>"1¤text"]],
[['text'=>'• المواقع ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["contact"],'callback_data'=>"1¤contact"]],
[['text'=>'• الملصقات ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["sticker"],'callback_data'=>"1¤sticker"]],
[['text'=>'• الروابط ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["link"],'callback_data'=>"1¤link"]],
[['text'=>'• المعرفات ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["username"],'callback_data'=>"1¤username"]],
[['text'=>'• حقوق الاغاني ' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["voicasd"],'callback_data'=>"1¤voicasd"]],
[['text'=>'• تحكم المشرفين' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["administrator"],'callback_data'=>"myadmins"]],
[['text'=>'.🔜 الكل • ' ,'callback_data'=>"⚙"],['text'=>"⚙",'callback_data'=>"2¤"]],
[['text'=>'. استخدام الاوامر النصية • ' ,'callback_data'=>"sodoset"]],
[['text'=>'• استخدم البوت في قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]] 
])
]);
}
}
$max = explode("¤",$data);
if($max[0] == "1"){
if($status == 'creator' or $administrato == 'administrator'){
if($setHemaia[$chid][$max[1]]!=="✅"){
$iu = "✅";
}else{
$iu = "❎";
}
$setHemaia[$chid][$max[1]] = $iu;
SavehemaiaCh($setHemaia);
bot('editMessageReplyMarkup',[
'chat_id'=>$chid,
'message_id'=>$update->callback_query->message->message_id,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• الصور ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["photo"],'callback_data'=>"1¤photo"]],
[['text'=>'• الفديو ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["video"],'callback_data'=>"1¤video"]],
[['text'=>'• الموسيقى ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["audio"],'callback_data'=>"1¤audio"]],
[['text'=>'• الملفات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["document"],'callback_data'=>"1¤document"]],
[['text'=>'• الحقوق ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["eidtmidia"],'callback_data'=>"1¤eidtmidia"]],
[['text'=>'• التوجيه ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["forward"],'callback_data'=>"1¤forward"]],
[['text'=>'• الرسائل ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["text"],'callback_data'=>"1¤text"]],
[['text'=>'• المواقع ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["contact"],'callback_data'=>"1¤contact"]],
[['text'=>'• الملصقات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["sticker"],'callback_data'=>"1¤sticker"]],
[['text'=>'• الروابط ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["link"],'callback_data'=>"1¤link"]],
[['text'=>'• المعرفات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["username"],'callback_data'=>"1¤username"]],
[['text'=>'• حقوق الاغاني ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["voicasd"],'callback_data'=>"1¤voicasd"]],
[['text'=>'• تحكم المشرفين' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["administrator"],'callback_data'=>"myadmins"]],
[['text'=>'.🔜 الكل • ' ,'callback_data'=>"⚙"],['text'=>"⚙",'callback_data'=>"2¤"]],
[['text'=>'. استخدام الاوامر النصية • ' ,'callback_data'=>"sodoset"]],
[['text'=>'• استخدم البوت في قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]]])]);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الاوامر ليست لك @$userxxx 🧸", 
'show_alert'=>true 
 ]); 
}}
if($data == "sodoset"){
if($status == 'creator' or  $administrator == 'administrator'){
bot('EditMessageText',[
'chat_id'=>$chid,
'message_id'=>$update->callback_query->message->message_id,
'text'=>"*• هلا بك عزيزي انشر الامر في القناة لتنفيذة
                                 ————————
الرسائل: (قفل فتح الرسائل). 
الروابط: (قفل فتح الروابط). 
الصور: (قفل فتح الصور). 
الفيديو: (قفل فتح الفيديو). 
الاغاني: (قفل فتح الاغاني). 
الحقوق: (قفل فتح الحقوق). 
الملصقات: (قفل فتح الملصقات). 
التوجيه: (قفل فتح التوجيه). 
المواقع: (قفل فتح المواقع). 
المعرفات: (قفل فتح المعرفات). 
المتحركه والملفات: (قفل فتح الملفات). 
حقوق الصوت: (قفل فتح حقوق الصوت). 
تحكم المشرفين: (قفل فتح تحكم المشرفين). 
 الايدي لعرض الايدي
                                  ————————
*",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"• رجوع الى الاوامر الانلاين ✅",'callback_data'=>"1¤"]],
[['text'=>'• استخدم البوت في قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]]])
]);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الاوامر ليست لك @$userxxx 🧸", 
'show_alert'=>true 
 ]); 
}}

$max = explode("¤",$data);
if($max[0] == "2"){
if($status == 'creator' or  $administrator == 'administrator'){
if($setHemaia[$chid]["photo"]!=="✅"){
$iu = "✅";
}else{
$iu = "❎";
}
$setHemaia[$chid]["photo"] = $iu;
$setHemaia[$chid]["video"] = $iu;
$setHemaia[$chid]["text"] = $iu;
$setHemaia[$chid]["document"] = $iu;
$setHemaia[$chid]["sticker"] = $iu;
$setHemaia[$chid]["audio"] = $iu;
$setHemaia[$chid]["username"] = $iu;
$setHemaia[$chid]["link"] = $iu;
$setHemaia[$chid]["contact"] = $iu;
$setHemaia[$chid]["forward"] = $iu;
$setHemaia[$chid]["voicasd"] = $iu;
SavehemaiaCh($setHemaia);
bot('editMessageReplyMarkup',[
'chat_id'=>$chid,
'message_id'=>$update->callback_query->message->message_id,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• الصور ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["photo"],'callback_data'=>"1¤photo"]],
[['text'=>'• الفديو ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["video"],'callback_data'=>"1¤video"]],
[['text'=>'• الموسيقى ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["audio"],'callback_data'=>"1¤audio"]],
[['text'=>'• الملفات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["document"],'callback_data'=>"1¤document"]],
[['text'=>'• الحقوق ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["eidtmidia"],'callback_data'=>"1¤eidtmidia"]],
[['text'=>'• التوجيه ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["forward"],'callback_data'=>"1¤forward"]],
[['text'=>'• الرسائل ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["text"],'callback_data'=>"1¤text"]],
[['text'=>'• المواقع ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["contact"],'callback_data'=>"1¤contact"]],
[['text'=>'• الملصقات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["sticker"],'callback_data'=>"1¤sticker"]],
[['text'=>'• الروابط ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["link"],'callback_data'=>"1¤link"]],
[['text'=>'• المعرفات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["username"],'callback_data'=>"1¤username"]],
[['text'=>'• حقوق الاغاني ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["voicasd"],'callback_data'=>"1¤voicasd"]],
[['text'=>'• تحكم المشرفين' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["administrator"],'callback_data'=>"myadmins"]],
[['text'=>'.🔜 الكل • ' ,'callback_data'=>"⚙"],['text'=>"⚙",'callback_data'=>"2¤"]],
[['text'=>'. استخدام الاوامر النصية • ' ,'callback_data'=>"sodoset"]],
[['text'=>'• استخدم البوت في قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]]])]);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الاوامر ليست لك @$userxxx 🧸", 
'show_alert'=>true 
 ]); 
}}
if($data == "myadmins"){
if($status == 'creator'){
if($setHemaia[$chid]["administrator"]!=="✅"){
$iu = "✅";
}else{
$iu = "❎";
}
$setHemaia[$chid]["administrator"] = $iu;
SavehemaiaCh($setHemaia);
bot('editMessageReplyMarkup',[
'chat_id'=>$chid,
'message_id'=>$update->callback_query->message->message_id,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• الصور ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["photo"],'callback_data'=>"1¤photo"]],
[['text'=>'• الفديو ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["video"],'callback_data'=>"1¤video"]],
[['text'=>'• الموسيقى ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["audio"],'callback_data'=>"1¤audio"]],
[['text'=>'• الملفات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["document"],'callback_data'=>"1¤document"]],
[['text'=>'• الحقوق ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["eidtmidia"],'callback_data'=>"1¤eidtmidia"]],
[['text'=>'• التوجيه ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["forward"],'callback_data'=>"1¤forward"]],
[['text'=>'• الرسائل ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["text"],'callback_data'=>"1¤text"]],
[['text'=>'• المواقع ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["contact"],'callback_data'=>"1¤contact"]],
[['text'=>'• الملصقات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["sticker"],'callback_data'=>"1¤sticker"]],
[['text'=>'• الروابط ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["link"],'callback_data'=>"1¤link"]],
[['text'=>'• المعرفات ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["username"],'callback_data'=>"1¤username"]],
[['text'=>'• حقوق الاغاني ' ,'callback_data'=>"⚙"],['text'=>$setHemaia[$chid]["voicasd"],'callback_data'=>"1¤voicasd"]],
[['text'=>'• تحكم المشرفين' ,'callback_data'=>"💭"],['text'=>$setHemaia[$chid]["administrator"],'callback_data'=>"myadmins"]],
[['text'=>'.🔜 الكل • ' ,'callback_data'=>"⚙"],['text'=>"⚙",'callback_data'=>"2¤"]],
[['text'=>'. استخدام الاوامر النصية • ' ,'callback_data'=>"sodoset"]],
[['text'=>'• استخدم البوت في قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]]])]);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر للمالك فقط @$userxxx 🧸", 
'show_alert'=>true 
 ]); 
}}
if($setHemaia[$chid]["document"] == "❎"){
if(isset($document)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);return false;}}
if($setHemaia[$chid]["sticker"] == "❎"){
if(isset($sticker)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);return false;}}
if($setHemaia[$chid]["photo"] == "❎"){
if(isset($photo)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);return false;}}
if($setHemaia[$chid]["video"] == "❎"){
if(isset($video)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);return false;}}
if($setHemaia[$chid]["text"] == "❎"){
if(isset($chtext)){ 
if($chtext !== "فتح الرسائل"){ 
if($chtext !== "فتح الكل"){ 
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);return false;
}}}}
$forw = $update->channel_post->forward_from;
$forww = $update->channel_post->forward_from_chat;
if($setHemaia[$chid]["forward"] == "❎"){
if(isset($forw) or isset($forww)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);}}
if($setHemaia[$chid]["contact"] == "❎"){
if(isset($contact)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);}}
elseif($setHemaia[$chid]["audio"] == "❎"){
if(isset($audio)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);}}
if($setHemaia[$chid]["audio"] == "❎"){
if(isset($voice)){  
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);}}
if($setHemaia[$chid]["link"] == "❎"){
if (strstr($chtext ,"t.me") == true or strstr($text ,"telegram.me") == true or strstr($caption,"t.me") == true or strstr($caption,"telegram.me" ) == true or strstr($text ,"T.me") == true or strstr($text ,"T.Me") == true or strstr($caption,"T.ME") == true or strstr($caption,"Telegram.me" )== true or strstr($text ,"://") == true or strstr($text ,".com") == true or strstr($caption,"www.") == true or strstr($caption,".org" ) == true or strstr($text ,".online") == true or strstr($text ,".net") == true or strstr($caption,".ml") == true or strstr($caption,".cf" )) {   
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);}}
elseif($setHemaia[$chid]["username"] == "❎"){
if(strstr($chtext ,"@") == true or strstr($caption,"@") == true) {
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid
]);}}if(isset($audio)){
if($setHemaia[$chid]["voicasd"]=="❎"){
$channel = $update->channel_post;
$channel_user = $channel->chat->username;
$chname = $channel->chat->first_name;
$texxx = $channel->caption;
$a = explode('@',$texxx);
$f = str_replace($a[1],'',$texxx);
$d = str_replace('@','',$f);
$x = $channel_mid+1;
$file = "https://api.telegram.org/file/bot".API_KEY."/".bot('getfile',['file_id'=>$update->channel_post->audio->file_id])->result->file_path;
file_put_contents("$chid.mp3",file_get_contents($file));
$filee = "https://t.me/$channel_user";
$a = file_get_contents("$filee");
$b = explode('<meta property="og:image" content="',$a);
$d = explode('">',$b[1]);
$c = strip_tags($d[0]);
file_put_contents("$chid.jpg",file_get_contents($c));
bot('deletemessage',[
'chat_id'=>$chid,
'message_id'=>$messageid,
]);
bot('sendaudio',[
'chat_id'=>$chid,
'audio'=>new CURLFile("$chid.mp3"),
'performer'=>"@$channel_user",
'title'=>$update->channel_post->audio->title,
'thumb'=>new CURLFile("$chid.jpg"),
'caption'=>"
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : @$channel_user",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$x"]],
]])
]);
unlink("$chid.mp3");
unlink("$chid.jpg");}}
$ch = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$text")->result);
if($setHemaia[$chid]["eidtmidia"]  == "❎" and $chanel_video){
$export = bot('exportChatInviteLink',[
'chat_id'=>$channel_id,
]);
$a = $export->result;
bot('editMessageCaption',[
'chat_id'=>$channel_id,
'caption'=>"
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : @$channel_user
",
'message_id'=>$channel_mid,
'parse_mode'=> 'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
 [['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$channel_mid"]], 
]])
]);}
if($setHemaia[$chid]["eidtmidia"]  == "❎" and $channel_text){
$export = bot('exportChatInviteLink',[
'chat_id'=>$channel_id,
]);
$a = $export->result;
bot('editMessageCaption',[
'chat_id'=>$channel_id,
'caption'=>"
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : @$channel_user
",
'message_id'=>$channel_mid,
'parse_mode'=> 'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
 [['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$channel_mid"]], 
]])
]);}
if($setHemaia[$chid]["eidtmidia"]  == "❎" and $channel_audio){
$export = bot('exportChatInviteLink',[
'chat_id'=>$channel_id,
]);
$a = $export->result;
bot('editMessageCaption',[
'chat_id'=>$channel_id,
'caption'=>"
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : @$channel_user
",
'message_id'=>$channel_mid,
'parse_mode'=> 'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
 [['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$channel_mid"]], 
]])
]);}
if($setHemaia[$chid]["eidtmidia"]  == "❎" and $channel_poto){
$export = bot('exportChatInviteLink',[
'chat_id'=>$channel_id,
]);
$a = $export->result;
bot('editMessageCaption',[
'chat_id'=>$channel_id,
'caption'=>"
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : @$channel_user
",
'message_id'=>$channel_mid,
'parse_mode'=> 'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
 [['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$channel_mid"]], 
]])
]);}
if($setHemaia[$chid]["eidtmidia"]  == "❎" and $chanel_doc){
$export = bot('exportChatInviteLink',[
'chat_id'=>$channel_id,
]);
$a = $export->result;
bot('editMessageCaption',[
'chat_id'=>$channel_id,
'caption'=>"
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : @$channel_user
",
'message_id'=>$channel_mid,
'parse_mode'=> 'html',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
 [['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$channel_mid"]], 
]])
]);
}

if($chtext == "تفعيل"){
if($setHemaia[$chid]['text']==null){
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"*
❎ : DONE BOT ACTIVISION 
⚙ : CHANNEL ID .
• تم تفعيل البوت في القناة
~ استخدم الازرار في الاسفل
---------------------*
",'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• 𝗦𝗘𝗧𝗧𝗜𝗡𝗚𝗦 ⚙",'callback_data'=>"1¤"]],
[['text'=>'• احمي قناتك  ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]]
])
]);
$setHemaia[$chid]["text"]="✅";
$setHemaia[$chid]["photo"]="✅";
$setHemaia[$chid]["video"]="✅";
$setHemaia[$chid]["sticker"]="✅";
$setHemaia[$chid]["document"]="✅";
$setHemaia[$chid]["forward"]="✅";
$setHemaia[$chid]["audio"]="✅";
$setHemaia[$chid]["contact"]="✅";
$setHemaia[$chid]["link"]="✅";
$setHemaia[$chid]["username"]="✅";
$setHemaia[$chid]["voicasd"]="✅";
$setHemaia[$chid]["forward"]="✅";
$setHemaia[$chid]["eidtmidia"]="✅";
SavehemaiaCh($setHemaia);
$myadmin = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=$chid"))->result;
$lnbg = json_decode(file_get_contents("http://api.telegram.org/bot".API_KEY."/exportChatInviteLink?chat_id=$chid"))->result;
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"
تمت اضافة  البوت في القناة التاليه : 
Name : $myadmin->title
ID : $myadmin->id
User : @$myadmin->username
Bio : $myadmin->description
link : $lnbg->invite_link",
]);
}
else
{
bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"*
📊 : DONE BOT ACTIVISION .
⚙ : IN THIS CHANNEL ❎ .
---------------------*
",'parse_mode'=>"markdown",
  'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"• 𝗦𝗘𝗧𝗧𝗜𝗡𝗚𝗦 ⚙",'callback_data'=>"1¤"]],[['text'=>'• احمي قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]]
])
]);
}}
if( $chtext == "الايدي" ){  
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"*
🕷: ايدي القناة* `$chid`
",'parse_mode'=>"markdown",
]);
}


if($chtext =="قفل الصور" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["photo"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $photos بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="فتح الصور" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["photo"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $photos بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="قفل الفيديو" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["video"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $videos بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="فتح الفيديو" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["video"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $videos بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

if($chtext =="قفل الملصقات" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["sticker"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $stickers بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
 }
}

elseif($chtext =="فتح الملصقات" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["sticker"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $stickers بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="قفل المتحركة" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["document"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $documents بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح المتحركة" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["document"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $documents بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
 }
}

elseif($chtext =="قفل التوجيه" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["forward"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $forwards بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح التوجيه" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["forward"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $forwards بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="قفل الصوت" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["audio"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $audios بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح الصوت" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["audio"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $audios بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext == "قفل المواقع" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["contact"]="❎";
SavehemaiaCh($setHemaia);
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"🕷: تم قفل $contacts بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext == "فتح المواقع" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["contact"]="✅";
SavehemaiaCh($setHemaia);
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"🕷: تم فتح $contacts بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="قفل الرسائل" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["text"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل الرسائل بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح الرسائل" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["text"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح الرسائل بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="قفل الروابط" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["link"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل الروابط بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح الروابط" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["link"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح الروابط بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="قفل المعرفات" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["username"] = "❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $usernames بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح المعرفات" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["username"] = "✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $usernames بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="فتح الكل"){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["text"]="✅";
$setHemaia[$chid]["photo"]="✅";
$setHemaia[$chid]["video"]="✅";
$setHemaia[$chid]["sticker"]="✅";
$setHemaia[$chid]["document"]="✅";
$setHemaia[$chid]["forward"]="✅";
$setHemaia[$chid]["audio"]="✅";
$setHemaia[$chid]["contact"]="✅";
$setHemaia[$chid]["link"]="✅";
$setHemaia[$chid]["username"]="✅";
SavehemaiaCh($setHemaia);
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"🕷: تم فتح الكل بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext == "قفل الكل" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["text"]="❎";
$setHemaia[$chid]["photo"]="❎";
$setHemaia[$chid]["video"]="❎";
$setHemaia[$chid]["sticker"]="❎";
$setHemaia[$chid]["document"]="❎";
$setHemaia[$chid]["forward"]="❎";
$setHemaia[$chid]["audio"]="❎";
$setHemaia[$chid]["contact"]="❎";
$setHemaia[$chid]["link"]="❎";
$setHemaia[$chid]["username"]="❎";
SavehemaiaCh($setHemaia);
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"🕷: تم قفل الكل بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
'reply_to_message_id'=>$messageid,
 ]);
}
}


$text = $update->message->text;
$chat_id = $message->chat->id;
if($text == "/hellp" ){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
📊 طريقة تفعيل البوت ومعرفة الاوامر والمميزات:
-----------------------
1- انسخ معرف البوت
2- ارفع البوت مشرف
3- ارسل كملة تفعيل في قناتك 
4- ارسل كلمة الاوامر في قناتك 
5- تابع الشرح في الفديو 
-----------------------
BOT-USERNAME (@$userxxx)
-----------------------",
]);
}
$linkex = json_decode(file_get_contents("https://api.telegram.org/bot".security."/exportChatInviteLink?chat_id=$chid"));
$linkchannel = $linkex->result;
elseif($chtext == "قفل الحقوق"){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["eidtmidia"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل اضافة الحقوق بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext == "فتح الحقوق"){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["eidtmidia"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح اضافة الحقوق بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="قفل حقوق الصوت" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["voicasd"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل $voicasds بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}

elseif($chtext =="فتح حقوق الصوت" ){
if($status = 'creator' or $administrato == 'administrator'){
$setHemaia[$chid]["voicasd"]="✅";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح $voicasds بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext == "فتح تحكم المشرفين"){
if($status = 'creator' ){
$setHemaia[$chid]["administrator"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم فتح تحكم المشرفين بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="قفل تحكم المشرفين" ){
if($status = 'creator' ){
$setHemaia[$chid]["administrator"]="❎";
SavehemaiaCh($setHemaia);
 bot('sendmessage',[
 'chat_id'=>$chid,
 'text'=>"🕷: تم قفل تحكم المشرفين بنجاح 🕷🕸
🕷: معرف البوت 𖤍༿ $channel 𖤍༿
",
  'reply_to_message_id'=>$messageid,
 ]);
}
}
elseif($chtext =="غادر" ){
 bot('LeaveChat',[
 'chat_id'=>$chid,
 ]);
}
$message_ch = $update->channel_post;
$message_ch_text = $message_ch->text;
$message_ch_photo = $message_ch->photo;
$message_ch = $update->channel_post;
$message_ch_text = $message_ch->text;
$message_ch_photo = $message_ch->photo;
$message_ch_author = $message_ch->author_signature;
$message_ch_mid = $message_ch->message_id;
$message_ch_chid = $message_ch->chat->id;
$message_ch_user = $message_ch->chat->username;
$audio_ch = $message_ch->audio;
$texxx = $message_ch->caption;
$message_ch_voice = $message_ch->voice;
if($setHemaia[$chid]["eidtmidia"] == "❎"){
if(isset($message_ch_voice)){
$export = bot('exportChatInviteLink',[
'chat_id'=>$message_ch_chid,]);
$a = $export->result; bot('editMessageCaption',[
'chat_id'=>$message_ch_chid,
'caption'=>"[$texxx] 
• 𝒕𝒆𝒍𝒆𝒈𝒓𝒂𝒎 : [@$channel_user] ",
'message_id'=>$message_ch_mid,
'parse_mode'=> 'Markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"⇱ 𝑺𝒉𝒂𝒓𝒆", "url"=>"https://t.me/share/url?url=https://t.me/$channel_user/$channel_mid"]],
]])
]);
}}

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

if($chtext == "الوضع" ){
if($status = 'creator' or $administrato == 'administrator'){
bot('sendmessage',[
'chat_id'=>$chid,
'text'=>"*
📮: هلا بك عزيزي الوضع الان في القناة 
————————
TEXTS: ".$setHemaia[$chid]["text"]." 
❗(قفل فتح الرسائل). 
LINKS: ".$setHemaia[$chid]["link"]." 
❗(قفل فتح الروابط). 
PHOTOS: ".$setHemaia[$chid]["photo"]." 
❗(قفل فتح الصور). 
VIDEOS: ".$setHemaia[$chid]["video"]." 
❗(قفل فتح الفيديو). 
AUDIOS: ".$setHemaia[$chid]["audio"]." 
❗(قفل فتح الاغاني). 
RIGHT: ".$setHemaia[$chid]["eidtmidia"]." 
❗(قفل فتح الحقوق). 
STICKERS: ".$setHemaia[$chid]["sticker"]." 
❗(قفل فتح الملصقات). 
FORWARDS: ".$setHemaia[$chid]["forward"]." 
❗(قفل فتح التوجيه). 
LOCATIONS: ".$setHemaia[$chid]["contact"]." 
❗(قفل فتح المواقع). 
USERNAME: ".$setHemaia[$chid]["username"]." 
❗(قفل فتح المعرفات). 
ANIMATION: ".$setHemaia[$chid]["document"]." 
❗(قفل فتح الملفات). 
RIGHT OF SOUND: ".$setHemaia[$chid]["voicasd"]."
❗(قفل فتح حقوق الصوت). 
ADMINISTRATOR: ".$setHemaia[$chid]["administrator"]."
❗(قفل فتح تحكم المشرفين). 
————————*",'parse_mode'=>'markdown','message_id'=>$message_ch_mid,'reply_markup'=>json_encode([
'inline_keyboard'=>[
 [["text"=>"• اضفني الى قناتك •","url"=>"http://t.me/$userxxx?startchannel=new"]]
[['text'=>'• احمي قناتك ⚙' ,'url'=>"t.me/$userxxx"]],
]
])
]);
}}


