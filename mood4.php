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
$start = "
*اهلا بك في بوت مود 
                                     ————
- انا بوت  تفاعل مجموعات .
• يمككني اضافة القاب للاعضاء 
- قم باضافتي الى المجموعة ثم ارفعني مشرف .
                                     ————*
 هناك اكثر من 25 الف رد
";
}else{
$start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}
$botname = bot('getme')->result->username;
$array[] = [['text'=>"ضيفني ❤️‍🔥🥺", 'url'=>"http://t.me/$botname?startgroup=new"]];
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
bot('sendMessage',[
'chat_id'=>$chat_id, 
'text'=>"$start
$makertext ",'parse_mode'=>'markdown','disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
$token = $API_KEY;
$update = json_decode(file_get_contents('php://input'));
@$message = $update->message;
@$from_id = $message->from->id;
@$chat_id = $message->chat->id;
@$chat_id2 = $update->callback_query->message->chat->id;
@$message_id = $message->message_id;
@$first_name = $message->from->first_name;
@$last_name = $message->from->last_name;
@$username = $message->from->username;
@$text= $message->text;
@$firstname = $update->callback_query->from->first_name;
@$usernames = $update->callback_query->from->username;
@$chatid = $update->callback_query->message->chat->id;
@$fromid = $update->callback_query->from->id;
@$membercall = $update->callback_query->id;
@$reply = $update->message->reply_to_message->forward_from->id;
@$data = $update->callback_query->data;
@$messageid = $update->callback_query->message->message_id;
@$tc = $update->message->chat->type;
@$gpname = $update->callback_query->message->chat->title;
@$namegroup = $update->message->chat->title;
@$newchatmemberid = $update->message->new_chat_member->id;
@$newchatmemberu = $update->message->new_chat_member->username;
@$rt = $update->message->reply_to_message;
@$replyid = $update->message->reply_to_message->message_id;
@$tedadmsg = $update->message->message_id;
@$edit = $update->edited_message->text;
@$re_id = $update->message->reply_to_message->from->id;
@$re_user = $update->message->reply_to_message->from->username;
@$re_name = $update->message->reply_to_message->from->first_name;
@$re_msgid = $update->message->reply_to_message->message_id;
@$re_chatid = $update->message->reply_to_message->chat->id;
@$message_edit_id = $update->edited_message->message_id;
@$chat_edit_id = $update->edited_message->chat->id;
@$edit_for_id = $update->edited_message->from->id;
@$edit_chatid = $update->callback_query->edited_message->chat->id;
@$caption = $update->message->caption;
@$statjson = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$from_id),true);
@$status = $statjson['result']['status'];
@$statjsonrt = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=".$re_id),true);
@$statusrt = $statjsonrt['result']['status'];
@$statjsonq = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chatid&user_id=".$fromid),true);
@$statusq = $statjsonq['result']['status'];
@$info = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_edit_id&user_id=".$edit_for_id),true);
@$you = $info['result']['status'];
@$forchannel = json_decode(file_get_contents("https://api.telegram.org/bot".$token."/getChatMember?chat_id=@".$channel."&user_id=".$from_id));
@$tch = $forchannel->result->status;
$re = $update->message->reply_to_message;
$re_id = $update->message->reply_to_message->from->id;
$settingdev = json_decode(file_get_contents("DEVER.json"),true);
@$editgetsettings = json_decode(file_get_contents("data/$chat_edit_id.json"),true);
@$user = json_decode(file_get_contents("data/user.json"),true);
$settings = json_decode(file_get_contents("data/group.json"),1);
$sttings = json_decode(file_get_contents("text.json"),1);
$rt = $message->reply_to_message;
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
$tc = $update->message->chat->type;
if(!$settings["$chat_id"]["text"]){
$settings["$chat_id"]["text"] = "❌";
file_put_contents("data/group.json",json_encode($settings,128|34|265));
}
if(!$settings["$chat_id"]["helo"]){
$settings["$chat_id"]["helo"] = "✅";
file_put_contents("data/group.json",json_encode($settings,128|34|265));
}

if($update->message){
$mark = json_encode([
"inline_keyboard"=>[
[['text'=>' الرد : '.$settings[$chat_id]["text"],'callback_data'=>'1🥡text'],['text'=>' الترحيب : '.$settings[$chat_id]["helo"],'callback_data'=>'1🥡helo']],
[['text'=>' اضافة ترحيب .','callback_data'=>'5'],['text'=>' حذف ترحيب .' ,'callback_data'=>"6"]],
[['text'=>' عرض التراحيب .','callback_data'=>'7'],['text'=>' حذف التراحيب .' ,'callback_data'=>"8"]],
[['text'=>' الاوامر ','callback_data'=>'he']]
]
]);
}
if($update->callback_query){
$mark = json_encode([
"inline_keyboard"=>[
[['text'=>' الترحيب : '.$settings[$chat_id2]["helo"],'callback_data'=>'1🥡helo']],
[['text'=>' اضافة ترحيب .','callback_data'=>'5'],['text'=>' حذف ترحيب .' ,'callback_data'=>"6"]],
[['text'=>' عرض التراحيب .','callback_data'=>'7'],['text'=>' حذف التراحيب .' ,'callback_data'=>"8"]],
[['text'=>' الاوامر ','callback_data'=>'he']]
]
]);
}
$ex = explode("🥡",$data);
$chid = $update->callback_query->message->chat->id;
if($ex[0] == "1" ){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($fromid,$Dev) or $fromid == $admin) {
if($settings[$chat_id2][$ex[1]]!="✅"){
$iu = "✅";
}else{
$iu ="❌";
}
$settings[$chid][$ex[1]]=$iu;
file_put_contents("data/group.json",json_encode($settings,128|34|265));
$mark = json_encode([
"inline_keyboard"=>[
[['text'=>' الترحيب : '.$settings[$chat_id2]["helo"],'callback_data'=>'1🥡helo']],
[['text'=>' اضافة ترحيب .','callback_data'=>'5'],['text'=>' حذف ترحيب .' ,'callback_data'=>"6"]],
[['text'=>' عرض التراحيب .','callback_data'=>'7'],['text'=>' حذف التراحيب .' ,'callback_data'=>"8"]],
[['text'=>' الاوامر ','callback_data'=>'he']]
]
]);
bot('editMessageReplyMarkup',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'reply_markup'=>$mark
]);
}
}
if($data == "on"){
	if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'،تم فتح الحفظ ✅ ',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'رجوع 🔚', 'callback_data'=>'ArMoFF']],
]])
]);
$settings["rd"]="✅";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}}
if($data == "of"){
	if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'،تم قفل حفظ الرد ❎ ',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'رجوع 🔚', 'callback_data'=>'ArMoFF']],
]])
]);
$settings["rd"]="❌";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}}
$TestI = json_decode(file_get_contents("data/group.json"), true);
if(!$TestI[$chat_id]){
if($tc == 'supergroup' or $tc == 'group' ){
mkdir ("data");
$TestI = json_decode(file_get_contents("data/group.json"), true);
$TestI[$chat_id] = array('text'=>"❌",'helo'=>"✅");
file_put_contents("data/group.json", json_encode($TestI,128|34|265));
}
}

if($update){
if($tc == 'supergroup' or $tc == 'group'){
if(!$settings["$chat_id"]["trahip"]){
$x = ["مـۅبشړ حڷغـۅ۾ 😭💗😹،"
,"شهلكمر طب علينه 🥺💕😹"
,"اككلوول امك مكابله النحل 24 ساعه وجابت عسل 😹🥺💕"];
$settings["$chat_id"]["trahip"]= $x;
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}}}

if($text == "تفعيل"){
if($tc == 'supergroup' or $tc == 'group' ){
mkdir ("data");
$TestI = json_decode(file_get_contents("data/group.json"), true);
$TestI[$chat_id] = array('text'=>"❌",'helo'=>"✅");
file_put_contents("data/group.json", json_encode($TestI,128|34|265));
 bot('sendmessage',[
 'chat_id'=>$chat_id,
 'text'=>"
• تم تفعيل المجموعةة ~  [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id,'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- الاوامر . ",'callback_data'=>"🔙"]]
]])
]);
}
}

//rd
if($text == "فتح الرد"){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم فتح الرد ~  [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings[$chat_id]["text"]="✅";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}}
if($text == "قفل الرد"){
if($status == 'creator' or $status == 'administrator' ) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم قفل الرد ~  [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings["$chat_id"]["text"]="❌";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
//hello 
if($text == "فتح الترحيب"){
if($status == 'creator' or $status == 'administrator' ) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم فتح الترحيب ~  [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings["$chat_id"]["helo"]="✅";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
if($text == "قفل الترحيب"){
if($status == 'creator' or $status == 'administrator' ) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"
• تم قفل الترحيب ~  [$first_name](tg://user?id=$from_id) 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
$settings["$chat_id"]["helo"]="❌";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}

if($text and $settings[$chat_id]["text"] == "✅"){
$y = file_get_contents("https://x.online/maker/simsim.php?text=".urlencode($text));
$y2 = file_get_contents("https://x.online/maker/simsim.php?T=".urlencode($text));
bot('sendChatAction', [
        'chat_id' => $chat_id,
        'action' => 'typing', 
]);
if($y2 != NULL and $y2 != "Required parameter is not present"){
$A = $y2;
}else{$A = $y;}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$A,'reply_to_message_id'=>$update->message->message_id,
]);return false;
}elseif($text !="/start" and $tc == 'private'){
$y = file_get_contents("https://x.online/maker/simsim.php?text=".urlencode($text));
$y2 = file_get_contents("https://x.online/maker/simsim.php?T=".urlencode($text));
bot('sendChatAction', [
        'chat_id' => $chat_id,
        'action' => 'typing', 
]);
if($y2 != NULL and $y2 != "Required parameter is not present"){
$A = $y2;
}else{$A = $y;}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$A,'reply_to_message_id'=>$update->message->message_id,
]);return false;
}
if($text =="الردود" and in_array($from_id,$Dev)){
$x = count($sttings["rdod"]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"الردود التي حفظها البوت $x",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
}
if($text == "get" and $from_id == $admin){
bot('senddocument',[
'chat_id'=>$chat_id,
'document'=>new CURLFile("text.json"),
]);
}
if($text == "الاوامر"){
if($status == 'creator' or $status == 'administrator' ) {
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"*• اهلا بك في لوحة الاوامر ،
                                ————
• وضع لقب لقبي لقبه
• قفل ~  فتح الترحيب  
                                ————*",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,
"reply_markup"=>$mark
]);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر ليس لك", 
'show_alert'=>true 
]);
}}
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;
$from_id2 = $update->callback_query->from->id;
$statjsond = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id2&user_id=$from_id2"),true);
$statusd = $statjsond['result']['status'];
if($data == "🔙"){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev)) {
bot('editmessagetext',[
 'chat_id'=>$chat_id2,
'message_id'=>$update->callback_query->message->message_id,
 'text'=>"*- اهݪا بـڪ اخــ۫ـتࢪ مـٰن اݪاســفل ،*", 'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
"reply_markup"=>$mark
]);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر ليس لك", 
'show_alert'=>true 
 ]);
}
}

if($data =="1"){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev)) {
bot('editmessagetext',[
'chat_id'=>$chat_id2, 
'message_id'=>$update->callback_query->message->message_id,
'text'=>'*• تم قفل الرد *','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- 🔙 . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id2"]["text"]="❌";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}else{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر ليس لك", 
'show_alert'=>true 
 ]);
}
}
if($data =="2"){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev)) {
bot('editmessagetext',[
'chat_id'=>$chat_id2, 
'message_id'=>$update->callback_query->message->message_id,
'text'=>'*- تم فتح الرد .:*','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- 🔙 . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id2"]["text"] = "✅";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر ليس لك", 
'show_alert'=>true 
 ]);
}}
if($data =="3"){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev)) {
bot('editmessagetext',[
'chat_id'=>$chat_id2, 
'message_id'=>$update->callback_query->message->message_id,
'text'=>'*- تم قفل الترحيب .:*','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- 🔙 . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id2"]["helo"] = "❌";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر ليس لك", 
'show_alert'=>true 
 ]);
}}
if($data =="4"){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('editmessagetext',[
'chat_id'=>$chat_id2, 
'message_id'=>$update->callback_query->message->message_id,
'text'=>'*- تم فتح الترحيب .:*','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- 🔙 . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id2"]["helo"]="✅";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}else
{
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⚠️ الامر ليس لك", 
'show_alert'=>true 
 ]);
}}
if($update->message->new_chat_member){
if($settings["$chat_id"]["helo"]=="✅"){
if($tc == "group" or $tc == "supergroup"){
$newmemberuser = $update->message->new_chat_member->username;
$name = $update->message->new_chat_member->first_name;
date_default_timezone_set('Asia/Damascus');
$date = date('Y-m-d');
$date2 = date("H:i");
$text = str_replace(["gpname","username","time"],["$namegroup","@$newmemberuser","$date | $date2"],"$text1");
$a = $settings["$chat_id"]["trahip"];
$b = array_rand($a,1);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*$a[$b]*",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
]);
}
}
}
if($text and $settings["$chat_id"]["data"] == "addtar$from_id"){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• تم حفظ الترحيب *",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id"]["data"] = "off";
$settings["$chat_id"]["trahip"][] = $text;
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
if($text == "اضف ترحيب" ){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• قم بأرسال الترحيب لطفا *",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id"]["data"] = "addtar$from_id";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
if($text and $settings["$chat_id"]["data"] == "deltar$from_id"){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• تم حذف الترحيب *",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id"]["data"] = "off";
$key = array_search($text,$settings["$chat_id"]["trahip"]);
unset($settings["$chat_id"]["trahip"][$key]);
$settings["$chat_id"]["trahip"] = array_values($settings["$chat_id"]["trahip"]);
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}}
if($text == "حذف ترحيب" ){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• قم بأرسال الترحيب لطفا *",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id"]["data"] = "deltar$from_id";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
if($text  == "الترحيب"){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*شهلكمر طب علينه 🥺💕😹*",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back 🧸 . ",'callback_data'=>"🔙"]]
]])
]);
}}
if($data == "5" ){
	if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• قم بأرسال الترحيب لطفا ،*",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id2"]["data"] = "addtar$from_id2";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
if($data == "6" ){
	if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• قم بأرسال الترحيب لطفا ،*",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
$settings["$chat_id2"]["data"] = "deltar$from_id2";
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}
if($text == "get1" and $from_id == $admin){
bot('senddocument',[
'chat_id'=>$chat_id,
'document'=>new CURLFile("data/group.json"),
]);
}
if($data == "7" ){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
$x = $settings["$chat_id2"]["trahip"];
if($x !=null){
for($i=0;$i<count($settings["$chat_id2"]["trahip"]);$i++){
$m = $i+1;
$tr .= "$m ~ •[".$settings["$chat_id2"]["trahip"][$i]."] \n";
}}else{
$tr = "• لا يوجد تراحيب 🙆‍♂️💞";
}
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• اهلا بك في قائمة التراحيب 🕷*
                     ————
$tr
                     ————",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
}
}
if($data == "8" ){
if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• تم حذف التراحيب 🗑 ،*",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back  . ",'callback_data'=>"🔙"]]
]])
]);
unset($settings["$chat_id2"]["trahip"]);
$settings = json_encode($settings,128|34|265);
file_put_contents("data/group.json",$settings);
}
}

$ti = explode("وضع لقب",$text);
if($ti[1] && $rt){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
 $get = json_decode(file_get_contents("https://api.telegram.org/bot$token/getChatMember?chat_id=$chat_id&user_id=1701484722"),true);
$ge = $get["result"]["can_promote_members"];
if($ge == true){
bot('promoteChatMember',[
'chat_id'=>$chat_id,
'user_id'=>$re_id,
'can_change_info'=>false,
'can_restrict_members'=>false,
'can_pin_messages'=>false,
'can_delete_messages'=>false,
'can_invite_users'=>true,
'can_promote_members'=>false,
]);
bot('setChatAdministratorCustomTitle',[
'chat_id'=>$chat_id,
'user_id'=>$re_id,
'custom_title'=>$ti[1],
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• العضو » [$re_name](tg://user?id=$re_id)
~ تم وضع ($ti[1]) كلقب له . 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
}}}
if($ti[1] && $rt){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
 $get = json_decode(file_get_contents("https://api.telegram.org/bot".$token."/getChatMember?chat_id=".$chat_id."&user_id=1701484722"),true);
$ge = $get["result"]["can_promote_members"];
if($ge != true){
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
• لا امتلك صلاحية رفع مشرفين ،
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}}
elseif($rt and $text == "لقبه"){
if($status == 'creator' or $status == 'administrator' or $from_id == $admin) {
$a = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$chat_id&user_id=$re_id"));
$b = $a->result->custom_title;
if($b){
$b = "$b";}
elseif(!$b){
$b = "بلا لقب";}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• العضو » [$re_name](tg://user?id=$re_id)
~ لقبه ($b). 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
}else{
bot('SendMessage',['chat_id'=>$chat_id,
'text'=>"
• الامر ليس لك عزيزي ،
",'parse_mode'=>'markdown','reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}}
elseif($text == "لقبي"){
$a = json_decode(file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=$chat_id&user_id=$from_id"));
$b = $a->result->custom_title;
if($b){
$b = "$b";}
elseif(!$b){
$b = "بلا لقب";}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• العضو » [$first_name](tg://user?id=$from_id)
~ لقبك ($b). 
",'parse_mode'=>"markdown",'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message->message_id,
]);
}
if($data == "he" ){
	if($statusd == 'creator' or $statusd == 'administrator' or in_array($from_id2,$Dev) or $from_id2 == $admin) {
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• اهلا بك عزيزي اليك الاوامر 🗳*

                      ———
*• أوامر الاضافة*

- اضف ترحيب 
- حذف ترحيب
                      ———
*• أوامر الالقاب*

- لقبي - لقبه
- وضع لقب + اللقب

                      ———
*• أوامر القفل والفتح*

- فتح الترحيب 
- قفل الترحيب
                      ———
*• أوامر الازرار*

• ✅ ~ تعني مفتوح
• ❌ ~ تعني مقفول
                      ———
",'parse_mode'=>'markdown',
'reply_to_message_id'=>$update->message->message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"- back . ",'callback_data'=>"🔙"]]
]])
]);
}
}
if($text == "بوت"){
$a = ["🙆‍♂️💞","🦦🥺","💞💞","🥺💞","😘💞"];
$b = array_rand($a,1);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• اسمي طَاެۅٛةة ".$a[$b],
'parse_mode'=>'markdown',
'reply_to_message_id'=>$message->message_id,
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
