<?php
require_once __DIR__ . '/legacy_guard.php';

require("function.php");
require("admin.php");

$botID = $API_[0]; 
$sttingst = mysqli_fetch_assoc(mysqli_query($db,"SELECT * FROM bot WHERE userbot ='$botID'"));
if(!$sttingst){
    mysqli_query($db,"INSERT INTO bot(userbot,info) VALUES ('$botID','')");
}

$update = json_decode(file_get_contents('php://input'));
$message = $update->message;
$from_id = $message->from->id;
$chat_id = $message->chat->id;
$first_name = $message->from->first_name;
$username = $message->from->username;
$text = $message->text;
$chat_id2 = $update->callback_query->message->chat->id;
$data = $update->callback_query->data;
$message_id = $update->callback_query->message->message_id;
$sttings = json_decode(mys($botID, "Get"),true);

// --- تحديد المتغيرات للاستخدام العام ---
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

// --- رسالة الترحيب المعدلة لتيك توك فقط ---
if(!$sttings['wellcom']){
    $start = "*
أهلاً بك في بوت تحميل تيك توك 🎵

قم بإرسال رابط فيديو تيك توك وسأقوم بتحميله لك بدون علامة مائية فوراً.
*";
}else{
    $start = str_replace(['#name','#username','#id'],[$name,$usem,$id],$sttings['wellcom']);
}

// --- تجهيز المجلدات والأزرار ---
if(!is_dir('co')) {
 mkdir('co');
}
$array[] = [['text'=>"$name",'url'=>"t.me/$username"]]; // تأكد من وجود متغير user أو username صحيح
foreach($sttings["azrari"] as $key => $value){
    $a = $sttings["type"][$key];
    if($a == "callback_data"){
        $ar = $value;
    }else{
        $ar = $sttings["azrar"][$value]["text"];
    }
    $array[] = [['text'=>$value,$a=>$ar]];
}

// --- أوامر البداية ---
if($text == "/start"){
    bot('sendmessage',[
        'chat_id'=>$chat_id,
        'text'=>"$start
$makertext",
        'parse_mode'=>"MarkDown",'disable_web_page_preview'=>true,
        'reply_markup'=>json_encode([   
         'inline_keyboard'=>$array])
    ]);
}

if($data =="homeerxd"){
    bot('editMessageText',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id, // تصحيح المتغير من message_id2
        'text'=>$start."\n".$makertext,
        'parse_mode'=>"MarkDown",
        'disable_web_page_preview'=>'true',
        'reply_markup'=>json_encode([
            'inline_keyboard'=>$array
        ])
    ]);
}

// --- كلاس ودوال التيك توك ---
class TikTok
{
    private $links = [];

    public function __construct($url)
    {
        // قد تحتاج لتحديث التوكن أو الرابط إذا توقف المصدر عن العمل
        $get = json_decode(file_get_contents("https://tikdown.org/getAjax?url=" . urlencode($url) . "&_token=t4JdZ9etWtvCbI68c77THtVyYJEtEp4DrGg2Af8W"), true);
        if(isset($get['html'])){
            $ex = explode('href="', $get['html']);
            if(isset($ex[1])) array_push($this->links, explode('" name="download"', $ex[1])[0]);
            if(isset($ex[2])) array_push($this->links, explode('" name="download"', $ex[2])[0]);
        }
    }

    public function getLinks()
    {
        return ['links' => $this->links];
    }
}

function curl_request($url, $postData = [])
{
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HEADER, false);
    if ($postData) {
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
    }
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($curl, CURLOPT_TIMEOUT, 10);
    curl_setopt($curl, CURLOPT_ACCEPTTIMEOUT_MS, 10000);
    curl_setopt($curl, CURLOPT_ENCODING, 'gzip');

    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}

// --- معالجة روابط التيك توك ---
if(preg_match("/(.*?)tik(.*?)/",$text)){
    $url = $text;
    
    // إشعار بالانتظار
    $ok = bot('sendmessage',['chat_id'=>$chat_id,"text"=>"⏳️ جاري التحميل..."])->result->message_id;

    // محاولة الطريقة الأولى
    $tiktok = new TikTok($url);
    $f =  $tiktok->getLinks();

    // محاولة الطريقة الثانية (TikWM)
    $api = 'https://www.tikwm.com/api/';
    $tikUrl = $url;
    $postData = [
        'url' => $tikUrl,
        'hd' => 0   //input 1, get HD Video
    ];

    $response = curl_request($api . '?' . http_build_query($postData));
    $obj = json_decode($response);
    
    $link = null;
    if(isset($f["links"][0]) && $f["links"][0] != null){
        $link = $f["links"][0];
    } elseif (isset($obj->data->play)) {
        $link = $obj->data->play;
    }

    if($link){
        bot('sendvideo',[
            'chat_id'=>$chat_id,
            'video'=>$link,
            'caption'=>"*• تم الانتهاء من التحميل 🔰* \n بدون علامة مائية.",
            'parse_mode'=>"MarkDown",
            'disable_web_page_preview'=>true,
            'reply_markup'=>json_encode([
                'inline_keyboard'=>[[['text'=>"شارك البوت ♡",'switch_inline_query'=>"shere"]]]
            ])
        ]);
    } else {
        bot('sendmessage',[
            'chat_id'=>$chat_id,
            'text'=>"عذراً، لم أتمكن من تحميل هذا الفيديو. تأكد أن الرابط صحيح أو حاول مرة أخرى."
        ]);
    }

    // حذف رسالة الانتظار
    bot('deleteMessage',[
        'chat_id'=>$chat_id,
        'message_id'=>$ok
    ]);
}

// --- معالجة المشاركة (Inline Query) ---
$inline   = $update->inline_query->query;
if($inline == "shere") {
    bot('answerInlineQuery',[
            'inline_query_id'=>$update->inline_query->id,    
            'results' => json_encode([[
                'type'=>'article',
                'id'=>base64_encode(rand(5,555)),
                'title'=>"اضغط هنا للمشاركة ✅",     
                'input_message_content'=>['parse_mode'=>'markdown','message_text'=>"
بوت تحميل تيك توك 🎵
حمل فيديوهاتك المفضلة بدون علامة مائية وبأعلى جودة!
فقط أرسل الرابط.
———————"],
            'reply_markup'=>['inline_keyboard'=>[
                [
                ['text'=>'دخول للبوت ♡','url'=>"t.me/$username"] // تأكد من تعريف $username
                ],
             ]]
          ]])
        ]);
}

// --- قسم إعدادات رسالة الترحيب (Admin) ---
if($data == "what"){
    bot('editMessageText',[
        'chat_id'=>$chat_id2,
        'message_id'=>$message_id,
        'text'=>" • *مرحبا بك في قسم رسالة الترحيب* (/start) 🌾
- ستظهر هذه الرسالة عند ارسال (/start) الى البوت الخاص بك   

• رسالة الترحيب الحالية : 

`".$GLOBALS['start']."`",
        'parse_mode'=>"MarkDown",
        'disable_web_page_preview'=>'true',
        'reply_markup'=>json_encode([ 
            'inline_keyboard'=>[
                [['text'=>"تعيين الرسالة",'callback_data'=>"pthi"],['text'=>"مسح الرسالة",'callback_data'=>"delhi"]],
                [['text'=>"رجوع" ,'callback_data'=>"back"]]
            ]
        ])
    ]);
}
?>