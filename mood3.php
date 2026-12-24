<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");
require("admin.php");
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

في لوحه الاوامر ألخاصة لبوت الالعاب
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$update  = json_decode(file_get_contents('php://input'));
if (isset($update)) {
 $bot = bot('GetMe')->result;
 $botid = $bot->id;
 $botname = $bot->first_name;
 $botusername = $bot->username;
 $message      = $update->message;
 $data         = $update->callback_query->data;
 $edit         = $update->edited_message;
 $inline_query = $update->inline_query->query;
 if ($message) {
  $date                  = $message->date;
  $message_id            = $message->message_id;
  $text                  = $message->text;
  $chat_id               = $message->chat->id;
  $from_id               = $message->from->id;
  $language_code               = $message->from->language_code;
  $reply                 = $message->reply_to_message;
  $reply_id              = $message->reply_to_message->from->id;
  $reply_user            = $message->reply_to_message->from->username;
  $reply_message_id      = $message->reply_to_message->message_id;
  $reply_caption         = $message->reply_to_message->caption;
  $reply_audio           = $message->reply_to_message->audio;
  $reply_audio_file_id   = $message->reply_to_message->audio->file_id;
  $reply_audio_size      = $message->reply_to_message->audio->file_size;
  $forward               = $message->forward_from;
  $forward_id            = $forward->id;
  $forward_username      = $forward->username;
  $chat_forward          = $message->forward_from_chat;
  $chat_forward_id       = $chat_forward->id;
  $chat_forward_username = $chat_forward->username;
  $chat_forward_title    = $chat_forward->title;
  $chat_forward_type     = $chat_forward->type;
  $username              = $message->from->username;
  $type                  = $message->chat->type;
  $itprivate             = $type == "private";
  $itsupergroup          = $type == "supergroup";
  $itgroup               = $type == "group";
  $group_title           = $message->chat->title;
  $name                  = $message->from->first_name;
  $name_tag              = "[$name](tg://user?id=$from_id)";
  $name_reply            = $message->reply_to_message->from->first_name;
  $name_tag_reply        =  "[$name_reply](tg://user?id=$reply_id)";
  $audio                 = $message->audio;
  $audio_file_id         = $message->audio->file_id;
  $video                 = $message->video;
  $video_file_id         = $message->video->file_id;
  $voice                 = $message->voice;
  $voice_file_id         = $message->voice->file_id;
  $photo                 = $message->photo;
  $photo_file_id         = $message->photo[0]->file_id;
  $sticker               = $message->sticker;
  $sticker_file_id       = $message->sticker->file_id;
  $contact               = $message->contact;
  $contact_number        = $message->contact->phone_number;
  $contact_name          = $message->contact->first_name;
  $video_note            = $message->video_note;
  $video_note_file_id    = $message->video_note->file_id;
  $document              = $message->document;
  $document_name         = $document->file_name;
  $document_file_id      = $document->file_id;
  $gif                   = $message->animation;
  $gif_file_id           = $message->animation->file_id;
  $pin                   = $message->pinned_message;
  $pin_id                = $message->pinned_message->from->id;
  $pin_first_name        = $message->pinned_message->from->first_name;
  $pin_tag               = "[$pin_first_name](tg://user?id=$pin_id)";
  $inline                = $message->reply_markup->inline_keyboard;
  $entities              = $message->entities;
  $location              = $message->location;
  $location_file_id      = $message->location->file_id;
  $new_chat              = $message->new_chat_member;
  $left_chat             = $message->left_chat_member;
  $new_id                = $new_chat->id;
  $left_id               = $left_chat->id;
  $left_name             = $left_chat->first_name;
  } elseif ($data) {
  $date                  = $update->callback_query->date;
  $chat_id               = $update->callback_query->message->chat->id;
  $from_id               = $update->callback_query->message->reply_to_message->from->id;
  $message_id            = $update->callback_query->message->message_id;
  $from_id               = $update->callback_query->from->id;
  $name                  = $update->callback_query->from->first_name;
  $name_tag              = "[$name](tg://user?id=$from_id)";
 } elseif ($edit) {
  $from_id               = $update->edited_message->from->id;
  $chat_id               = $update->edited_message->chat->id;
  $message_id            = $update->edited_message->message_id;
  $name                  = $update->edited_message->from->first_name;
  $name_tag              = "[$name](tg://user?id=$from_id)";
 } elseif ($inline_query) {
  $inline_query_id = $update->inline_query->id;
  $from_id= $update->inline_query->from->id;
 $name= $update->inline_query->from->first_name;
}
} 
$startt="✂️꒐ حجره ورقه مقص
👤꒐ اضغط للعب مع ($name)";

if($inline_query){
bot('answerInlineQuery', [
'switch_pm_text' => "اختر",
'switch_pm_parameter' => 'start',
'inline_query_id' => $update->inline_query->id,
'results'=>json_encode([[
'type' =>'article',
'id'=>base64_encode(rand(5, 555)),
'title'=>"حجره",
'input_message_content'=>['message_text' =>$startt],
'reply_markup' =>['inline_keyboard' => [[['text'=>"- مقص ",'callback_data'=>"lose:$from_id"],['text'=>"- ورقه ",'callback_data'=>"faz:$from_id"],['text'=>"- حجره",'callback_data'=>"tadl:$from_id"]],
]]],[
'type' =>'article',
'id'=>base64_encode(rand(5, 555)),
'title'=>"ورقه",
'input_message_content'=>['message_text' =>$startt],
'reply_markup' => ['inline_keyboard' => [[['text'=>"- مقص ",'callback_data'=>"faz:$from_id"],['text'=>"- ورقه ",'callback_data'=>"tadl:$from_id"],['text'=>"- حجره",'callback_data'=>"lose:$from_id"]],
]]],[
'type' =>'article',
'id'=>base64_encode(rand(5, 555)),
'title'=>"مقص",
'input_message_content'=>['message_text' =>$startt],
'reply_markup' => ['inline_keyboard' => [[['text'=>"- مقص ",'callback_data'=>"tadl:$from_id"],['text'=>"- ورقه ",'callback_data'=>"lose:$from_id"],['text'=>"- حجره",'callback_data'=>"faz:$from_id"]],
]]]])
]);
}
$ex=explode(":",$data);
if($from_id!=$ex[1]){
$ss=bot('getchat',['chat_id'=>$ex[1]])->result->first_name;
if($ex[0]=="faz"){
bot('editmessagetext',[
'chat_id'=>$chat_id,
'inline_message_id'=>$update->callback_query->inline_message_id,
'text'=>"👤꒐الفائز : ($name)
🧟‍♀️꒐حظ اوفر ($ss)

.",
'reply_markup'=>json_encode(['inline_keyboard'=>[
[['text'=>"اللعب مجددا",'switch_inline_query'=>rand(8282828283,28383883833)]]
]])
]);
}
if($ex[0]=="lose"){
bot('editmessagetext',[
'chat_id'=>$chat_id,
'inline_message_id'=>$update->callback_query->inline_message_id,
'text'=>"👤꒐الفائز : ($ss)
🧟‍♀️꒐حظ اوفر ($name)

.",
'reply_markup'=>json_encode(['inline_keyboard'=>[
[['text'=>"اللعب مجددا",'switch_inline_query'=>rand(8282828283,28383883833)]]
]])
]);
}
if($ex[0]=="tadl"){
bot('editmessagetext',[
'chat_id'=>$chat_id,
'inline_message_id'=>$update->callback_query->inline_message_id,
'text'=>"👤꒐النتيجه تعادل : ($ss)|($name) 

.",
'reply_markup'=>json_encode(['inline_keyboard'=>[
[['text'=>"اللعب مجددا",'switch_inline_query'=>rand(8282828283,28383883833)]]
]])
]);
}
}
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
$start = "• 👋🏻 اهلا بك (".$name.") في لعبه حجر ورق مقص يمكنك العب معي او مع اصدقائك .
—————";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}

$array = [
[['text'=>"العب مع البوت",'callback_data'=>"playwbot"]],
[['text'=>"اللعب مع اصدقاءك",'switch_inline_query'=>"$from_id"]]];
foreach($sttings["azrari"] as $key => $value){
$a = $sttings["type"][$key];
if($a == "callback_data"){
$ar = $value;
}else{
$ar = $sttings["azrar"][$value]["text"];
}
$array[] = [['text'=>$value,$a=>$ar]];
}
if(preg_match("/(start)(.*?)/",$text)){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
$start
$makertext",'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>json_encode(['inline_keyboard'=>$array
])
]);
} 
if($data=="playwbot"){
bot('editmessagetext',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>"✂️꒐ حجره ورقه مقص
👤꒐ اضغط للعب معي",
'reply_markup'=>json_encode(['inline_keyboard'=>[
[['text'=>"- مقص ",'callback_data'=>"mqs"],['text'=>"- ورقه ",'callback_data'=>"wra"],['text'=>"- حجره",'callback_data'=>"hjra"]],
]])
]);
} 
if(in_array($data,["hjra","wra","mqs"])){
$r=["hjra","wra","mqs"];
$a=array_rand($r,1);
if($data==$r[$a]){
$rr="🧟‍♀️꒐النتيجه تعادل";
}elseif($data=="hjra" and $r[$a]=="mqs" or $data=="mqs" and $r[$a]=="wra" or $data=="wra" and $r[$a]=="hjra" ){
$rr="🤴꒐انت الفائز";
}elseif($data=="mqs" and $r[$a]=="hjra" or $data=="hjra" and $r[$a]=="wra"  or $data=="wra" and $r[$a]=="mqs"){
$rr="🧙🏻‍♂️꒐انا فزت حظ اوفر لك";
}
bot('editmessagetext',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
'text'=>$rr,
'reply_markup'=>json_encode(['inline_keyboard'=>[
[['text'=>"- العب مجددا",'callback_data'=>"playwbot"]],
]])
]);
} 
if($data =="homeerxd"){
bot('editMessageText',[
'chat_id'=>$chat_id,
'message_id'=>$message_id,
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
