<?php
require_once __DIR__ . '/legacy_guard.php';

require("function.php");
$first_name = $update->message->from->first_name;
require("admin.php");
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
$start = "- اهلا بك عزيزي $first_name، في بوت معاني الاسماء .
- ارسل اسمك وسيتم ارسال معنى اسمك بلكامل .
-------------";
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

في لوحه الاوامر ألخاصة لبوت معاني الاسماء
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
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

if($text == "/start"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>"markdown",
'disable_web_page_preview'=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}



if($text !="/start"){
$tet = $text;
 $api = file_get_contents("https://meaningnames.net/recipes-".urlencode($tet));
preg_match_all('#<h3>(.*?)<h3>#',$api,$r);

$x = json_encode(["1"=>html_entity_decode(str_replace(["</h3>","</div>","\r"],"",$r[0][1])),"2"=>html_entity_decode(str_replace(["</h3>","</div>","\r"],"",$r[0][0])),"3"=>html_entity_decode(str_replace(["</h3>","</div>","\r","(adsbygoogle = window.adsbygoogle || []).push({});"],"",$r[0][2]))],12|34|256);

$api = json_decode(strip_tags($x),1);
$res = $api["2"];
bot('sendphoto',[
'chat_id'=>$chat_id,
'photo'=>"https://meaningnames.net/recipes-".urlencode($text),
'caption'=>$api["1"]
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>$api["2"],
'reply_markup'=>json_encode([
'inline_keyboard'=>[[['text'=>"شارك البوت ♡",'switch_inline_query'=>"shere"]]]
])
]);exit();
}
$data     = $update->callback_query->data;
$inline   = $update->inline_query->query;
$id       = $update->inline_query->from->id;
$msg_id   = $update->inline_query->inline_message_id;
$username = $update->inline_query->from->username;
$cuser    = $update->callback_query->from->username;
$cid      = $update->callback_query->from->id;
if ($inline == "shere") {
    bot('answerInlineQuery',[
            'inline_query_id'=>$update->inline_query->id,    
            'results' => json_encode([[
                'type'=>'article',
                'id'=>base64_encode(rand(5,555)),
                'title'=>"اضغط هنا للمشاركة ✅",
             
'input_message_content'=>['parse_mode'=>'markdown','message_text'=>"
بوت معاني الاسماء 💞

"],
            'reply_markup'=>['inline_keyboard'=>[
                [
                ['text'=>'دخول للبوت ♡','url'=>"t.me/$user"]
                ],
             ]]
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
