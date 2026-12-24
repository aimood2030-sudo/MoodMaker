<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


require("admin.php");
@$update = json_decode(file_get_contents('php://input'));
@$message = $update->message;
@$text = $message->text;
@$chat_id = $message->chat->id;
@$username = $message->from->username;
@$from_id = $message->from->id;
@$message_id = $message->message_id;
@$tc = $update->message->chat->type;
$love = array("0%","1%","3,7%","10%","16%","20%","21%","28%","31%","36%","39%","42%","46%","50%","55%","56%","62%","66%","69,9%","70%","73%","77%","79%","82%","88%","90%","92%","95%","99%","99,99%","100%","10000000%");
$love1 = array_rand($love, 1);
$lov = $love[$love1];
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
❤️| اهلا عزيزي (# $name )
💗| مرحبا بك في بوت نسبة الحب
📥| ارسل اسمك واسم حبيبك مثال :
✉| محمد و سارة وسارسلك لك نسبه الحب بينكما 😍
*——————";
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

في لوحه الاوامر ألخاصة لبوت نسبة الحب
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
if($text == "/start" and $tc == 'private'){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>"MarkDown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
if($text !="/start" and $tc == "private"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
* 🌻💗 نسبة الحب بينكم ↫ $lov *
",'parse_mode'=>'Markdown','reply_to_message_id'=>$message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text' => "مشاركة النتيجه ✉", 'switch_inline_query' => "$text"]]
]
])
]);
}
$inline   = $update->inline_query->query;
$id       = $update->inline_query->from->id;
$msg_id   = $update->inline_query->inline_message_id;
$username = $update->inline_query->from->username;
$cuser    = $update->callback_query->from->username;
$cid      = $update->callback_query->from->id;
if ($inline) {
$love = array("0%","1%","3,7%","10%","16%","20%","21%","28%","31%","36%","39%","42%","46%","50%","55%","56%","62%","66%","69,9%","70%","73%","77%","79%","82%","88%","90%","92%","95%","99%","99,99%","100%","10000000%");
$love1 = array_rand($love, 1);
$user = (bot('getme',[])->result->username);
$ex = explode("و", $inline);
bot('answerInlineQuery',[
'inline_query_id'=>$update->inline_query->id,    
'results' => json_encode([[
'type'=>'article',
'id'=>base64_encode(rand(5,555)),
'title'=>"مشاركة النتيجه 💗",
'input_message_content'=>['parse_mode'=>'markdown','message_text'=>"*نسبة الحب بين $ex[0] و $ex[1]  هيه $love[$love1] ❤*"],
'reply_markup'=>['inline_keyboard'=>[
[['text'=>' معرفة نسبة الحب ','url'=>"t.me/$user"]],
]
]
]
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
 