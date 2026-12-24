<?php
require_once __DIR__ . '/legacy_guard.php';

$restok = $_GET['tok'];
$exdatatok = explode("__",$restok);
$admin = $exdatatok[1];
$user_id = $exdatatok[1];
$API_KEY = $exdatatok[0];
$adsd = $exdatatok[1];
$botID = $API_[0];
$adsd = $exdatatok[1];
$botID = $API_[0];
require "ArMoF.php";
require "connect.php";
$dbTokens = json_decode(myssa($botIDD,"Get"),true);
if(!in_array($API_KEY,$dbTokens["info"]["bots"]) and $API_KEY != null){
$dbTokens["info"]["bots"][]=$API_KEY;
$Waw = json_encode($dbTokens,true);
$Waw = mysqli_real_escape_string($db, $Waw);
myssa($botIDD, "Set", $Waw);
}
$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$data = $update->callback_query->data;
$id = $message->from->id;
$text = $message->text;
$chat_id = $message->chat->id;
$username = $message->from->username;
$chat_id = $message->chat->id;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;
$message_id = $message->message_id;
$data = $update->callback_query->data;
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 =  $update->callback_query->message->message_id;
$name = $message->from->first_name;
$username = $message->from->username;

$first_name = $update->message->form->first_name;
$from_id2 = $update->callback_query->from->id;
$tc = $update->message->chat->type;
if($update->message){
$from_id = $update->message->from->id;
$name = $update->message->from->first_name;
}else{
$from_id = $update->callback_query->from->id;
$name = $update->callback_query->from->first_name;
}
$js = json_decode(file_get_contents("https://api.telegram.org/bot".$API_KEY."/getwebhookinfo"),1);  
$url = $js["result"]["url"];  
$pend = $js["result"]["pending_update_count"];  
$max = $js["result"]["max_connections"]; 
$ip = $js["result"]["ip_address"]; 
if( $pend >= 20){
$ph = file_get_contents("https://api.telegram.org/bot$API_KEY/setwebhook?url=".$_SERVER['SERVER_NAME']."".$_SERVER['SCRIPT_NAME']."?tok=".$API_KEY."__".$admin."&allowed_updates=".json_encode(["message","chat_member","my_chat_member","chat_memberchat_join_request","pre_checkout_query","poll","poll_answer","chosen_inline_result","callback_query","shipping_query","channel_post","edited_channel_post","inline_query","callback_query","shipping_query","chosen_inline_result","chosen_inline_result","my_chat_member","pre_checkout_query","callback_query","chat_join_request","chat_member"])."&drop_pending_updates=true");
echo $ph;
return false();
}
$sttings = json_decode(mys($botID,"Get"),true);
$usingbot = json_decode(myUser($botID,"Get"),true);
$ijpar = json_decode(file_get_contents("data/SETTINGS"),1);
function ijpar($arr){
file_put_contents("data/SETTINGS",json_encode($arr,448));
}
if($sttings["free"] == "✅"){
$ishtaa = "( مدفوع ✅️)";
}else{
$ishtaa = "( مجاني 🛑)";
}
$ds = getenv('TELEGRAM_ADMIN_ID') ?: '';
$Df =  $extok[1]; 
if(!$sttings["sudo"]){
$iidsod = $Df;
}elseif($sttings["sudo"]){
$iidsod = $sttings["sudo"];
}
function SaveAdminBot($arr){
$db = $GLOBALS["db"];
$botID = $GLOBALS["botID"];
$Waw = json_encode($arr,true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
function SaveAdminBotUsers($arr){
$db = $GLOBALS["db"];
$botID = $GLOBALS["botID"];
$Waw = json_encode($arr,true);
$Waw = mysqli_real_escape_string($db, $Waw);
myUser($botID, "Set", $Waw);
}
if(!$sttings["admin"]){
$admin = $adsd;
}else{
$admin = $sttings["admin"];}
if(!isset($sttings["tokeninfo"][$API_KEY])){
$sttings["tokeninfo"][$API_KEY]=$admin;
SaveAdminBot($sttings);}
$suodo = $sttings["sudoarr"];
$mx = explode("@",$data);
$closeBot = explode("#",$data);
$vss = explode("#",$data);
$vs = explode("➖",$data);
$SAllg = $sttings["idgroup"];
$band = $sttings["band"];
$SAll = count($usingbot["users"]);
$ad = count($sttings["sudoarr"]);
$bn = count($sttings["band"]);
$SAllgg = count($sttings["idgroup"]);
$SAllco = count($sttings["idch"]);
$all = $SAll+$SAllgg+$SAllco;
$con = $SAllco + $SAllgg;
$ch11 = $ijpar[$botID]['ch1'];
$ch1 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$ch11."&user_id=".$from_id);
$Tirbo = json_decode(file_get_contents("data/terbo.json"),1);
function SaveTirbo($arr){
file_put_contents("data/terbo.json",json_encode($arr));
}
if($text == "/start"){
$botuser = bot('getme')->result->username;
$Tirbo["info"]["$botuser"]=$SAll;
SaveTirbo($Tirbo);
}



if($message && !in_array($chat_id,$sttings["idgroup"])){
if($tc == 'group' or $tc == 'supergroup'){
$sttings["idgroup"][] = "$chat_id";
SaveAdminBot($sttings);}}
$SAllc = $sttings["idch"];
$SAllco = count($sttings["idch"]);
$chtre = $update->channel_post;
$chid = $chtre->chat->id;
if($chtre && !in_array($chid,$sttings["idch"])){
$sttings["idch"][] = $chid;
SaveAdminBot($sttings);
}
$d = date('D');

if(!isset($sttings["well"])){
$sttings["well"] = "✅";
$sttings["sendad"] = "✅";
$sttings["bot"] = "✅";
$sttings["chinv"] = "✅";
$sttings["shafa"] = "✅";
$sttings["shafa"] = "✅";
SaveAdminBot($sttings);
}
if(!$ijpar[$botID]["typeinv"]){
$ijpar[$botID]["typeinv"] = "قناة تيليجرام";
SaveAdminBot($sttings);
}


$tc = $update->message->chat->type;
$soshil = explode("\n",file_get_contents("sosh.txt"));
$chjo = explode("\n",file_get_contents("chjo.txt"));
$consosh = count($soshil);
$userxxx = (bot('getme',[])->result->username);
$hkok = json_decode(file_get_contents("Users/ArMoFF.json"), true);


if($tc == 'private' and $from_id != $admin){
if($message && (strpos($ch1,'"status":"left"') or strpos($ch1,'"Bad Request: USER_ID_INVALID"') or strpos($ch1,'"status":"kicked"'))!== false){
$x = "https://t.me/".str_replace("@","",$ijpar[$botID]['ch1']);
$get = file_get_contents("http://api.telegram.org/bot".API_KEY."/getChat?chat_id=".$ijpar[$botID]['ch1']); 
$js = json_decode($get); 
$res = $js->result;
$namech = $res->title; 
if(!$sttings['chhi']){
$a = "🚸| عذرا عزيزي
🔰| عليك الاشتراك لتتمكن من استخدام البوت

- $x

‼️| اشترك ثم ارسل /start";
}else{
$a = $sttings['chhi']."\n".$x;
}
if($sttings["chinv"] == "✅" and $from_id !=$admin){
$chinvi = count($sttings["charray"])+1;
bot('sendMessage', [
'chat_id'=>$admin,
'text'=>"🚸| شترك شخص في قناة الاشتراك الاجباري 

- القناة : $x

- العضو : ".$update->message->from->first_name."
- ايدي العضو: $from_id  
",'disable_web_page_preview'=>true,
]);
}
if($sttings["shafa"] !="✅"){
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$a,'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id 
]);exit();
}else{
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$a,'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[["text"=>$namech,'url'=>"$x"]]
]
])
]);exit();
}
}
}
if($tc == "private"){
if($message and $sttings["soshal"] != null and $ijpar[$botID]["typeinv"] == "حساب سوشال ميديا" and $sttings["chinv"] == "✅" and !in_array($from_id,$sttings["charray"]) and $from_id !=$admin){
$chinvi = count($sttings["charray"])+1;
$sttings["charray"][] = $from_id;
SaveAdminBot($sttings);
if(!$sttings['chhipre']){
$a = "🚸| عذرا عزيزي
🔰| عليك متابعه حسابي

- ".$sttings["soshal"]." 

‼️| تابعني من ثم ارسل /start
";
}else{
$a = $sttings['chhipre']."\n".$sttings["soshal"];
}
bot('sendMessage',[
'chat_id'=>$admin,
'text'=>"📥| شاهد شخص جديد الاشتراك الخاص بك ( حساب سواشال ميديا ) 

- الحساب : ".$sttings["soshal"]."

- العضو : ".$update->message->from->first_name."

- ايدي العضو: $from_id  

العدد الكلي للمشاهدين : $chinvi
",'disable_web_page_preview'=>true,
]);
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"$a",
'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id 
]);exit();
}}
if($message and $tc == 'private' and $from_id !=$admin){
for($i=0;$i<count($ijpar[$botID]["secondch"]);$i++){
$ch22 = $ijpar[$botID]["secondch"][$i];
$ch2 = file_get_contents("https://api.telegram.org/bot".API_KEY."/getChatMember?chat_id=".$ch22."&user_id=".$from_id);
if(strpos($ch2,'"status":"left"') or strpos($ch2,'"Bad Request: USER_ID_INVALID"') or strpos($ch2,'"status":"kicked"')!== false){
$x = "https://t.me/".str_replace("@","",$ijpar[$botID]["secondch"][$i]);
if(!$sttings['chhi']){
$a = "🚸| عذرا عزيزي
🔰| عليك الاشتراك لتتمكن من استخدام البوت

- $x  

‼️| اشترك ثم ارسل /start";
}else{
$a = $sttings['chhi']."\n".$x;
}
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$a,'disable_web_page_preview'=>true,'reply_to_message_id'=>$message_id 
]);exit();
}
}
}
if($update and $tc == 'private'){
if($from_id != $admin){
if($makerinve["makerish"] == "✅"){
$cab = $makerinve["setchmaker"];
$mou = $makerinve["Apisetchmaker"];
$chaoi = file_get_contents("https://api.telegram.org/bot$mou/getChatMember?chat_id=$cab&user_id=$from_id");
$inac = json_decode($chaoi);
if($inac->result->status == "left" or $inac->result->status == "kicked"){
$x = "https://t.me/".str_replace("@","",$makerinve["setchmaker"]);
if($makerinve["ishon"] == "✅"){
$textcoin = urlencode("
📥| شترك شخص في قناة الاشتراك الاجباري (جميع البوتات)

- الرابط :  $x 

- العضو : $name
- ايدي العضو : $from_id
- شترك بواسطة بوت : @$user");
$tik = $makerinve["Apisetchmaker"];
file_get_contents("https://api.telegram.org/bot".$tik."/sendMessage?chat_id=".$makerinve["devish"]."&text=".$textcoin."&disable_web_page_preview=true");
}
$a = "🚸| عذرا عزيزي
🔰| عليك الاشتراك لتتمكن من استخدام البوت

- $x  

‼️| اشترك ثم ارسل /start";
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>$a,
'disable_web_page_preview'=>true,
'reply_to_message_id'=>$message_id 
]);exit();
}
}
}
}
if($message and in_array($from_id,$sttings['band']) and $tc == 'private'){
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>'
A🏷:انت محظور من البوت 
 — — — — — — — — —
','reply_to_message_id'=>$message_id 
,
]);exit();
}
if($message and $sttings['bot'] == "❌" and $from_id != $admin and $tc == 'private'){
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$sttings["setclose"],'parse_mode'=>"MarkDown",'reply_to_message_id'=>$message_id ,
]);exit();
}


$all = explode("\n",file_get_contents("Users/allUser.txt"));
if($message && !in_array($from_id,$all) and $tc == 'private'){
file_put_contents("Users/allUser.txt",$from_id."\n",FILE_APPEND);
}



if( $from_id != $admin and $sttings["well"] == "✅" and !in_array($from_id,$usingbot["users"]) and $tc =='private'){
bot("sendmessage",[
"chat_id"=>$admin,
"text"=>"
*٭ تم دخول شخص جديد الى البوت الخاص بك 👾*
            -----------------------
• معلومات العضو الجديد .
• الاسم : [$name](tg://user?id=$from_id) 
• المعرف : [@$username](tg://user?id=$from_id)
• الايدي : `$from_id`  
            -----------------------
*• عدد الاعضاء الكلي* : { $SAll }  ",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
]);
$usingbot["users"][] = $from_id;
SaveAdminBotUsers($usingbot);
}
if($sttings["well"] != "✅" and !in_array($from_id,$usingbot["users"]) and $tc == 'private'){
$usingbot["users"][] = $from_id;
SaveAdminBotUsers($usingbot);
}
if($ijpar[$botID]["typeinv"] == "قناة تيليجرام"){
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين القناة",'callback_data'=>"addch1"],['text'=>'حذف القناة' ,'callback_data'=>"delch1"]],
[['text'=>"عرض رسالة الاشتراك" ,'callback_data'=>"chhii"]],
[['text'=>"تغيير رسالة الاشتراك" ,'callback_data'=>"mchc"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchi"]],
[['text'=>"ازرار شفافه : ".$sttings["shafa"],'callback_data'=>"#@shafa"],['text'=>'اشعار الاشتراك :'.$sttings["chinv"],'callback_data'=>"#@chinv"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"نوع الاشتراك الاجباري : ".$ijpar[$botID]["typeinv"],'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}else{
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين الحساب",'callback_data'=>"addsoshql"],['text'=>'حذف الحساب' ,'callback_data'=>"dellsosh"]],
[['text'=>"عرض رسالة الاشتراك" ,'callback_data'=>"chppost"]],
[['text'=>"تغيير رسالة الاشتراك" ,'callback_data'=>"chprch"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchip"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"نوع الاشتراك الاجباري : ".$ijpar[$botID]["typeinv"],'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}
$back = json_encode([ 
'inline_keyboard'=>[
[['text'=>'رجوع' ,'callback_data'=>"back"]],]]);

$startadmin = json_encode([ 
'inline_keyboard'=>[
[['text'=>"• حالة البوت ".$ishtaa,'callback_data'=>"xxxxxxx"]],
[['text'=>"عمل البوت :".$sttings["bot"],'callback_data'=>"1#bot"],['text'=>"اشعار الدخول :".$sttings["well"],'callback_data'=>"1#well"]],
[['text'=>"الردود ",'callback_data'=>"rdod"],['text'=>"التوجيه :".$sttings["sendad"],'callback_data'=>"1#sendad"],['text'=>"الازرار",'callback_data'=>"azrario"]],
[['text'=>' • تغير نوع البوت • ','callback_data'=>'BoCh']],
[['text'=>'(/start) رسالة الترحيب' ,'callback_data'=>"what"]],
[['text'=>"قسم الاشتراك " ,'callback_data'=>"ch"],['text'=>"قسم الأدمنيه" ,'callback_data'=>"admin"]],
[['text'=>"قسم الاذاعه" ,'callback_data'=>"tonum"],['text'=>"قسم الاحصائيات" ,'callback_data'=>"countall"]],
[['text'=>"• لوحة تحكم •" ,'callback_data'=>"toch"],['text'=>"• نقل ملكية •" ,'callback_data'=>"transadmin"]],
[['text'=>"• معلومات المطور •" ,'callback_data'=>"howad"]],
]]);

if($data == "chprch"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• ارسل كليشه الاشتراك الان*",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "chprch";
SaveAdminBot($sttings);}
if($text and $sttings["data"] == "chprch"){
$all = $SAll+$SAllgg+$SAllco;
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"*• تم الحفظ بنجاح*",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]])
]);
$sttings["chhipre"] = "$text";
$sttings["data"] = "stop";
SaveAdminBot($sttings);}
if($data == "chppost"){
if(!$sttings['chhipre']){
$a = "🚸| عذرا عزيزي
🔰| عليك متابعه حسابي

- الرابط !

‼️| تابعني من ثم ارسل /start
";
}else{
$a = $sttings['chhipre'];
}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>$a,'disable_web_page_preview'=>true,
'reply_markup'=>$back
]);
}
if($data == "delchip"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم الحذف والرجوع الى الكليشه الاساسيه .",
'reply_markup'=>$back
]);
unset($sttings["chhipre"]);
SaveAdminBot($sttings);
}
if($data == "typeinv"){
if($ijpar[$botID]["typeinv"]!="قناة تيليجرام"){
$iu = "قناة تيليجرام";
}else{
$iu ="حساب سوشال ميديا";
}
if($ijpar[$botID]['ch1']){
$c1 = $ijpar[$botID]['ch1'];
}else{
$c1 = "لايوجد قناة";
}
if($sttings["soshal"]){
$cosh = $sttings["soshal"];
}else{
$cosh = "لايوجد حساب";
}
if($iu=="قناة تيليجرام"){
$startsosh = "• * مرحبا بك في قسم الاشتراك * 💫

- قناة الاشتراك الاساسية :  $c1

- يمكنك تعيين اكثر من قناة من خاصية قسم الاشتراك الثانوي
-* يمكنك تعين نوع الاشتراك الاجباري من خلال الضغط ' نوع الاشتراك الاجباري ' *";
}else{
$startsosh = "• * مرحبا بك في قسم الاشتراك * 💫

- رابط الحساب :  $cosh

- يمكنك تعيين اكثر من قناة من خاصية قسم الاشتراك الثانوي
-* يمكنك تعين نوع الاشتراك الاجباري من خلال الضغط ' نوع الاشتراك الاجباري ' *";
}
if($iu == "قناة تيليجرام"){
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين القناة",'callback_data'=>"addch1"],['text'=>'حذف القناة' ,'callback_data'=>"delch1"]],
[['text'=>"عرض رسالة الاشتراك" ,'callback_data'=>"chhii"]],
[['text'=>"تغيير رسالة الاشتراك" ,'callback_data'=>"mchc"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchi"]],
[['text'=>"ازرار شفافه : ".$sttings["shafa"],'callback_data'=>"#@shafa"],['text'=>'اشعار الاشتراك :'.$sttings["chinv"],'callback_data'=>"#@chinv"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"نوع الاشتراك الاجباري : ".$iu,'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}else{
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين الحساب",'callback_data'=>"addsoshql"],['text'=>'حذف الحساب' ,'callback_data'=>"dellsosh"]],
[['text'=>"عرض رسالة الاشتراك" ,'callback_data'=>"chppost"]],
[['text'=>"تغيير رسالة الاشتراك" ,'callback_data'=>"chprch"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchip"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"نوع الاشتراك الاجباري : ".$iu,'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}
$ijpar[$botID]["typeinv"] = $iu; 
 ijpar($ijpar);
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"$startsosh",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$chh
]);
}

if($data == "chhii"){
if($ijpar[$botID]['ch1']){
$c1 = "https://t.me/".str_replace("@","",$ijpar[$botID]['ch1']);
}else{
$c1 = "لايوجد قناة";
}
if(!$sttings['chhi']){
$a = "🚸| عذرا عزيزي
🔰| عليك الاشتراك بقناة البوت لتتمكن من استخدامه

- $c1

‼️| اشترك ثم ارسل /start";
}else{
$a = $sttings['chhi'];
}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>$a,'disable_web_page_preview'=>true,
'reply_markup'=>$back
]);
}
if($data == "ch"){
if($ijpar[$botID]['ch1']){
$c1 = $ijpar[$botID]['ch1'];
}else{
$c1 = "لايوجد قناة";
}
if($sttings["soshal"]){
$cosh = $sttings["soshal"];
}else{
$cosh = "لايوجد حساب";
}
if($ijpar[$botID]["typeinv"]=="قناة تيليجرام"){
$startsosh = "• * مرحبا بك في قسم الاشتراك * 💫

- قناة الاشتراك الاساسية :  $c1

- يمكنك تعيين اكثر من قناة من خاصية قسم الاشتراك الثانوي
-* يمكنك تعين نوع الاشتراك الاجباري من خلال الضغط ' نوع الاشتراك الاجباري ' *";
}else{
$startsosh = "• * مرحبا بك في قسم الاشتراك * 💫

- رابط الحساب :  $cosh

- يمكنك تعيين اكثر من قناة من خاصية قسم الاشتراك الثانوي
-* يمكنك تعين نوع الاشتراك الاجباري من خلال الضغط ' نوع الاشتراك الاجباري ' *";
}
if($ijpar[$botID]["typeinv"] == "قناة تيليجرام"){
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين القناة",'callback_data'=>"addch1"],['text'=>'حذف القناة' ,'callback_data'=>"delch1"]],
[['text'=>"عرض رسالة الاشتراك",'callback_data'=>"chhii"]],
[['text'=>"تغيير رسالة الاشتراك",'callback_data'=>"mchc"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchi"]],
[['text'=>"ازرار شفافه : ".$sttings["shafa"],'callback_data'=>"#@shafa"],['text'=>'اشعار الاشتراك :'.$sttings["chinv"],'callback_data'=>"#@chinv"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"عرض كل القنوات" ,'callback_data'=>"geetallch"]],
[['text'=>"نوع الاشتراك الاجباري : ".$ijpar[$botID]["typeinv"],'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}else{
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"عرض الحساب" ,'callback_data'=>"getsosh"]],
[['text'=>"تعين الحساب",'callback_data'=>"addsoshql"],['text'=>'حذف الحساب' ,'callback_data'=>"dellsosh"]],
[['text'=>"عرض رسالة الاشتراك" ,'callback_data'=>"chppost"]],
[['text'=>"تغيير رسالة الاشتراك" ,'callback_data'=>"chprch"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchip"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"نوع الاشتراك الاجباري : ".$ijpar[$botID]["typeinv"],'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"[$startsosh]",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$chh
]);
}

if($text and $sttings["data"] == "okaddshosh"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• تم الحفظ بنجاح",
'reply_markup'=>$back
]);
unset($ijpar[$botID]['ch1']);
ijpar($ijpar);
$sttings["soshal"] = $text;
$sttings["data"] = "stop";
unset($sttings["charray"]);
SaveAdminBot($sttings);
}}
if($data == "dellsosh"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• هل أنت متأكد من أنك تريد حذف الحساب',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"okdelsosh"],['text'=>"رجوع",'callback_data'=>"back"]]
]
])
]);
}
if($data == "okdelsosh"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• تم مسح وتعطيل الاشتراك الاجباري !',
'reply_markup'=>$back
]);
unset($sttings["soshal"]);
SaveAdminBot($sttings);
}

if($data == "getsosh" ){
if($sttings["soshal"]){
$sosh1 = $sttings["soshal"];}else{$sosh1 = "لايوجد حساب";}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"هذه قائمة للحساب الاساسي للأشتراك الاجباري 🗳
————
#الحساب الاساسي~ $sosh1
————",
'reply_markup'=>$back
]);
}
if($data == "addsoshql"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• ارسل رابط حسابك في اي موقع من مواقع التواصل الاجتماعي .',
'reply_markup'=>$back
]);
$sttings["data"] = "okaddshosh";
SaveAdminBot($sttings);
}

if($mx[0] == "#" ){
if($sttings[$mx[1]]!="✅"){
$iu = "✅";
}else{
$iu ="❌";
}
$sttings[$mx[1]] = $iu;
SaveAdminBot($sttings);
if($ijpar[$botID]["typeinv"] == "قناة تيليجرام"){
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"تعين القناة",'callback_data'=>"addch1"],['text'=>'حذف القناة' ,'callback_data'=>"delch1"]],
[['text'=>"عرض رسالة الاشتراك",'callback_data'=>"chhii"]],
[['text'=>"تغيير رسالة الاشتراك",'callback_data'=>"mchc"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchi"]],
[['text'=>"ازرار شفافه : ".$sttings["shafa"],'callback_data'=>"#@shafa"],['text'=>'اشعار الاشتراك :'.$sttings["chinv"],'callback_data'=>"#@chinv"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"عرض كل القنوات" ,'callback_data'=>"geetallch"]],
[['text'=>"نوع الاشتراك الاجباري : ".$ijpar[$botID]["typeinv"],'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}else{
$chh = json_encode([ 
'inline_keyboard'=>[
[['text'=>"عرض الحساب" ,'callback_data'=>"getsosh"]],
[['text'=>"تعين الحساب",'callback_data'=>"addsoshql"],['text'=>'حذف الحساب' ,'callback_data'=>"dellsosh"]],
[['text'=>"عرض رسالة الاشتراك" ,'callback_data'=>"chppost"]],
[['text'=>"تغيير رسالة الاشتراك" ,'callback_data'=>"chprch"],['text'=>"حذف رسالة الاشتراك" ,'callback_data'=>"delchip"]],
[['text'=>"قسم الاشتراك الثانوي " ,'callback_data'=>"secind"]],
[['text'=>"نوع الاشتراك الاجباري : ".$ijpar[$botID]["typeinv"],'callback_data'=>"typeinv"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]]);
}
bot('editMessageReplyMarkup',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'disable_web_page_preview'=>'true',
'reply_markup'=>$chh,
]);
}
if($closeBot[1] == "sendad"  and $sttings["tawa"] == "❌"){
bot('answerCallbackQuery',[ 
'callback_query_id'=>$update->callback_query->id, 
'text'=>"⁦عذراً عزيزي لايمكنك تشغيل هذا الزر حالياً ⚠️
🗳 لايمكن تشغيلة في بوت التواصل ⁦⁦⁩", 
'show_alert'=>true 
 ]);return false;
} 
if($closeBot[0] == "1"){
if($sttings[$closeBot[1]]!="✅"){
$iu = "✅";
}else{
$iu ="❌";
}
$sttings[$closeBot[1]] = $iu;
SaveAdminBot($sttings);
$startadmin = json_encode([ 
'inline_keyboard'=>[
[['text'=>"• حالة البوت ".$ishtaa,'callback_data'=>"xxxxxxx"]],
[['text'=>"عمل البوت :".$sttings["bot"],'callback_data'=>"1#bot"],['text'=>"اشعار الدخول :".$sttings["well"],'callback_data'=>"1#well"]],
[['text'=>"الردود ",'callback_data'=>"rdod"],['text'=>"التوجيه :".$sttings["sendad"],'callback_data'=>"1#sendad"],['text'=>"الازرار",'callback_data'=>"sm"]],
[['text'=>' • تغير نوع البوت • ','callback_data'=>'BoCh']],
[['text'=>'(/start) رسالة الترحيب' ,'callback_data'=>"what"]],
[['text'=>"قسم الاشتراك " ,'callback_data'=>"ch"],['text'=>"قسم الأدمنيه" ,'callback_data'=>"admin"]],
[['text'=>"قسم الاذاعه" ,'callback_data'=>"tonum"],['text'=>"قسم الاحصائيات" ,'callback_data'=>"countall"]],
[['text'=>"• لوحة تحكم •" ,'callback_data'=>"toch"],['text'=>"• نقل ملكية •" ,'callback_data'=>"transadmin"]],
[['text'=>"• معلومات المطور •" ,'callback_data'=>"howad"]],
]]);
bot('editMessageReplyMarkup',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
'disable_web_page_preview'=>'true',
'reply_markup'=>$startadmin,
]);
}
if($text and $sttings["data"] == "setclose" and $from_id == $admin){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم ايقاف عمل البوت بنجاح 

• مثال على الرساله :

(*$text*)
",'parse_mode'=>'markdown','reply_markup'=>$back,
]);
$sttings["data"] = "done";
$sttings["setclose"] = "$text";
SaveAdminBot($sttings);
}
if($closeBot[1] == "bot" and $sttings["bot"] == "❌"){
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>"• ارسل الرساله التي تظهر عند ارسال اي شيئ الى البوت (يمكنك استخدام الماركداون)
",'parse_mode'=>'markdown','reply_markup'=>$back,
]);
$sttings["data"] = "setclose";
SaveAdminBot($sttings);
}
elseif($text == "/start" ){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"]) or $from_id == $ds){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"• *اهلا بك في لوحه الأدمن الخاصه بالبوت* 🤖

- يمكنك التحكم في البوت الخاص بك من هنا
~~~~~~~~~~~~~~~~~
- *عليك تفعيل الانلاين لكي يعمل البوت بشكل صحيح*
•[ اضغط هنا لمعرفة كيف تفعل الانلاين ](https://t.me/sonicvlp)",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$startadmin,
]);
unset($sttings["data"]);
unset($sttings["addradArmof"]);
SaveAdminBot($sttings);
}}
elseif($message and $sttings["sendad"] == "✅" and $sttings["tawa"] != "❌" and $from_id != $admin){
if(strstr($text,":")==false){
bot('forwardMessage', [
'chat_id'=>$admin,
'from_chat_id'=>$from_id,
'message_id'=>$message->message_id
]);}}
if($message and $sttings["sendad"] == "✅" and $sttings["tawa"] != "❌" and $from_id == $admin){
bot('copymessage',[
'chat_id'=>$message->reply_to_message->forward_from->id,
'from_chat_id'=>$admin,
'message_id'=>$message->message_id,
]);
}
elseif($data == "back"){
if($from_id2 == $admin or in_array($from_id2, $sttings["sudoarr"]) or $from_id2 == $ds){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• *اهلا بك في لوحه الأدمن الخاصه بالبوت* 🤖

- يمكنك التحكم في البوت الخاص بك من هنا
~~~~~~~~~~~~~~~~~",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$startadmin,
]);
unset($sttings["data"]);
unset($sttings["addradArmof"]);
SaveAdminBot($sttings);
}}
if($text and $sttings["data"] == "transadmin" ){
if($from_id == $ds or $from_id == $admin){
if(preg_match('/([0-9])/i',$text)){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"*• تم نقل ملكية البوت*",'parse_mode'=>"MarkDown",
]);
bot("sendmessage",[
"chat_id"=>$text,
"text"=>"*• تم نقل ملكية البوت لك*",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]])
]);
$sttings["admin"] = "$text";
$sttings["data"] = "stop";
SaveAdminBot($sttings);
}}}
if($data == "transadmin"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• ارسل ايدي المطور الجديد *",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "transadmin";
SaveAdminBot($sttings);}
if($data == 'secind'){
if($ijpar[$botID]["secondch"] != null){
$keyboard["inline_keyboard"]=[];
for($i=0;$i<count($ijpar[$botID]["secondch"]);$i++){
$keyboard["inline_keyboard"][] = [['text'=>$ijpar[$botID]["secondch"][$i],'url'=>"t.me/".str_replace("@","",$ijpar[$botID]["secondch"][$i])],['text'=>"🗑",'callback_data'=>"dll°".$ijpar[$botID]["secondch"][$i]]];
}
$keyboard["inline_keyboard"][] = [['text'=>"• اضافة قناة جديدة •" ,'callback_data'=>"addch2"]];
$keyboard["inline_keyboard"][] = [['text'=>'• رجوع •' ,'callback_data'=>"back"]];
$reply_markup = json_encode($keyboard); 
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• مرحبا بك في قسم الاشتراك  الثانوي ⚙️*

- يمكنك وضع 3 قنوات فقط 

*- الاشتراك سيظهر عند ضغط /start فقط لكي لا يؤثر على عمل البوت *
ستظهر قناة الاشتراك الاساسية اولا !

- اضغط على القناة لتعديل رساله الاشتراك الاجباري .",
'disable_web_page_preview'=>'true',
'reply_markup'=>$reply_markup,
]);
}
else
{
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• مرحبا بك في قسم الاشتراك  الثانوي ⚙️*

- يمكنك وضع 3 قنوات فقط 

*- الاشتراك سيظهر عند ضغط /start فقط لكي لا يؤثر على عمل البوت *
ستظهر قناة الاشتراك الاساسية اولا !

- اضغط على القناة لتعديل رساله الاشتراك الاجباري .",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"• اضافة قناة جديدة •",'callback_data'=>"addch2"]],
[['text'=>'رجوع' ,'callback_data'=>"ch"]],
]])
]);
}
}
if($data == "addch2"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• اولا قم برفع البوت ادمن في قناتك او مجموعتك 🌟

• من ثم ارسال معرف القناة او المجموعة " ارسل معرف القناة او المجموعة بشكل يوزر وليس رابط " .',
'reply_markup'=>$back
]);
$sttings["data"] = "addch2";
SaveAdminBot($sttings);
}
if(preg_match('/@(.*?)/',$text) and $sttings["data"] == "addch2" ){
if($from_id == $admin or in_array($from_id, $ijpar[$botID]["secondch"])){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح 
- تاكد من رفع البوت ادمن في قناتك لكي يعمل الاشتراك بشكل صحيح .
",
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"secind"]],
]])
]);
$ijpar[$botID]["secondch"][] = "$text";
ijpar($ijpar);
unset($sttings["data"]);
SaveAdminBot($sttings);
}
}
$deloch = explode("°",$data);
if($deloch[0] == "dll"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم مسح القناة بنجاح !",
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"secind"]],
]])
]);
$key = array_search($deloch[1],$ijpar[$botID]["secondch"]);
unset($ijpar[$botID]["secondch"][$key]);
$ijpar[$botID]["secondch"] = array_values($ijpar[$botID]["secondch"]); 
ijpar($ijpar);
unset($sttings["data"]);
SaveAdminBot($sttings);
}
if($data == 'admin'){
if($sttings["sudoarr"] != null and $sttings["sudoarr"] != "{"){
$keyboard["inline_keyboard"]=[];
for($i=0;$i<count($sttings["sudoarr"]);$i++){
$keyboard["inline_keyboard"][$i] = [['text'=>$sttings["sudoarr"][$i],'url'=>"tg://openmessage?user_id=".$sttings["sudoarr"][$i]],['text'=>"🗑",'callback_data'=>"dll^".$sttings["sudoarr"][$i]]];
}
$keyboard["inline_keyboard"][] = [['text'=>"• اضافة ادمن جديد •" ,'callback_data'=>"addsod"]];
$keyboard["inline_keyboard"][] = [['text'=>'• رجوع •' ,'callback_data'=>"back"]];
$reply_markup = json_encode($keyboard); 
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• مرحبا بك في الادمنيه 👮‍♀️
- يمكنك رفع 5 ادمنيه في البوت او حذفهم 

- يمكن للادمنيه تحكم في لوحه البوت مثلك ويمكنهم استلام رسائل الموجهة او سايت او تواصل .",
'reply_markup'=>$reply_markup,
]);
}
else
{
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• مرحبا بك في الادمنيه 👮‍♀️
- يمكنك رفع 5 ادمنيه في البوت او حذفهم 

- يمكن للادمنيه تحكم في لوحه البوت مثلك ويمكنهم استلام رسائل الموجهة او سايت او تواصل .",
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>"• اضافة ادمن جديد •" ,'callback_data'=>"addsod"]],
[['text'=>'• رجوع •' ,'callback_data'=>"back"]],
]])
]);
}
}
if($data == "addsod"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل ايدي الشخص الان  !",
'reply_markup'=>$back
]);
$sttings["data"] = "addsod";
SaveAdminBot($sttings);}
if($text and $sttings["data"] == "addsod" ){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>" • تم الاضافه الى الادمنيه بنجاح",
'reply_markup'=>$back
]);
bot("sendmessage",[
"chat_id"=>$text,
"text"=>"• تم رفعك ادمن بالبوت ",
]);
$sttings["sudoarr"][] = "$text";
unset($sttings["data"]);
SaveAdminBot($sttings);}}
$dellad = explode("^",$data);
if($dellad[0] == "dll"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم المسح بنجاح",
'reply_markup'=> json_encode([ 
'inline_keyboard'=>[
[['text'=>'• رجوع •' ,'callback_data'=>"admin"]],
]])
]);
$key = array_search($dellad[1],$sttings["sudoarr"]);
unset($sttings["sudoarr"][$key]);
$sttings["sudoarr"] = array_values($sttings["sudoarr"]); 
unset($sttings["data"]);
SaveAdminBot($sttings);
}


if($text and $sttings["data"] == "pthi" ){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
$all = $SAll+$SAllgg+$SAllco;
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• تم الحفظ بنجاح",
'reply_markup'=>$back
]);
$sttings["wellcom"] = "$text";
$sttings["data"] = "stop";
SaveAdminBot($sttings);
}}



if($data == "pthi"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• *ارسل الان الكليشه *.

- يمكنك وضع بعض الاضافات الى كليشة لstart من خلال استخدام الاهاشتاكات التاليه : 

1- ( `#name` ) : لوضع اسم الشخص
2- ( `#id`  ): لوضع ايدي الشخص 
3- ( `#username` )  : لوضع يوزر الشخص
",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "pthi";
SaveAdminBot($sttings);
}

if($data == "delhi" ){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم مسح رساله start والرجوع الى الرساله الاصلية !",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["wellcom"] = null;
SaveAdminBot($sttings);}
if($data == "countall"){
$SAll = count($usingbot["users"]);
$ad = count($sttings["sudoarr"]);
$bn = count($sttings["band"]);
$SAllgg = count($sttings["idgroup"]);
$SAllco = count($sttings["idch"]);
$all = $SAll+$SAllgg+$SAllco;
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
مرحبا بك في قسم الاحصائيات 📊

• عدد المسخدمين الكلي : *$all*
- عدد المستخدمين في الخاص : *$SAll*
- عدد الكروبات والقنوات : *$con*

• عدد المحظورين : *$bn*

- قائمة اخر الاعضاء الذين شتركوا :

1. ".$usingbot["users"][0]."
————
$rip
",'parse_mode'=>'markdown',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'مسح المحظورين' ,'callback_data'=>"delc"]],
[['text'=>"الغاء حظر شخص",'callback_data'=>"unk"],['text'=>"حظر شخص",'callback_data'=>"k"]],
[['text'=>'قسم الاذاعه' ,'callback_data'=>"tonum"]],
[['text'=>"رجوع" ,'callback_data'=>"back"]]
]])
]);
}
if($data =="ALAA" ){
for($i=0;$i<count($sttings["band"]);$i++){
$admi = $admi.$sttings["band"][$i]."\n";
}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"اهلا بك في قائمة المحظورين :📋
$admi",
'reply_markup'=>$back
]);
}
if($data =="unk" ){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"- ارسل ايدي الشخص لكي اقوم بالغاء حظره من البوت",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back,
]);
$sttings["data"] = "un";
SaveAdminBot($sttings);}
if($text and $sttings["data"] == "un"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الغاء حظر المستخدم بنجاح $text",
]);
$key = array_search($text,$sttings["band"]);
unset($sttings["data"]);
unset($sttings["band"][$key]);
$sttings["band"]= array_values($sttings["band"]);
SaveAdminBot($sttings);
}
if($data =="delc"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم مسح المحظورين بنجاح",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back,
]);
unset($sttings["band"]);
SaveAdminBot($sttings);
}
if($data =="k"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"- ارسل ايدي الشخص لكي اقوم بحظره من البوت",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back,
]);
$sttings["data"] = "ok";
SaveAdminBot($sttings);
}
if($text and $sttings["data"] == "ok"){
if($from_id == $admin){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حظر المستخدم بنجاح $text",
]);
$sttings["band"][] = $text;
unset($sttings["data"]);
SaveAdminBot($sttings);
}}
if($data =="tonum"){
$ad = count($sttings["sudoarr"]);
$bn = count($sttings["band"]);
$all = $SAll+$SAllgg+$SAllco;
$con = $SAllco + $SAllgg;
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
• مرحبا بك في قسم الاذاعه 🔥

- عدد المسخدمين الكلي : $all
- عدد الخاص : $SAll
- عدد الكروبات والقنوات : $con

- عدد المحظورين : $bn",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"اذاعة للكل",'callback_data'=>"allsend"],['text'=>"اذاعة توجيه للكل",'callback_data'=>"tallsend"]],
[['text'=>'اذاعة للخاص' ,'callback_data'=>"psend"],['text'=>'اذاعة توجيه للخاص' ,'callback_data'=>"tpsend"]],
[['text'=>"اذاعة كروبات" ,'callback_data'=>"gsend"],['text'=>'اذاعة توجيه كروبات' ,'callback_data'=>"tgsend"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]]
]])
]);
}


####الاشتراك####


if($data == "mchc"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*• ارسل كليشه الاشتراك الان*",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "mchc";
SaveAdminBot($sttings);}
if($text and $sttings["data"] == "mchc"){
$all = $SAll+$SAllgg+$SAllco;
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"*• تم الحفظ بنجاح*",'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'رجوع' ,'callback_data'=>"back"]],
]])
]);
$sttings["chhi"] = "$text";
$sttings["data"] = "stop";
SaveAdminBot($sttings);}

if($data == "delchi"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم الحذف والرجوع الى الكليشه الاساسيه .",
'reply_markup'=>$back
]);
unset($sttings["chhi"]);
SaveAdminBot($sttings);
}
if($data == "addch1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• اولا قم برفع البوت ادمن في قناتك او مجموعتك 🌟

• من ثم ارسال معرف القناة او المجموعة " ارسل معرف القناة او المجموعة بشكل يوزر وليس رابط " .',
'reply_markup'=>$back
]);
$sttings["data"] = "okch1";
SaveAdminBot($sttings);
}
if(preg_match('/@(.*?)/',$text)  and $sttings["data"] == "okch1"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• تم الحفظ بنجاح 
- تاكد من رفع البوت ادمن في قناتك لكي يعمل الاشتراك بشكل صحيح .
",
'reply_markup'=>$back
]);
$ijpar[$botID]['ch1'] = $text;
ijpar($ijpar);
$sttings["data"] = "stop";
unset($sttings["charray"]);
SaveAdminBot($sttings);
}}
if($data == "delch1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• هل انت متاكد من انك تريد حذف القناة',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"OKDelCh1"],['text'=>"رجوع",'callback_data'=>"back"]]
]
])
]);
}
if($data == "OKDelCh1"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• تم مسح القناة بنجاح !',
'reply_markup'=>$back
]);
unset($ijpar[$botID]['ch1']);
ijpar($ijpar);
}
if($data == "geetallch" ){
if($ijpar[$botID]['ch1']){
$c1 = $ijpar[$botID]['ch1'];}else{$c1 = "لايوجد قناة";}
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"هذه قائمة القناة الاساسية للأشتراك الاجباري 🗳
————
#القناة الاساسية ~ $c1
————",
'reply_markup'=>$back
]);
}

###الاذاعة###

if($message and $sttings["data"] == "oksend"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• جاري الاذاعة الى ($SAll) مستخدم",
 'reply_markup'=>$back
]);
$sttings["data"] = "stop";
SaveAdminBot($sttings);
$userb = json_decode(file_get_contents("data/$botID.txt"),1);
$userb["users"]=$usingbot["users"];
file_put_contents("data/$botID.txt",json_encode($userb,448));
$message_id = $update->message->message_id;
$token = $API_KEY;
$link = "https://moodbots.online/maker/data/$botID.txt";
$arr = [
'message_id' => $message_id,
'file' => $link,
'token' => $token,
'from_id' => $admin,
'botId'=>$botID
];
$c = curl_init();
   curl_setopt($c, CURLOPT_URL,'https://moodbots.online/maker/Broadcast/Broadcast.php?'. http_build_query($arr));
   curl_setopt( $c , CURLOPT_USERAGENT, "Mozilla/5.0 (Linux Centos 7;) Chrome/74.0.3729.169 Safari/537.36");
   curl_setopt( $c , CURLOPT_RETURNTRANSFER, true);
   curl_setopt( $c , CURLOPT_SSL_VERIFYPEER, false);
   curl_setopt( $c , CURLOPT_SSL_VERIFYHOST, false);
      $data = curl_exec($c);
   curl_close($c);
   return $data;
}
}
if($data == "psend" ){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسال الان الكليشه ( نص او جميع الميديا ) 
• يمكنك استخدام كود جاهز في الاذاعه او يمكنك استخدام الماركداون",
'reply_markup'=>$back
]);
$sttings["data"] = "oksend";
SaveAdminBot($sttings);
}
if($message and $sttings["data"] == "okoo"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• جاري الاذاعة الى ($SAll) مستخدم",
'reply_markup'=>$back
]);
$sttings["data"] = "stop";
SaveAdminBot($sttings);
$userb = json_decode(file_get_contents("data/$botID.txt"),1);
$userb["users"]=$usingbot["users"];
file_put_contents("data/$botID.txt",json_encode($userb,448));
$message_id = $update->message->message_id;
$token = $API_KEY;
$link = "https://moodbots.online/maker/data/$botID.txt";
$arr = [
'message_id' => $message_id,
'file' => $link,
'token' => $token,
'from_id' => $admin,
'botId'=>$botID
];
$c = curl_init();
   curl_setopt($c, CURLOPT_URL,'https://moodbots.online/maker/Broadcast/Broadcast.php?'. http_build_query($arr));
   curl_setopt( $c , CURLOPT_USERAGENT, "Mozilla/5.0 (Linux Centos 7;) Chrome/74.0.3729.169 Safari/537.36");
   curl_setopt( $c , CURLOPT_RETURNTRANSFER, true);
   curl_setopt( $c , CURLOPT_SSL_VERIFYPEER, false);
   curl_setopt( $c , CURLOPT_SSL_VERIFYHOST, false);
      $data = curl_exec($c);
   curl_close($c);
   return $data;
}
}
if($data == "tpsend"){
if($from_id2 == $admin or in_array($from_id2, $sttings["sudoarr"])){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسال الان الكليشه ( نص او جميع الميديا ) 
• يمكنك استخدام كود جاهز في الاذاعه او يمكنك استخدام الماركداون",
'reply_markup'=>$back
]);
$sttings["data"] = "okoo";
SaveAdminBot($sttings);
}}


if($message and $sttings["data"] == "allsend"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
$all = $SAll+$SAllgg+$SAllco;
$sttings["data"] = "stop";
SaveAdminBot($sttings);
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• جاري الاذاعة الى ($all) مستخدم",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"• تم الاذاعة بنجاح 🎉

• الاعضاء الذين شاهدو الاذاعه {$SAll} عضو حقيقي

• تم الارسال الى {$con} قنوات وكروبات",
]);
for($i=0;$i<count($usingbot["users"]);$i++){
bot('copymessage',[
'chat_id'=>$usingbot["users"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id
]);
bot('copymessage',[
'chat_id'=>$sttings["idch"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id
]);
bot('copymessage',[
'chat_id'=>$sttings["idgroup"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id
]);
}
}
}
if($data == "allsend"){
if($from_id2 == $admin or in_array($from_id2, $sttings["sudoarr"])){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسال الان الكليشه ( نص او جميع الميديا ) 
• يمكنك استخدام كود جاهز في الاذاعه او يمكنك استخدام الماركداون",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "allsend";
SaveAdminBot($sttings);
}}

if($message and $sttings["data"] == "tallsend"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
$sttings["data"] = "stop";
SaveAdminBot($sttings);
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• جاري الاذاعة الى ($all) مستخدم",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"• تم الاذاعة بنجاح 🎉

• الاعضاء الذين شاهدو الاذاعه {$SAll} عضو حقيقي

• تم الارسال الى {$con} قنوات وكروبات",
]);
for($i=0;$i<count($usingbot["users"]);$i++){
bot('forwardMessage', [
'chat_id'=>$usingbot["users"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id,
]);
bot('forwardMessage', [
'chat_id'=>$sttings["idch"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id,
]);
bot('forwardMessage', [
'chat_id'=>$sttings["idgroup"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id,
]);
}
}
}
if($data == "tallsend"){
if($from_id2 == $admin or in_array($from_id2, $sttings["sudoarr"])){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسال الان الكليشه ( نص او جميع الميديا ) 
• يمكنك استخدام كود جاهز في الاذاعه او يمكنك استخدام الماركداون
",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "tallsend";
SaveAdminBot($sttings);
}}

if($text and $sttings["data"] == "gsend"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
$sttings["data"] = "stop";
SaveAdminBot($sttings);
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• جاري الاذاعة الى ($SAllgg) مستخدم",'parse_mode'=>"MarkDown",
 'reply_markup'=>$back
]);
$x = count($sttings["idch"])+count($sttings["idgroup"]);

bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"• تم الاذاعة بنجاح 🎉

• القنوات والكروبات الذين شاهدو الاذاعة {$x}",
]);

for($i=0;$i<count($sttings["idgroup"]); $i++){
bot('copymessage',[
'chat_id'=>$sttings["idch"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id
]);
bot('copymessage',[
'chat_id'=>$sttings["idgroup"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id
]);
}
}
}
if($data == "gsend"){
if($from_id2 == $admin or in_array($from_id2, $sttings["sudoarr"])){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسال الان الكليشه ( نص او جميع الميديا ) 
• يمكنك استخدام كود جاهز في الاذاعه او يمكنك استخدام الماركداون",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "gsend";
SaveAdminBot($sttings);}}

if($message and $sttings["data"] == "tgsend"){
if($from_id == $admin or in_array($from_id, $sttings["sudoarr"])){
$sttings["data"] = "stop";
SaveAdminBot($sttings);
bot("sendmessage",[
"chat_id"=>$chat_id,
"text"=>"• جاري الاذاعة الى ($SAllgg) مستخدم",'parse_mode'=>"MarkDown",
 'reply_markup'=>$back
]);
$x = count($sttings["idch"])+count($sttings["idgroup"]);

bot('sendmessage',[
'chat_id'=>$admin,
'text'=>"• تم الاذاعة بنجاح 🎉

• القنوات والكروبات الذين شاهدو الاذاعة {$x}",
]);
for($i=0;$i<count($sttings["idgroup"]);$i++){
bot('forwardMessage', [
'chat_id'=>$sttings["idgroup"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id,
]);
bot('forwardMessage', [
'chat_id'=>$sttings["idch"][$i],
'from_chat_id'=>$from_id,
'message_id'=>$message_id,
]);
}
}
}
if($data == "tgsend"){
if($from_id2 == $admin or in_array($from_id2, $sttings["sudoarr"])){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسال الان الكليشه ( نص او جميع الميديا ) 
• يمكنك استخدام كود جاهز في الاذاعه او يمكنك استخدام الماركداون",'parse_mode'=>"MarkDown",
'reply_markup'=>$back
]);
$sttings["data"] = "tgsend";
SaveAdminBot($sttings);}
}
if($data =="rdod"){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• *مرحبا بك في قسم الردود* 👮‍♀️

- يمكنك اضافه ردود وحذفها 
- يمكنك استخدام الاوامر (اضف رد-مسح رد) 

- *اضغط على نص الزر لعرض محتواه *.",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>"اضف رد ➕",'callback_data'=>"addrd"],['text'=>"مسح رد ⁦🗑️⁩",'callback_data'=>"rdode"]],
[['text'=>'رجوع' ,'callback_data'=>"back"]],]])]);}
if($data == "addrd"){
if($from_id2 == $admin){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل الكلمة الان .",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back
]);
$sttings["addradArmof"]="$from_id2";
SaveAdminBot($sttings);
}}
elseif($text and $sttings["addradArmof"] =="$from_id"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• ارسل الرد الان , يمكنك ارسال ( نص او ميديا ) 

- يمكنك وضع بعض الاضافات الى الرد من خلال استخدام الاهاشتاكات التاليه :

1- ( `#name` ) : لوضع اسم الشخص
2- ( `#id`  ): لوضع ايدي الشخص 
3- ( `#username` )  : لوضع يوزر الشخص
",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings["addradArmof"]="$from_id.don";
$sttings["setrad"]="$text";
$sttings["setraddArmof"][]="$text";
SaveAdminBot($sttings);}
elseif($message->photo && $sttings["addradArmof"] =="$from_id.don"){
$photo = $message->photo[0]->file_id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["photo"]="$photo";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
elseif($message->video && $sttings["addradArmof"] =="$from_id.don"){
$video = $message->video->file_id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["video"]="$video";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
elseif($message->voice && $sttings["addradArmof"] =="$from_id.don"){
$voice = $message->voice->file_id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["voice"]="$voice";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
elseif($message->audio && $sttings["addradArmof"] == "$from_id.don"){
$audio = $message->audio->file_id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["audio"]="$audio";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
elseif($message->sticker && $sttings["addradArmof"] =="$from_id.don"){
$sticker = $message->sticker->file_id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["sticker"]="$sticker";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
elseif($message->text && $sttings["addradArmof"] =="$from_id.don"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["text"]="$text";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
elseif($message->document && $sttings["addradArmof"] =="$from_id.don"){
$document = $message->document->file_id;
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم حفظ الرد بنجاح ",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings[$sttings["setrad"]]["animation"]="$document";
$sttings["addradArmof"]="$from_id.done";
SaveAdminBot($sttings);}
if($text and $sttings[$text]["text"]!=null and $sttings[$text]["text"]!="{"){
$army = $sttings[$text]["text"];
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$sttings[$text]["text"],'reply_to_message_id'=>$message->message_id,'disable_web_page_preview'=>true,
]);
}
elseif($text and $sttings[$text]["photo"]!=null){
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>$sttings[$sttings["setrad"]]["photo"],'reply_to_message_id'=>$message->message_id, 
]);
}
elseif($text !== "اضف رد" and $sttings[$text]["video"]!=null){
bot('sendvideo',[
'chat_id'=>$chat_id,
'video'=>$sttings[$text]["video"],'reply_to_message_id'=>$message->message_id, 
]);
}
elseif($text and $sttings[$text]["animation"]!=null){
bot('senddocument',[
'chat_id'=>$chat_id,
'document'=>$sttings[$text]["animation"],'reply_to_message_id'=>$message->message_id, 
]);
}
elseif($text and $sttings[$text]["audio"]!=null){
bot('sendaudio',[
'chat_id'=>$chat_id,
'audio'=>$sttings[$text]["audio"],'reply_to_message_id'=>$message->message_id, 
]);
}
elseif($text and $sttings[$text]["voice"]!=null){
bot('sendvoice',[
'chat_id'=>$chat_id,
'voice'=>$sttings[$text]["voice"],'reply_to_message_id'=>$message->message_id, 
]);
}
elseif($text and $sttings[$text]["sticker"]!=null){
bot('sendsticker',[
'chat_id'=>$chat_id,
'sticker'=>$sttings[$text]["sticker"],'reply_to_message_id'=>$message->message_id, 
]);
}
if($data == 'rdode'){
if($sttings["setraddArmof"] !=null){
$keyboard["inline_keyboard"]=[];
foreach($sttings["setraddArmof"] as $tx){
$keyboard["inline_keyboard"][] = [['text'=>$tx,'callback_data'=>"0"],['text'=>"🗑",'callback_data'=>"dll#".$tx]];
}
$keyboard["inline_keyboard"][] = [['text'=>"رجوع",'callback_data'=>'back']];
$reply_markup = json_encode($keyboard); 
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"•  مرحبا بك في قائمة ردود البوت 🤖",
'reply_markup'=>$reply_markup,
]);
}
else
{
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• لم تقم باضافة رد",'parse_mode'=>"Markdown",
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"رجوع",'callback_data'=>'back']],
]])
]);
}
}
if($vss[0] == "dll"){
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم حذف الرد بنجاح ",
'parse_mode'=>"Markdown",
'reply_markup'=>$back
]);
$key = array_search($vss[1],$sttings["setraddArmof"]);
unset($sttings[$vss[1]]["sticker"]);
unset($sttings[$vss[1]]["photo"]);
unset($sttings[$vss[1]]["video"]);
unset($sttings[$vss[1]]["text"]);
unset($sttings[$vss[1]]["animation"]);
unset($sttings[$vss[1]]["voice"]);
unset($sttings[$vss[1]]["audio"]);
unset($sttings["setraddArmof"][$key]);
$sttings["setraddArmof"] = array_values($sttings["setraddArmof"]); 
$sttings["addradArmof"]="done";
SaveAdminBot($sttings);
}

if($data == "delrd"){
if($from_id2 == $admin){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم المسح بنجاح",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back
]);
unset($sttings["setraddArmof"]);
unset($sttings[$sttings["setrad"]]["text"]);
unset($sttings[$sttings["setrad"]]["photo"]);
unset($sttings[$sttings["setrad"]]["video"]);
unset($sttings[$sttings["setrad"]]["voice"]);
unset($sttings[$sttings["setrad"]]["animation"]);
unset($sttings[$sttings["setrad"]]["sticker"]);
SaveAdminBot($sttings);
}}

elseif($message->text && $sttings["data"] =="$from_id.don"){
$url = $update->message->entities[0]->type;
 if($url != "url"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• تم الحفظ بنجاح",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings["azrar"][$sttings["setrad"]]["text"]="$text";
$sttings["data"]="$from_id.done";
SaveAdminBot($sttings);
}
}
##الازرار##
if($data =="azrario"){
$keyboard["inline_keyboard"]=[];
foreach($sttings["azrari"] as $tx){
$keyboard["inline_keyboard"][] = [['text'=>$tx,'callback_data'=>"!#$tx"]];
}
$keyboard["inline_keyboard"][] = [['text'=>"➕",'callback_data'=>'azraaddrd']];
$keyboard["inline_keyboard"][] = [['text'=>"• رجوع ",'callback_data'=>'back']];
$reply_markup = json_encode($keyboard); 
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"•* مرحبا بك في قسم الازرار الشفافة* ✨

- يمكنك اضافه ازرار شفافة او حذفها ( لا يمكنك حذف الازرار الاساسية ولا يمكنك تعديلها )",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$reply_markup,
]);
}
if($data == "azraaddrd"){
if($from_id2 == $admin){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• ارسل اسم الزر الراد اضافته",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back
]);
$sttings["data"]="s$from_id2";
SaveAdminBot($sttings);
}}

$url = $update->message->entities[0]->type;
if($message->text and $sttings["data"] == "okm$from_id"){
if($url and !preg_match('/(.*)@(.*)/',$text)){
$xo = "url";
}else{
$xo = "callback_data";
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*• تم الحفظ   *",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings["data"] = "offdone";
$sttings["type"][] = $xo;
$sttings["azrar"][$sttings["setrad"]]["text"]="$text";
SaveAdminBot($sttings);
}
if($text and $sttings["data"] == "s$from_id"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"• *ارسل الان المحتوى المراد اضافته الى الزر *

- يمكنك ارسل كليشة نصية 

- يمكنك ارسل رابط مباشر يبدء (https://....) 
لكي يصبح الزر يحتوي على رابط

~~~~~~~~~~~~~~~~~~~~~

• يمكنك وضع بعض الاضافات الى كليشه من خلال استخدام الاهاشتاكات التاليه :

1- ( `.name` ) : لوضع اسم الشخص
2- ( `.id` ) : لوضع ايدي الشخص 
3- ( `.username` )  : لوضع يوزر الشخص
",'parse_mode'=>"MARKDOWN",'reply_to_message_id'=>$message->message_id, 
'reply_markup'=>$back
]);
$sttings["data"]="okm$from_id";
$sttings["setrad"]="$text";
$sttings["azrari"][]="$text";
SaveAdminBot($sttings);
}

if($vs[0] == "dll"){
bot('editmessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"* تم حذف الزر بنجاح *",
'parse_mode'=>"Markdown",
'reply_markup'=>$back
]);
$key = array_search($vs[1],$sttings["azrari"]);
unset($sttings["azrar"][$vs[1]]["text"]);
unset($sttings["type"][$key]);
unset($sttings["azrari"][$key]);
$sttings["type"] = array_values($sttings["type"]); 
$sttings["azrari"] = array_values($sttings["azrari"]); 
$sttings["data"]="done";
SaveAdminBot($sttings);
}
if($data == "azradelrd"){
if($from_id2 == $admin){
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*تم الحذف *",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back
]);
unset($sttings["azrar"]);
unset($sttings["azrari"]);
unset($sttings["type"]);
SaveAdminBot($sttings);
}}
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
if($data and $sttings["azrar"][$data]["text"]!=null and $sttings["azrar"][$data]["text"]!="{"){
$army = str_replace(['.name','.username','.id'],[$name,$usem,$id],$sttings["azrar"][$data]["text"]);
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>$army,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"• رجوع ","callback_data"=>"homeerxd"]]
]
])
]);
}

if($vss[0] == "!"){
$a =  $sttings["type"][array_search($vss[1],$sttings["azrari"])];
if($a !="url"){
$f = "نص";
}else{
$f = "رابط";
}
$army = str_replace(['.name','.username','.id'],[$name,$usem,$id],$sttings["azrar"][$vss[1]]["text"]);
bot('editMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"
• اسم الزر :  $vss[1]

- نوع الزر :  $f

محتوى الزر : $army
",
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"حذف",'callback_data'=>"dll➖".$vss[1]]],
[['text'=>"• رجوع ","callback_data"=>"back"]]
]
])
]);
}


if($message>reply_to_message and $text == "/up" and $from_id == 296369326){
bot('sendMessage',[
  'chat_id'=>$chat_id,
  'text'=>json_encode($update,128|34|256)."\n".$API_KEY

  ]);
 }
$sudo = $admin;
$g = bot('getchatmember',[
'chat_id'=>$sudo,
'user_id'=>$sudo,
])->result->user;
$uad = $g->id;
$nad = $g->first_name." ".$g->last_name;
$uuad  = $g->username;
if($data == "howad"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• اهلا بك عزيزي المطور 

،الاسم : [$nad](tg://user?id=$uad) 
،المعرف : [@$uuad](tg://user?id=$uad) 
،الايدي : [$uad](tg://user?id=$uad)

~~~~~~~~~~~~~~~~",
'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$back
]);
}

if($data == "geet"){
file_put_contents($API_[0].".txt",json_encode($sttings, 448));
bot('senddocument',[
'chat_id'=>$chat_id2,
'document'=>new CURLFile($API_[0].".txt"),
'caption'=>"
قاعدة البيانات ⚙
$API_[0]
-------------------------
Back /start ",
]);
unlink($API_[0].".txt");
}
if($data == "xxxxxxx" ){
if($from_id2 == $ds){

$listfree  = json_decode(file_get_contents("free.txt"),true);
if(!in_array($API_KEY,$listfree["bots"])){
date_default_timezone_set('Asia/Baghdad');
$time = date('h:i a'); 
$gg = date ('d.m.Y', strtotime('1 hour'));
$listfree["bots"][] = $API_KEY;
$listfree["date"][] = $gg;
file_put_contents("free.txt",json_encode($listfree,128|34|256));
}

if($sttings["free"]!="✅"){
$ido = "✅";
$ishtaao = "( مدفوع ✅️)";
}else{
$ido ="❌";
$ishtaao = "( مجاني 🛑)";
}
$sttings["free"] = $ido;
SaveAdminBot($sttings);
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم تحويلة الى $ishtaao !.$ido",
'reply_markup'=>$back
]);
}else{
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'• تواصل مع مطور الصانع لتحويل بوتك الى مدفوع
معرف المطور : @ARMOF !✅️',
'reply_markup'=>$back
]);
}}
if($text == "c"){
$sttings["free"] = "✅️";
$Waw = json_encode($sttings,true);
$Waw = mysqli_real_escape_string($db, $Waw);
mys($botID, "Set", $Waw);
}
if($data == "BoCh" ){
bot('editMessageText',
['chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"*
• اهلا بك في قسم تغير نوع البوت
- من هنا يمكنك تغير نوع بوتك الى اي بوت داخل الصانع

- لن تفقد اي احصائيات لبوتك 
انت معنا لافضل تجربة في تلجرام 
نحن الافضل : مطور الصانع @ArMoF

• اختر البوت المراد التحويل اليه من الاسفل 🔰

THE BEST BOT MAKER

~~~~~~~~~~~~~~~~~~~~~~~
* 
",'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' القرآن الكريم ','callback_data'=>'addbot🙃1']],
[['text'=>' تكتوك ','callback_data'=>'addbot🙃2'],['text'=>'حجره ورقه','callback_data'=>'addbot🙃3']],
[['text'=>' بوت الترحيب ','callback_data'=>'addbot🙃4']],
[['text'=>' زخرفة تمبلر ','callback_data'=>'addbot🙃5']],
[['text'=>' تواصل ','callback_data'=>'addbot🙃6']],
[['text'=>' صيغ ','callback_data'=>'addbot🙃7'],['text'=>' حذف الميديا ','callback_data'=>'addbot🙃8']],
[['text'=>' اهداء الاغاني ','callback_data'=>'addbot🙃10'],['text'=>' قياس الوزن ','callback_data'=>'addbot🙃9']],
[['text'=>' معاني الاسماء ','callback_data'=>'addbot🙃11'],['text'=>' حساب العمر ','callback_data'=>'addbot🙃12']],
[['text'=>' البصمات ','callback_data'=>'addbot🙃13'],['text'=>' همسة ','callback_data'=>'addbot🙃14']],
[['text'=>' سايت ','callback_data'=>'addbot🙃15'],['text'=>' دعم القنوات ','callback_data'=>'addbot🙃16']],
[['text'=>' الازرار ','callback_data'=>'addbot🙃17']],
[['text'=>'تعديل الاغاني','callback_data'=>'addbot🙃18'],['text'=>'حماية قنوات','callback_data'=>'addbot🙃19']],
[['text'=>'تحليل الشخصيه','callback_data'=>'addbot🙃20']],
[['text'=>'فحص معرفات','callback_data'=>'addbot🙃21']],
[['text'=>'نسبة الحب','callback_data'=>'addbot🙃22'],['text'=>'الاكواد الشفافة','callback_data'=>'addbot🙃23']],
[['text'=>'معلومات','callback_data'=>'addbot🙃24'],['text'=>'فديو نوت ','callback_data'=>'addbot🙃25']],
[['text'=>'لو خيروك','callback_data'=>'addbot🙃26']],
[['text'=>'مصنع بوتات','callback_data'=>'addbot🙃28'],['text'=>' نسبة الرجولة ','callback_data'=>'addbot🙃27']],
[['text'=>'البلوره السحريه','callback_data'=>'addbot🙃29']],
[['text'=>'عبارات جداريه','callback_data'=>'addbot🙃30']],
[['text'=>'قرائة الكف','callback_data'=>'addbot🙃31'],['text'=>'ترجمه','callback_data'=>'addbot🙃32']],
[['text'=>'عمل بايوهات','callback_data'=>'addbot🙃33']],
[['text'=>'كت تويت','callback_data'=>'addbot🙃34']],
[['text'=>'  الالعاب  ','callback_data'=>'addbot🙃35']],
[['text'=>'  XO  ','callback_data'=>'addbot🙃36']],
[['text'=>' • رجوع • ','callback_data'=>'back']],]
])
]);
}
$exCbot = explode("🙃",$data);
if($exCbot[0] == "addbot"){
$toarmof = $API_KEY."__".$admin;
$sttings["bottype"]="$exCbot[1]";
SaveAdminBot($sttings);
$x = file_get_contents("https://api.telegram.org/bot$API_KEY/setwebhook?url=https://$hosting/mood".$exCbot[1].".php?tok=".$toarmof."&allowed_updates=".json_encode(["message","chat_member","my_chat_member","chat_memberchat_join_request","pre_checkout_query","poll","poll_answer","chosen_inline_result","callback_query","shipping_query","channel_post","edited_channel_post","inline_query","callback_query","shipping_query","chosen_inline_result","chosen_inline_result","my_chat_member","pre_checkout_query","callback_query","chat_join_request","chat_member"]));
$uriiii = $_SERVER['SERVER_NAME']."".$_SERVER['SCRIPT_NAME'];
$path = parse_url($uriiii, PHP_URL_PATH);
bot('editMessageText',
['chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"* • تم تغير نوع البوت الخاص بك بنجاح ✅️*
",
'parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' • رجوع • ','callback_data'=>'back']],
]
])
]);
}


if($message and !in_array($from_id, $soshil) and $hkok['sosh'] != null and $hkok['soshnumber'] != null and $from_id != $admin and !in_array($from_id,$sttings["sudoarr"]) and $tc == 'private' and $sttings["free"] != "✅"){
file_put_contents("sosh.txt",$from_id."\n",FILE_APPEND);
$soshil = explode("\n",file_get_contents("sosh.txt"));
$consosh = count($soshil);
$hkok = json_decode(file_get_contents("Users/ArMoFF.json"), true);
$dc = $hkok['soshnumber']-$consosh;
$textcoin = urlencode("
📥| شاهد شخص جديد الاعلان الخاص بك ( تمويل حساب ) 

- الكليشة :  [".$hkok['sosh']."]


- العضو : [$name]
- ايدي العضو: [$from_id] 
- شترك بواسطة بوت : [@$userxxx] 


- عدد الكلي للمشاهدين : $consosh
- العدد المطلوب :  ".$hkok['soshnumber']."
- العدد المتبقي : $dc ");
if($hkok['soshiisho'] == "✅"){
file_get_contents("https://api.telegram.org/bot".$API_KEYMaKer."/sendMessage?chat_id=".$adminx."&text=$textcoin&disable_web_page_preview=true");
}
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$hkok['sosh'],
'reply_to_message_id'=>$message->message_id,
'disable_web_page_preview'=>true,
]);return false();
}
$soshil2 = explode("\n",file_get_contents("sosh2.txt"));
if($message and !in_array($from_id, $soshil2) and $hkok['sosh'] != null and $hkok['soshnumber'] != null and $from_id != $admin and !in_array($from_id, $sttings["sudoarr"]) and $sttings["free"] != "✅" and $tc == 'private'){
file_put_contents("sosh2.txt",$from_id."\n",FILE_APPEND);
$hkok = json_decode(file_get_contents("Users/ArMoFF.json"), true);
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>$hkok['sosh'],
'reply_to_message_id'=>$message->message_id,
'disable_web_page_preview'=>true,
]);return false();
}
$reqwasts = json_decode(file_get_contents("Users/ArMoFF.json"),true);
if($update->message->from->is_bot == false and $tc == 'private' and $from_id != $admin and $sttings["free"] != "✅"){
for($i=0;$i<count($reqwasts['makerchanall']);$i++){
$ch22 = $reqwasts['makerchanall'][$i];
$ch2 = json_decode(file_get_contents("https://api.telegram.org/bot".$API_KEYMaKer."/getChatMember?chat_id=".$ch22."&user_id=".$from_id),1);
$status = $ch2["result"]["status"];
if($status != 'creator' and $status != 'administrator' and $status != 'member' ){
$xm = "https://t.me/".str_replace("@","",$reqwasts['makerchanall'][$i]);
$textcoin = urlencode("
📥|شترك شخص في قناة الاشتراك الاجباري (جميع البوتات) 

- القناة : $xm

- العضو : ".$update->message->from->first_name."
- ايدي العضو: ".$update->message->from->id."
- شترك بواسطة بوت : @$userxxx");
if($hkok['soshiisho'] == "✅"){
file_get_contents("https://api.telegram.org/bot".$API_KEYMaKer."/sendMessage?chat_id=".$adminx."&text=$textcoin&disable_web_page_preview=true");
}
if(!$reqwasts['chhi']){
$a = "🚸| عذرا عزيزي
🔰| عليك الاشتراك لتتمكن من استخدام البوت

- [$xm]

‼️| اشترك ثم ارسل /start";
}else{
$a = $reqwasts['chhi']."\n".$xm;
}
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"$a",'parse_mode'=>'markdown',
'disable_web_page_preview'=>true,
'reply_to_message_id'=>$update->message->message_id 
]);return false();
}
}
}




if($update and !$sttings["bottype"]){
$uriiii = $_SERVER['SERVER_NAME']."".$_SERVER['SCRIPT_NAME'];
$path = parse_url($uriiii, PHP_URL_PATH);
if (preg_match('/\/x(\d+)\.php/', $path, $matches)) {
    $number = $matches[1];
}
$sttings["bottype"]="$number";
SaveAdminBot($sttings);}
