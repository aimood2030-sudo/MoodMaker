<?php
require_once __DIR__ . '/legacy_guard.php';


$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id = $update->callback_query->message->message_id;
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
$from_id2 = $update->callback_query->from->id;
$ARMOF = json_decode(file_get_contents("Users/ArMoFF.json"),1);
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo"); 
$info_tokens = json_decode($info_token);
$ALLUSER = explode("\n",file_get_contents("Users/allUser.txt"));
$allusers = count($ALLUSER);
if($text == "do"){
$en = array_unique($ALLUSER);
for($i=0;$i<=count($ALLUSER);$i++){
if($en[$i] !=null and $en !=""){
file_put_contents("en.txt",$en[$i]."\n",FILE_APPEND);
}}}
$soshil = explode("\n",file_get_contents("sosh.txt"));
$consosh = count($soshil);
$Df = (int) (getenv('TELEGRAM_ADMIN_ID') ?: 0);

if(!$ARMOF['sudo']){
$iidsod = $Df;
}elseif($ARMOF['sudo']){
$iidsod = $ARMOF['sudo'];
}
$admin = $iidsod;
$suodo = $ARMOF['sudoarr'];
$al = $ARMOF['addmessage'];
$all = $al + $ab;
if($message ){
if( $chat_id != $Df ){
bot('forwardMessage', [
'chat_id'=>$admin,
'from_chat_id'=>$chat_id,
'message_id'=>$update->message->message_id
]);
}}
if($text  and $chat_id == $Df){
bot('sendMessage',[
'chat_id'=>$message->reply_to_message->forward_from->id,
'text'=>$text,
]);
}
$data = $update->callback_query->data;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id =  $update->callback_query->message->message_id;
$name = $message->from->first_name;
$username = $message->from->username;
$from_id = $message->from->id;
$ARMOF = json_decode(file_get_contents("Users/ArMoFF.json"),true);
$user = file_get_contents("Users/user.txt");
$userr = explode("\n",$user);
$SAll = count($userr)-1;
$tc = $update->message->chat->type;
$text_ch = $update->channel_post->text;
$ch_id = $update->channel_post->chat->id;
$getchall = file_get_contents("Users/ArMoFFCH.txt");
$allgetch = explode("\n",$getchall);
$cchcc = explode("\n",file_get_contents("Users/ArMoFFCH.txt"));
$alllch = count($cchcc)-1;
if($text_ch !== "/start" and !in_array($ch_id,$allgetch)){
file_put_contents("Users/ArMoFFCH.txt","$ch_id\n",FILE_APPEND);
}


if(!$ARMOF['bot']){
$ARMOF['bot'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}elseif(!$ARMOF['trand']){
$ARMOF['trand'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
elseif(!$ARMOF['come']){
$ARMOF['come'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}elseif(!$ARMOF['message']){
$ARMOF['message'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if(!$ARMOF['soshiisho']){
$ARMOF['soshiisho'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}elseif(!$ARMOF['makerhok']){
$ARMOF['makerhok'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text == "/start"  and $from_id != $admin and $tc == 'private'){
if($ARMOF['come'] == "✅️" and !in_array($from_id,$userr)){
bot("sendmessage",[
"chat_id"=>$admin,
"text"=>"
،عضو جديد قام بالدخول الى البوت 📥
———
،الاسم : [$name](tg://user?id=$from_id) 
،المعرف : [@$username](tg://user?id=$from_id)  
،الايدي:  [$from_id](tg://user?id=$from_id)  
———
،عدد المشتركين : { $SAll }  ",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
]);
file_put_contents("Users/user.txt",$from_id."\n",FILE_APPEND);
}}
if($ARMOF['come'] != "✅️" and !in_array($from_id,$userr)){
file_put_contents("Users/user.txt",$from_id."\n",FILE_APPEND);
}
if(!$ARMOF['usernamebot']){
$user = (bot('getme',[])->result->username);
$ARMOF['usernamebot'] = $user;
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
$key = [
[['text'=>"عمل البوت :".$ARMOF['bot'],'callback_data'=>"1#bot"],['text'=>' اشعار الدخول :'.$ARMOF['come'],'callback_data'=>"1#come"]],
[['text'=>" التوجيه :".$ARMOF['message'],'callback_data'=>"1#message"]],[['text'=>" حقوق الصانع :".$ARMOF['makerhok'],'callback_data'=>"1#makerhok"]],
[['text'=>' رسالة ترحيب (start)' ,'callback_data'=>"setstart"]],
[['text'=>'قسم الاشتراك الاجباري' ,'callback_data'=>"All Ch"],['text'=>'قسم الادمنية' ,'callback_data'=>"adminas"]],
[['text'=>"قسم الاحصائيات",'callback_data'=>"pannel"],['text'=>"قسم الاذاعة",'callback_data'=>"izzaa"]],
[['text'=>"لوحة تحكم الصانع",'callback_data'=>"pannelall"]],
];
$pannel = [
[['text'=>" المشتركين {".$SAll."} .",'callback_data'=>"mem"]],
[['text'=>'جلب نسخه احتياطيه' ,'callback_data'=>"geet"]],
[['text'=>'عدد القنوات ' ,'callback_data'=>"ArMoFF77"]],
[['text'=>" التمويل والاعلانات ",'callback_data'=>"tam"]],
[['text'=>"البوتات المصنوعة ",'callback_data'=>"botss"]],
[['text'=>" الاشتراكات المدفوعة ",'callback_data'=>"ishtirak"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]]
];
$izaa = [
[['text'=>'• رساله قنوات توجيه • ' ,'callback_data'=>"ArMoFFch"],['text'=>'• رساله قنوات نصية ، ' ,'callback_data'=>"ArMoFFchtx"]],
[['text'=>'• رساله خاص توجيه • ' ,'callback_data'=>"SendQ1"],['text'=>'• رسالة خاص نصيه، ' ,'callback_data'=>"SendQ2"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]]
];
$hazzr = [
[['text'=>'•🗑:مسح المحظورين •' ,'callback_data'=>"delc"],['text'=>'📋:عرض المحظورين' ,'callback_data'=>"ALAA"]],
[['text'=>"حظر شخص",'callback_data'=>"k"],['text'=>"الغاء حظر شخص",'callback_data'=>"unk"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]]
];
$alladmin = [
[['text'=>"📮:نقل ملكيه" ,'callback_data'=>"AddAdmin"]],
[['text'=>"• رفع ادمن ‼•" ,'callback_data'=>"addsod"],['text'=>"• تنزيل ادمن ⚙•" ,'callback_data'=>"downsod"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]]
];
$rex = explode("#",$data);
if($rex[0] == "1" ){
if($ARMOF[$rex[1]]!="✅"){
$iu = "✅";
}else{
$iu ="❎";}
$ARMOF[$rex[1]] = $iu;
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
$key = [
[['text'=>"عمل البوت :".$ARMOF['bot'],'callback_data'=>"1#bot"],['text'=>' اشعار الدخول :'.$ARMOF['come'],'callback_data'=>"1#come"]],
[['text'=>" التوجيه :".$ARMOF['message'],'callback_data'=>"1#message"]],[['text'=>" حقوق الصانع :".$ARMOF['makerhok'],'callback_data'=>"1#makerhok"]],
[['text'=>' رسالة ترحيب (start)' ,'callback_data'=>"setstart"]],
[['text'=>'قسم الاشتراك الاجباري' ,'callback_data'=>"All Ch"],['text'=>'قسم الادمنية' ,'callback_data'=>"adminas"]],
[['text'=>"قسم الاحصائيات",'callback_data'=>"pannel"],['text'=>"قسم الاذاعة",'callback_data'=>"izzaa"]],
[['text'=>"لوحة تحكم الصانع",'callback_data'=>"pannelall"]],
];
bot('editMessageReplyMarkup',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$key
])
]);
}
$sosh = [
[['text'=>"قنوات المصنوعات",'callback_data'=>"xxxxix"]],
[['text'=>"اعلان سوشال ميديا",'callback_data'=>"sosh"]],
[['text'=>"اشعار الاعلان :".$ARMOF['soshiisho'],'callback_data'=>"2#soshiisho"],['text'=>"احصائيات الاعلان ",'callback_data'=>"soshshow"]],
[['text'=>"حذف الاعلان ",'callback_data'=>"desosh"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
];
if($data == "xxxxix"){
if($ARMOF["makerchanall"] != NULL){
$keyboard["inline_keyboard"]=[];
for($i=0;$i<count($ARMOF["makerchanall"]);$i++){
$keyboard["inline_keyboard"][] = [['text'=>$ARMOF["makerchanall"][$i],'url'=>"t.me/".str_replace("@","",$ARMOF["makerchanall"][$i])],['text'=>"🗑",'callback_data'=>"dll°".$ARMOF["makerchanall"][$i]]];
}
$keyboard["inline_keyboard"][] = [['text'=>"• اضافة قناة جديدة •" ,'callback_data'=>"addch2"]];
$keyboard["inline_keyboard"][] = [['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]];
$rep = json_encode($keyboard); 
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*•اهلا بك في قنوات الاشتراك الاجباري للبوتات المصنوعة.*",
'reply_markup'=>$rep
]);
}
else
{
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*• اهلا بك في قنوات الاشتراك الاجباري للبوتات المصنوعة .*",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"• اضافة قناة جديدة •",'callback_data'=>"addch2"]],
[['text'=>'رجوع' ,'callback_data'=>"tam"]],
]])
]);
}
}

if($data == "addch2"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'• ارسل معرف القناة وارفع الصانع فيها ',
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"tam"]],
]])
]);
$ARMOF["data"] = "addch2";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if(preg_match('/@(.*?)/',$text) and $ARMOF["data"] == "addch2" ){
if($from_id == $admin or in_array($from_id, $ARMOF["makerchanall"])){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح 
- تاكد من رفع البوت ادمن في قناتك لكي يعمل الاشتراك بشكل صحيح .
",
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"xxxxix"]],
]])
]);
$ARMOF["makerchanall"][] = "$text";
unset($ARMOF["data"]);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
}
$deloch = explode("°",$data);
if($deloch[0] == "dll"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"• تم مسح القناة بنجاح !",
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"xxxxix"]],
]])
]);
$key = array_search($deloch[1],$ARMOF["makerchanall"]);
unset($ARMOF["makerchanall"][$key]);
$ARMOF["makerchanall"] = array_values($ARMOF["makerchanall"]); 
unset($ARMOF["data"]);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data =="pannelall"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*اهلا بك في لوحة تحكم الصانع

- رتبتك في البوت : مطور اساسي
~~~~~*",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$pannel 
])
]);
}
if($data =="adminas"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*اهلا بك في قسم الادمنية 

~~~~~*",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$alladmin 
])
]);
}
if($data =="izzaa"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*اهلا بك في قسم الاذاعة

~~~~~*",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$izaa 
])
]);
}
if($data == "tam" ){
if($from_id2 == $admin or in_array($from_id2,$suodo)){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
"text"=>"*اهلا بك عزيزي 
في لوحه الاوامر ألخاصة بالتمويل 📮
—————*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$sosh
])
]);
unset($ARMOF["data"]);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}}
if($data == "desosh" ){
if($from_id2 == $admin or in_array($from_id2,$suodo)){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
"text"=>"*تم الحذف ✅
—————*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unlink("sosh.txt");
unlink("sosh2.txt");
unset($ARMOF['soshnumber']);
unset($ARMOF['sosh']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,128|34|256));
}}
if($text == "/start"){
if($from_id == $admin or in_array($from_id,$suodo)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"*• اهلا بك في لوحة الأدمن الخاصة بالبوت 🤖
- يمكنك التحكم في البوت الخاص بك هنا

- رتبتك في البوت : مطور اساسي
~~*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$key
])
]);
unset($ARMOF['data']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}}
####sosh##
if($data == "soshshow" ){
if($from_id2 == $admin or in_array($from_id2,$suodo)){
if(!$ARMOF['sosh']){
$so = "*لايوجد اعلان*";
}else{
$so = $ARMOF['sosh'];
}
if(!$ARMOF['soshnumber']){
$mm = "*لايوجد اعلان*";
}else{
$mm = $ARMOF['soshnumber'];
}
$mainas = $ARMOF['soshnumber'] - $consosh;
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
"text"=>"*اهلا بك عزيزي احصائيات الاعلان ⚙
—————*

- الكليشة : [".$so."]

—————
- عدد الكلي للمشاهدين : $consosh
- العدد المطلوب : ".$mm."
- العدد المتبقي : $mainas
—————
",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}}

if($data == "sosh" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"اهلا بك ارسل الاعلان الان ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "sosh";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "soshnumber" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم حفظ الاعلان ويتم اذاعتة على المصنوعات ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['soshnumber'] = $text;
$ARMOF['data'] = "done";
$ARMOF = json_encode($ARMOF,34|128|256);
file_put_contents("Users/ArMoFF.json",$ARMOF);
}
####$$$$####
if($text and $ARMOF['data'] == "sosh" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم حفظ الاعلان ارسل العدد المطلوب ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['sosh'] = $text;
$ARMOF['data'] = "soshnumber";
$ARMOF = json_encode($ARMOF,34|128|256);
file_put_contents("Users/ArMoFF.json",$ARMOF);
}
##########

$re = explode("#",$data);
if($re[0] == "2" ){
if($ARMOF[$re[1]]!="✅"){
$iu = "✅";
}else{
$iu ="❎";}
$ARMOF[$re[1]] = $iu;
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
$sosh = [[['text'=>"عرض قناة المصنوعات 👁",'callback_data'=>"show"]],
[['text'=>"وضع قناة للمصنوعات ⁉️",'callback_data'=>"AddCh1maker"],['text'=>"حذف قناة المصنوعات ⚠️",'callback_data'=>"delAddCh1maker"]],
[['text'=>"اعلان سوشال ميديا",'callback_data'=>"sosh"]],
[['text'=>"اشعار الاعلان :".$ARMOF['soshiisho'],'callback_data'=>"2#soshiisho"],['text'=>"احصائيات الاعلان 📥",'callback_data'=>"soshshow"]],
[['text'=>"حذف الاعلان 🚫",'callback_data'=>"desosh"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
];

bot('editMessageReplyMarkup',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$sosh
])
]);
}
######
if($data == "ArMoFF" ){
if($from_id2 == $admin or in_array($from_id2,$suodo)){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
"text"=>"*• اهلا بك في لوحة الأدمن الخاصة بالبوت 🤖
- يمكنك التحكم في البوت الخاص بك هنا

- رتبتك في البوت : مطور اساسي
~~*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$key
])
]);
unset($ARMOF['data']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}}
if($data == "ofhok" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"📮 تم تعطيل حقوق الصانع ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['makerhok'] = "❎";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "onhok" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"📮 تم تفعيل حقوق الصانع ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['makerhok'] = "✅";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
$armofcgh = file_get_contents("chnel.txt");
if($data == "show"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"🔖: قناة المصنوعات {@$armofcgh}",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'• رجوع ، ', 'callback_data'=>'ArMoFF']]    
]])
]);    
}
if($text and $ARMOF['data'] == "AddCh1maker" and $from_id == $admin){
file_put_contents("chnel.txt","$text");
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم تعين القناة {$text} ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>'ArMoFF']],
]])
]);
unlink("chjo.txt");
$ARMOF['data'] = "done";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "AddCh1maker"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'
📮: ارسل القناة بدون  : @
✅: #مثال : ▪️php_aba
——————
',
 'reply_markup'=>json_encode([ 
 'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>'ArMoFF']],
]])
]);
$ARMOF['data'] = "AddCh1maker";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "delAddCh1maker"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'⚠️: انت متأكد من انك تريد حذف القناة',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'• لا 🚫 ', 'callback_data'=>'ArMoFF'],['text'=>'• نعم ✅ ','callback_data'=>'yesdel']]    
]])
]);    
}
if($data == "yesdel"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'✅- لقد تم حذف القناة :📮',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
️[['text'=>'• رجوع •' ,'callback_data'=>'ArMoFF']],
]])
]);
unlink("chnel.txt");
}

if($data =="ALAA"){
for($i=0;$i<count($ARMOF["band"]);$i++){
$admi = $admi.$ARMOF["band"][$i]."\n";
}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"اهلا بك في قائمة المحظورين :📋
$admi",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data == "geet"){
file_put_contents("tokens",json_encode($dbTokens["info"]["bots"],448));
bot('senddocument',[
'chat_id'=>$chat_id2,
'document'=>new CURLFile("Users/user.txt"),
]);
bot('senddocument',[
'chat_id'=>$chat_id2,
'document'=>new CURLFile("Users/user.txt"),
'caption'=>count($dbTokens["info"]["bots"])
]);
bot('senddocument',[
'chat_id'=>$chat_id2,
'document'=>new CURLFile("Users/allUser.txt"),
]);
bot('senddocument',[
'chat_id'=>$chat_id2,
'document'=>new CURLFile("tokens"),
'caption'=>"
〽️ القنوات $alllch
〽️ الاعضاء $SAll
〽️ البوتات $mybots 
〽️ الاعضاء $allusers 
‼️ رجوع /start",
]);unlink("tokens");
}
if($data == "downsod" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"📮 ارسل ايدي الادمن ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "downsod";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "downsod" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"✅ تم تنزيل الادمن ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
bot("sendmessage",[
"chat_id"=>$text,
"text"=>"✅ تم تنزيلك من الادمنيه ",
]);
$key = array_search($text,$ARMOF["sudoarr"]);
unset($ARMOF["sudoarr"][$key]);
$ARMOF["sudoarr"] = array_values($ARMOF["sudoarr"]); 
unset($ARMOF['data']);
$ARMOF = json_encode($ARMOF,34|128|256,true);
file_put_contents("Users/ArMoFF.json",$ARMOF);
}
if($data == "AddAdmin" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"‼ ارسل الان ايدي المطور الجديد ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "Addadmin";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "Addadmin" and $from_id == $admin){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"تم رفع المطور وتم تنزيلك ✅",
]);
bot("sendmessage",[
"chat_id"=>$text,
"text"=>"✅ تم رفعك مطور بالبوت",
]);
$ARMOF['sudo'] = "$text";
unset($ARMOF['data']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "addsod" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"📮 ارسل ايدي الادمن ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "addsod";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "addsod" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"✔تم رفع الادمن ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
bot("sendmessage",[
"chat_id"=>$text,
"text"=>"✔تم رفعك ادمن بالبوت",
]);
$ARMOF['sudoarr'][] = "$text";
unset($ARMOF['data']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "Sender"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:اهلا بك في قسم الاذاعه',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'اذاعه توجيه' ,'callback_data'=>"SendQ1"],['text'=>'اذاعه رساله' ,'callback_data'=>"SendQ2"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data == "All Ch"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:اهلا بك في قسم الاشتراك الاجباري ',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'اضف قناة اولى' ,'callback_data'=>"AddCh1"],['text'=>'حذف القناة الولى' ,'callback_data'=>"DelCh1"]],
[['text'=>'اضف قناة ثانيه' ,'callback_data'=>"AddCh2"],['text'=>'حذف القناة الثانيه' ,'callback_data'=>"DelCh2"]],
[['text'=>' عرض قنوات الاشتراك العامة' ,'callback_data'=>"ALLCH"]],
[['text'=>'⬆️ اعدادات القنوات العامة ⚙' ,'callback_data'=>"."]],
[['text'=>'⬇️ اعدادات القنوات الخاصة ⚙' ,'callback_data'=>"."]],
[['text'=>'اضف قناة اولى ' ,'callback_data'=>"AddCh1p"],['text'=>'حذف القناة الاولى ' ,'callback_data'=>"DelCh1p"]],
[['text'=>'اضف قناة ثانية' ,'callback_data'=>"AddCh2p"],['text'=>'حذف القناة الثانية' ,'callback_data'=>"DelCh2p"]],
[['text'=>'عرض قنوات الاشتراك الخاصه' ,'callback_data'=>"ALLCHp"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data == "AddCh1p"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،(،🖇:ارسل ايدي القناة -100)',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "okch1p";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "addp1" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"،🖇:تم اضافه القناة 
،🖇:قم برفع البوت مشرف",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['ch1pp'] = "$text";
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "okch1p" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"،🖇:تم اضافه القناة
،🖇:قم بأرسال رابط القناة الخاصة",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['ch1p'] = "$text";
$ARMOF['data'] = "addp1";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "DelCh1p"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:هل أنت متأكد من أنك تريد حذف القناة ',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'الغاء', 'callback_data'=>'ArMoFF'],['text'=>'تأكيد','callback_data'=>'OKDelCh1p']],
]])
]);
}
if($data == "OKDelCh1p"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:تم حذف القناة الاولى من الإشتراك الإجباري',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
️[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unset($ARMOF['ch1p']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "AddCh2p"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'(،🖇:ارسل ايدي القناة -100)',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "okch2p";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "setaddp" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"،🖇:تم اضافه القناة
،🖇:قم برفع البوت مشرف",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['ch2pp'] = "$text";
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "okch2p" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"،🖇:تم اضافه القناة 
،🖇:قم بأرسال رابط القناة الخاصة",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['ch2p'] = "$text";
$ARMOF['data'] = "setaddp";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "DelCh2p"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:هل أنت متأكد من أنك تريد حذف القناة ',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'الغاء', 'callback_data'=>'ArMoFF'],['text'=>'تأكيد','callback_data'=>'OKDelCh2p']],
]])
]);
}
if($data == "OKDelCh2p"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:تم حذف القناة الاولى من الإشتراك الإجباري',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unset($ARMOF['ch2p']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "ALLCHp"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"،🖇:هذه قائمة القنوات الأشتراك الاجباري 
،🖇:القناة الاولى ".$ARMOF['ch1p']."
،🖇:القناة الثانية  ".$ARMOF['ch2p'],
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data == "AddCh1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇 ارسل معرف قناتك مع @',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "okch1";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "okch1" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"،🖇:تم اضافه القناة [$text]
،🖇:قم برفع البوت ادمن في القناة",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['ch1'] = "$text";
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "DelCh1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:هل أنت متأكد من أنك تريد حذف القناة ',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'الغاء', 'callback_data'=>'ArMoFF'],['text'=>'تاكيد','callback_data'=>'OKDelCh1']],
]])
]);
}
if($data == "OKDelCh1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:تم حذف القناة الاولى من الإشتراك الإجباري',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
️[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unset($ARMOF['ch1']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "AddCh2"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇 ارسل معرف قناتك مع @',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "okch2";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "okch2" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"،🖇:تم اضافه القناة [$text]
،🖇:قم برفع البوت ادمن في القناة",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['ch2'] = "$text";
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "DelCh2"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:هل أنت متأكد من أنك تريد حذف القناة ',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>'الغاء', 'callback_data'=>'ArMoFF'],['text'=>'تاكيد','callback_data'=>'OKDelCh2']],
]])
]);
}
if($data == "OKDelCh2"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:تم حذف القناة الاولى من الإشتراك الإجباري',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unset($ARMOF['ch2']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "ALLCH"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"،🖇:هذه قائمة القنوات الأشتراك الاجباري 
،🖇:القناة الاولى ".$ARMOF['ch1']."
،🖇:القناة الثانية  ".$ARMOF['ch2'],
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data == "SendQ1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"،🖇:ارسل رسالتك وسيتم توجيهها لـ [ $SAll ] ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "okoo";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($message and $ARMOF['data'] == "okoo" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>'،🖇:تم توجيه الرساله',
 'reply_markup'=>json_encode([ 
  'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
for($i=0;$i<count($userr); $i++){
bot('forwardMessage', [
'chat_id'=>$userr[$i],
'from_chat_id'=>$from_id,
'message_id'=>$message->message_id
]);
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
}
if($data == "SendQ2"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"،🖇:ارسل رسالتك وسيتم توجيهها لـ [ $SAll ] ",
 'reply_markup'=>json_encode([ 
  'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "oksend";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "oksend" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>'،🖇:تم توجيه الرساله',
 'reply_markup'=>json_encode([ 
  'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
for($i=0;$i<count($userr); $i++){
bot('sendMessage', [
'chat_id'=>$userr[$i],
'text'=>$text
]);
$ARMOF['data'] = "notsend";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
}
if($data == "mem"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"،🖇:عدد مشتركين البوت  [ $SAll ]",
 'reply_markup'=>json_encode([ 
 'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}

if($data == "ON"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:تم تفعيل التوجيه',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['message'] = "✅️";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}

if($data == "Of"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>'،🖇:تم تعطيل التوجيه',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['message'] = "❎️";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($message and $ARMOF['data']== "armofch" and $from_id == $admin){
unset($ARMOF['data']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>'- تم التوجيه بنجاح ',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
for($i=0;$i<count($ArmoCH);$i++){
bot('forwardMessage',[
'chat_id'=>$ArmoCH[$i],
'from_chat_id'=>$from_id,
'message_id'=>$message->message_id
]);
}
}
if($data == "ArMoFFch"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"~ أرسل رسالتك وسيتم توجيهها لـ [ $alllch ] قناة ، 🐙 ",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "armofch";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}

if($data == "ArMoFFchtx"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"~ أرسل رسالتك وسيتم إرسالها لـ [ $alllch ] قناة ، 🐠",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "ArMoFFoch";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text  and $ARMOF['data']== "ArMoFFoch" and $from_id == $admin){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>'- تم النشر بنجاح ',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
for($i=0;$i<count($ArmoCH);$i++){
bot('sendMessage',[
'chat_id'=>$ArmoCH[$i],
'text'=>$text 
]);
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
}
if($data == "ArMoFF77"){
bot('EditMessageText',[
    'chat_id'=>$chat_id2,
    'message_id'=>$message_id,
'text'=>"✅- عدد قنوات البوت  [ $alllch ] قناة ، ",
 'reply_markup'=>json_encode([ 
      'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
if($data =="unk" ){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"ارسل ايدي الحيوان لاقوم بالغاء حظره",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "un";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "un"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"تم الغاء حظره $text",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$key = array_search($text,$ARMOF['band']);
unset($ARMOF['data']);
unset($ARMOF['band'][$key]);
$ARMOF['band']= array_values($ARMOF['band']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256,true));
}
if($data =="delc"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"تم حذف المحظورين",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unset($ARMOF['band']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data =="k" ){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"ارسل ايدي الحيوان لاقوم بحظره",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "ok";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "ok"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"تم حظره $text",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['band'][] = $text;
unset($ARMOF['data']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "startsho" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"⬇️رسالة الستارت هيه\n---------------\n ".$ARMOF['start'],
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}

if($data == "unset start" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"تم حذف ال ستارت ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
unset($ARMOF['start']);
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($data == "setstart" and $chat_id2 == $admin){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"ارسل كليشة الستارت الجديدة ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['data'] = "startset";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "startset" and $from_id == $admin){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"تم تعيين الستارت ✅",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
$ARMOF['start'] = "$text";
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}



if($data == "ishtirak"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*🛠• اهلا بك عزيزي في قسم الاشتراك المدفوع*

~ يمكنك اضافة الاشتراكات المدفوعة والتحكم بها من هنا ",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• الاشتراكات 📊' ,'callback_data'=>"getcoin"]],
[['text'=>'• تعين اشتراك ✅' ,'callback_data'=>"setcoin"],['text'=>'• حذف اشتراك ❌' ,'callback_data'=>"delcoin"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ArMoFF"]],
]])
]);
}
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo"); 
$info_tokens = json_decode($info_token);
$exoish = explode(":",$text);
include("connect.php"); 

$url_info = file_get_contents("https://api.telegram.org/bot$text/getMe");
$json_info = json_decode($url_info);
$userrr = $json_info->result->username;
$listfree  = json_decode(file_get_contents("free.txt"),true);

if($text and $ARMOF['data'] == "setcoin" and $from_id == $admin and $info_tokens->ok == true){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم تفعيل الاشتراك للبوت بنجاح ⚙\n~ معرف البوت : @".$userrr,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• دخول للبوت ?','url'=>"https://t.me/$userrr"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ishtirak"]],
]])
]);
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo"); 
$info_tokens = json_decode($info_token);
$exoish = explode(":",$text);
$listfree  = json_decode(file_get_contents("free.txt"),true);
$ishtar = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$exoish[0]'"));
if(!$ishtar){
mysqli_query($db,"INSERT INTO bot(userbot,info) VALUES ('$exoish[0]','')");
}
$ishtiraq  = json_decode(mys($exoish[0],"Get"),true);
$url_info = file_get_contents("https://api.telegram.org/bot$text/getMe");
$json_info = json_decode($url_info);
$userrr = $json_info->result->username;
$listfree  = json_decode(file_get_contents("free.txt"),true);
$ishtiraq["free"] = "✅";
$free = json_encode($ishtiraq, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$free = mysqli_real_escape_string($db, $free);
mys($exoish[0], "Set", $free);
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
if(!in_array($text,$listfree["bots"])){
date_default_timezone_set('Asia/Baghdad');
$time = date('h:i a'); 
$gg = date ('d.m.Y', strtotime('1 hour'));
$listfree["bots"][] = $text;
$listfree["date"][] = $gg;
file_put_contents("free.txt",json_encode($listfree,128|34|256));
}
}
if($data == "setcoin"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*✅: قم بارسال توكن البوت لطفا •*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ishtirak"]],
]])
]);
$ARMOF['data'] = "setcoin";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
if($text and $ARMOF['data'] == "delcoin" and $from_id == $admin){
$info_token = file_get_contents("https://api.telegram.org/bot$text/getWebhookInfo"); 
$info_tokens = json_decode($info_token);
$exoish = explode(":",$text);
include("connect.php"); 
$ishtar = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$exoish[0]'"));
if(!$ishtar){
mysqli_query($db,"INSERT INTO bot(userbot,info) VALUES ('$exoish[0]','')");
}
$url_info = file_get_contents("https://api.telegram.org/bot$text/getMe");
$json_info = json_decode($url_info);
$userrr = $json_info->result->username;
$ishtiraq  = json_decode(mys($exoish[0],"Get"),true);
$listfree  = json_decode(file_get_contents("free.txt"),true);

if($info_tokense->ok == "true"){
$url_info = file_get_contents("https://api.telegram.org/bot$text/getMe");
$json_info = json_decode($url_info);
$userrr = $json_info->result->username;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم تعطيل الاشتراك بنجاح  ⚙ @".$userrr,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• دخول للبوت' ,'url'=>"https://t.me/$userrr"]],
[['text'=>'• رجوع •' ,'callback_data'=>"ishtirak"]],
]])
]);
$ishtiraq["free"] = "❌";
$free = json_encode($ishtiraq, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$free = mysqli_real_escape_string($db, $free);
mys($exoish[0], "Set", $free);
$ARMOF['data'] = "stop";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
}
if($data == "delcoin"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*✅: قم بارسال توكن البوت لطفا •*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"ishtirak"]],
]])
]);
$ARMOF['data'] = "delcoin";
file_put_contents("Users/ArMoFF.json",json_encode($ARMOF,34|128|256));
}
$listfree = json_decode(file_get_contents("free.txt"),true);
if($data == 'getcoin'){
if($listfree["bots"] != null){
$keyboard["inline_keyboard"]=[];
for($i=0;$i<count($listfree["bots"]);$i++){
$url_infoo = file_get_contents("https://api.telegram.org/bot".$listfree["bots"][$i]."/getMe");
$json_infoo = json_decode($url_infoo);
$userr = $json_infoo->result->username;
$Name = $json_infoo->result->first_name;
$idrr = $json_infoo->result->id;
if($json_infoo->ok == false){
$key = array_search($listfree["bots"][$i],$listfree["bots"]);
unset($listfree["bots"][$key]);
unset($listfree["date"][$key]);
$listfree["bots"] = array_values($listfree["bots"]); 
$listfree["date"] = array_values($listfree["date"]); 
$listfree = json_encode($listfree,128|34|256);
file_put_contents("free.txt",$listfree);
}
$keyboard["inline_keyboard"][$i] = [['text'=>$Name,'url'=>"t.me/$userr"],['text'=>$listfree["date"][$i],'callback_data'=>"0000"],["text"=>"🗑",'callback_data'=>"uno#".$listfree["bots"][$i]]];
}
$keyboard["inline_keyboard"][] = [['text'=>"• رجوع '• رجوع •،",'callback_data'=>'ishtirak']];
$reply_markup = json_encode($keyboard); 
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*#️⃣ ⌯ اهلا بك في قائمه البوتات المدفوعة *

• تحتوي القائمة على معرف البوتات وتاريخ التفعيل 

• يمكنك ازالة الاشتراك من هنا ايضاً ❌",
'reply_markup'=>$reply_markup,
'parse_mode'=>"MarkDown",
]);
}
else
{
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"‼️ ⌯ *لم تقم بأضافة اشتراكات مدفوعة ⛔*",'parse_mode'=>"Markdown",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع '• رجوع •،",'callback_data'=>'ishtirak']],
]])
]);
}
}
$vss = explode("#",$data);
if($vss[0] == "uno"){
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id,
'text'=>"*🗑: تم حذف اشتراك البوت بنجاح *",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"'• رجوع •،",'callback_data'=>'getcoin']],
]])
]);
$ex = explode(":",$vss[1]);
$ishtira  = json_decode(mys($ex[0],"Get"),true);
$ishtira["free"] = "❌";
$free = json_encode($ishtira, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$free = mysqli_real_escape_string($db, $free);
mys($ex[0], "Set", $free);
$key = array_search($vss[1] , $listfree["bots"]);
unset($listfree["bots"][$key]);
unset($listfree["date"][$key]);
$listfree["bots"] = array_values($listfree["bots"]); 
$listfree["date"] = array_values($listfree["date"]); 
$listfree = json_encode($listfree,128|34|256);
file_put_contents("free.txt",$listfree);
}

if(!$ARMOF['start']){
$start = "• أهلا بك - في بوت صنع بوتات 🦾

- يمكنك إنشاء العديد من البوت المتطورة والسريعة جدا.
                                    
.";
}else{$start = $ARMOF['start'];}

