<?php
require_once __DIR__ . '/legacy_guard.php';
 require("function.php");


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
$start = "*اهـلا بـك في بوت قرائه الكف» 💗
ارسـلي صـوره يدك اليـسرى
—————*";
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

في لوحه الاوامر ألخاصة لبوت  قرأة الكف
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}
$array = [
[['text'=>"$first_name 🧸","callback_data"=>".."]]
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
if($text == "/start"){
bot('sendMessage',[
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",'parse_mode'=>"markdown","disable_web_page_preview"=>true,
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
}
if($message->photo){
    bot('sendmessage',[
       'chat_id'=>$chat_id,
        'text'=>'اهلا بـك تم تحميل النتائج الرجاء اضغـط ع قرائه ',
         'reply_markup'=>json_encode([
          'inline_keyboard'=>[  
[['text'=>"قرائه",'callback_data'=>"®"]],
              ]
        ])
    ]);
}

if($data=="®"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/596",
'caption'=>'هـل هاذه الخطـوط مشابه الخطوط يدك »🤔',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"p1"]],
[['text'=>"لا",'callback_data'=>"©1"]],
]
])
]);
}
if($data=="©1"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/597",
'caption'=>'هـل هاذه الخطـوط مشابه الخطوط يدك »🤔',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"p2"]],
[['text'=>"لا",'callback_data'=>"©2"]],
]
])
]);
}
if($data=="©2"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/598",
'caption'=>'هـل هاذه الخطـوط مشابه الخطوط يدك »🤔',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"p3"]],
[['text'=>"لا",'callback_data'=>"©3"]],
]
])
]);
}
if($data=="©3"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/599",
'caption'=>'هـل هاذه الخطـوط مشابه الخطوط يدك »🤔',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"p4"]],
[['text'=>"لا",'callback_data'=>"©4"]],
]
])
]);
}
if($data=="©4"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/600",
'caption'=>'هـل هاذه الخطـوط مشابه الخطوط يدك »🤔',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"p5"]],
[['text'=>"لا",'callback_data'=>"©5"]],
]
])
]);
}
if($data=="©5"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/601",
'caption'=>'هـل هاذه الخطـوط مشابه الخطوط يدك »🤔',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>"نعم",'callback_data'=>"p6"]],
]
])
]);
}
if($data=="p1"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/602",
'caption'=>'انحناء خط القلب يخبرنا أن لديك مهارات كبيرة في جذب شخص من الجنس الآخر
ان كنت لطيف ومتسامح وديك مهارات قوية. إذا كنت ممارسة مهنة في حقل مثل وسائل الإعلام',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
}

if($data=="p2"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/602",
'caption'=>'أنت شخص متوازن من حيث الصحة، والوعي العقلي، والقدرة على التحمل والطاقة
يتوقع ان كنت لطيف ومتسامح وديك مهارات قوية. إذا كنت ممارسة مهنة في حقل مثل وسائل الإعلام، والعلاقات العامة',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
}

if($data=="p3"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/602",
'caption'=>'
هالة لديه الدفء الذي يجعل الناس يشعرون بالراحة والأمان عندما حولك. كنت تعطي ارتفاع الصدد إلى الحب.
لنا ان كنت واضحا في التفكير فرد، ومن المرجح أن تكون ناجحة في الحياة بسبب حكمتكم',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
}

if($data=="p4"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/602",
'caption'=>'انحناء خط القلب يخبرنا أنك لن تجد من السهل على التواصل والانفتاح على شريكك. هذا ومن المرجح أن يسبب مشاكل في حياتك العاطفية، وبالتالي يجب أن تحاول لتمويل الشريك الذي هو الفهم جدا.',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
}

if($data=="p5"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/602",
'caption'=>'مجموعة من خط الحياة يخبرك أنك عموما طيب القلب . وهو ما يعني أن قلبك هو في حالة صحية جيدة والدورة الدموية غير جيدة. وهذا يعني أيضا أنك حنون وتعاطفا مع الآخرين.',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
}

if($data=="p6"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendphoto',[
'chat_id'=>$chat_id2,
'photo'=>"https://t.me/kvfyxnh/602",
'caption'=>'وضوح الخط القلب يقول أنك شخص رومانسي جدا 
وتشير خط رأسك أن لديك ذاكرة قوية والتركيز. لقد تم المباركة مع قوة التركيز ويمكنك أن تركز على العمل لساعات طويلة دون الحصول على مشتتا',
'parse_mode'=>'MARKDOWN',
'disable_web_page_preview'=>'true',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
]
])
]);
}
if($message->reply_to_message->forward_from->id and $id == $admin){
    bot('sendmessage',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'text'=>$text
    ]);
}
if($message->voice){
    bot('sendvoice',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'voice'=>$message->voice->file_id,
    ]);
}
if($message->photo){
    bot('sendphoto',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'photo'=>$message->photo->file_id,
    ]);
}
if($message->document){
    bot('senddocument',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'document'=>$message->document->file_id,
    ]);
}
if($message->Sticker){
    bot('sendSticker',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'Sticker'=>$message->Sticker->file_id,
    ]);
}
if($message->video){
    bot('sendvideo',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'video'=>$message->video->file_id,
    ]);
}
if($message->audio){
    bot('sendaudio',[
       'chat_id'=>$message->reply_to_message->forward_from->id,
        'audio'=>$message->audio->file_id,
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