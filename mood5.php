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
$start = "*‹ : ههلا قَلبي 🌳.
‹ : في بوت الزغرفة المتطور 🌳💖 .

‹ : يحتوي البوت على اقسام للزغرفة .
‹ : يمكنك الزغرفة باللغة العربية و الانكليزية 🌳 .

‹ : و يحتوي ايضا على قسم للتسلية يحتوي على اغاني و متحركات و ستيكرات و ستوريات 🎐 .

‹ :  رموز مميزة 🦋 .
‹ : بايوهات تلي و انستا 📜 .
‹ : اسماء جاهزة 📰 .*";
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

في لوحه الاوامر ألخاصة لبوت تحليل شخصية
*",
 'parse_mode'=>"MarkDown",
'disable_web_page_preview'=>'true',
'reply_markup'=>$toch
]);
}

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

$work = json_decode(file_get_contents("data/x.json"),1);
$work = json_decode(file_get_contents("data/x.json"),1);

$array = [
[['text'=>" ‹ : 𓏺 َِ𝗦َِ𝗠َِ𝗔َِ𝗜َِ𝗟 َِ𝗔َِ𝗡َِ𝗗 َِ𝗕َِ𝗘 َِ𝗛َِ𝗔َِ𝗣َِ𝗣َِ𝗬 🤍 : ›",'callback_data'=>"ss"]],
[['text'=>" ‹ : 𝗦َِ𝗽َِ𝗲َِ𝗰َِ𝗶َِ𝗮َِ𝗹 َِ𝗘َِ𝗻َِ𝗴َِ𝗹َِ𝗶َِ𝘀َِ𝗵  : ›",'callback_data'=>"edddn"]],
[['text'=>" ‹ : ࢪ࣪غِࢪفَةة عَࢪبَيَ : ›",'callback_data'=>'ar'],['text'=>"‹ࢪ࣪غِࢪفَهِ اެنِكَݪشِ ›",'callback_data'=>'en']],
[['text'=>' ‹ : كَتَاެبَة اެسِمِكَ بَاެݪكَۅٛࢪيَ 🥡  : ›','callback_data'=>'ko']],
[['text'=>' ‹ : اެݪࢪمِۅٛࢪ࣪ : ›','callback_data'=>'5']],
[['text'=>' ‹ :🩹 اެسِمِاެء جَاެهِࢪ࣪ةة : ›','callback_data'=>'asm'],['text'=>' ‹ :🪞 نِبَذِاެتَ جَاެهِࢪ࣪ة : ›','callback_data'=>'nob']],
[['text'=>'  ‹ : ࢪ࣪خِࢪفَةة اެࢪقِاެمِ : ›','callback_data'=>'numz']],
[['text'=>'  ‹ : بَاެيَۅٛ اެنِسِتَاެ 🎐: ›','callback_data'=>'11'],['text'=>' ‹ : بَاެيَۅٛ قِنِۅٛاެتَ تَݪيَ 📜 : ›','callback_data'=>'biotel']],
[['text'=>'‹ مَوِأّلَيِّدِ مَزِّغٌڒٍفِّة ›','callback_data'=>'age']],
[['text'=>'‹ :  𓏺حساެب اެݪعمࢪ : ›','callback_data'=>'agex']],
[['text'=>'‹ : اެۅٛاެمِࢪ اެݪتَࢪفَيَهِ : ›','callback_data'=>'mzid']]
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
if($text == '/start'){
bot('sendMessage', [
'chat_id'=>$chat_id,
'text'=>"$start
$makertext",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>$array
])
]);
$work["$chat_id"]['data'] = "done";
file_put_contents("data/x.json",json_encode($work));
}

if($data == "ss"){
bot('answerCallbackQuery',[
            'callback_query_id'=>$update->callback_query->id,
            'text'=>"‹ : : ›𓏺Ꭵ ᥣ᥆᥎ᥱ ᥡ᥆ᥙ ᥉᥆ ꪔᥙᥴɦ 💗‹ : : ›",'parse_mode'=>'markdown',
            'show_alert'=>true
]);
}
if(isset($update->callback_query)){
$callbackMessage = '';
var_dump(bot('answerCallbackQuery',[
'callback_query_id'=>$update->callback_query->id,
'text'=>$callbackMessage
]));
$chat_id2 = $update->callback_query->message->chat->id;
$message_id2 = $update->callback_query->message->message_id;
$data = $update->callback_query->data;
}

if($data == "stik"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
$stik = rand(78,1);
bot('sendsticker',[
 'chat_id'=>$chat_id2,
 'sticker'=>"https://t.me/mmllsgc/$stik",
 'caption'=>"*᭡︙  تم اختيار هذا الملصق لك .*",
   'parse_mode'=>'markdown',
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'𓏺مݪصق...᥉ƚᎥᥴƙᥱᖇ','callback_data'=>'stik']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "phot"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
$ph = rand(107,1);
bot('sendphoto',[
 'chat_id'=>$chat_id2,
 'photo'=>"https://t.me/LKKKKV/$ph",
 'caption'=>"*᭡︙  تم اختيار هذه الصوره لك .*",
   'parse_mode'=>'markdown',
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'صِۅٛࢪ...ρɦ᥆ƚ᥆','callback_data'=>'phot']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "film"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
$video = rand(78,1);
bot('sendvideo',[
 'chat_id'=>$chat_id2,
 'video'=>"https://t.me/LKKKKT/$video",
 'caption'=>"*᭡︙  تم اختيار هذا الفيد لك .*", 
 'parse_mode'=>'markdown',
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'فَيَدَيَۅٛ ⋯ ƒᎥᥣꪔ','callback_data'=>'film']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
$video = rand(2,100);
if($data == "23"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
$anim = rand(307,1);
bot('senddocument',[
 'chat_id'=>$chat_id2,
 'document'=>"https://t.me/mthrkar/$anim",
 'caption'=>"*᭡︙  تم اختيار هذا المتحركة لك .*", 
  'parse_mode'=>'markdown',
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'متحࢪڪأت ⋯ 𝗀Ꭵ𝖿','callback_data'=>'23']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "24"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
$voi = rand(580,1);
bot('sendvoice',[
 'chat_id'=>$chat_id2,
 'voice'=>"https://t.me/vvttvve/$voi",
 'caption'=>"*᭡︙  تم اختيار هذا الفويز لك .*", 
  'parse_mode'=>'markdown',
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'فۅٛيࢪ࣪ ⋯ ᥎᥆Ꭵᥴ𝖾','callback_data'=>'24']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "25"){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
$story = rand(379,1);
bot('sendvideo',[
 'chat_id'=>$chat_id2,
 'video'=>"https://t.me/storryr/$story",
 'caption'=>"*᭡︙  تم اختيار هذا الستوري لك .*",
 'parse_mode'=>'markdown',
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'ستۅٛࢪي ⋯ ᥎Ꭵძ𝖾᥆','callback_data'=>'25']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}

if($data == "5" ){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"ᾋ ᾌ ᾍ ᾎ ᾏ ᾐ ᾑ ᾒ ᾓ ᾔ ᾕ ᾖ ᾗ ᾘ ᾙ ᾚ ᾛ ᾜ ᾝ ᾞ ᾟ ᾠ ᾡ ᾢ ᾣ ᾤ ᾥ ᾦ ᾧ ᾨ ᾩ ᾪ ᾫ ᾬ ᾭ ᾮ ᾯ ᾰ ᾱ ᾲ ᾳ ᾴ ᾶ ᾷ Ᾰ Ᾱ Ὰ Ά ᾼ ᾽ ι ᾿ ῀ ῁ ῂ ῃ ῄ ῆ ῇ Ὲ Έ Ὴ Ή ῌ ῍ ῎ ῏ ῐ ῑ ῒ ΐ ῖ ῗ Ῐ Ῑ Ὶ Ί ῝ ῞ ῟ ῠ ῡ ῢ ΰ ῤ ῥ ῦ ῧ Ῠ Ῡ Ὺ Ύ Ῥ ῭ ΅ ` ῲ ῳ ῴ ῶ ῷ Ὸ Ό Ὼ Ώ ῼ ´ ῾ ῿                         ‌ ‍ ‎ ‏ ‐ ‑ ‒ – — ― ‖ ‗ ‘ ’ ‚ ‛ “ ” „ ‟ † ‡ • ‣ ․ ‥ … ‧       ‰ ‱ ′ ″ ‴ ‵ ‶ ‷ ‸ ‹ › ※ ‼️ ‽ ‾ ‿ ⁀ ⁁ ⁂ ⁃ ⁄ ⁅ ⁆ ⁇ ⁈ ⁉️ ⁊ ⁋ ⁌ ⁍ ⁎ ⁏ ⁐ ⁑ ⁒ ⁓ ⁔ ⁕ ⁖ ⁗ ⁘ ⁙ ⁚ ⁛ ⁜ ⁝ ⁞   ⁠ ⁡ ⁢ ⁣ ⁤ ⁥ ‌ ‌ ⁨ ⁩ ⁪ ⁫ ⁬ ⁭ ⁮ ⁯ ⁰ ⁱ ⁴ ⁵ ⁶ ⁷ ⁸ ⁹ ⁿ ₀ ₁ ₂ ₃ ₄ ₅ ₆ ₇ ₈ ₉ ₐ ₑ ₒ ₓ ₕ ₖ ₗ ₘ ₙ ₚ ₛ ₜ ₝ ₞ ₟ ₠ ₡ ₢ ₣ ₤ ₥ ₦ ₧ ₨ ₩ ₪ ₫ € ₭ ₮ ₯ ₰ ₱ ₲ ₳ ₴ ₵ ℀ ℁ ℂ ℃ ℄ ℅ ℆ ℇ ℈ ℉ ℊ ℋ ℌ ℍ ℎ ℏ ℐ ℑ ℒ ℓ ℔ ℕ № ℗ ℘ ℙ ℚ ℛ ℜ ℝ ℞ ℟ ℠ ℡ ™ ℣ ℤ ℥ Ω ℧ ℨ ℩ K Å ℬ ℭ ℮ ℯ ℰ ℱ Ⅎ ℳ ℴ ℵ ℶ ℷ ℸ ℹ️ ℺ ℻ ℼ ℽ ℾ ℿ ⅀ ⅁ ⅂ ⅃ ⅄ ⅅ ⅆ ⅇ ⅈ ⅉ ⅊ ⅋ ⅌ ⅍ ⅎ ⅏ ⅐ ⅑ ⅒ ⅓ ⅔ ⅕ ⅖ ⅗ ⅘ ⅙ ⅚ ⅛ ⅜ ⅝ ⅞ ↀ ↁ ↂ Ↄ ↉ ↊ ↋ ← ↑ → ↓ ↔️ ↕️ ↖️ ↗️ ↘️ ↙️ ↚ ↛ ↜ ↝ ↞ ↟ ↠ ↡ ↢ ↣ ↤ ↥ ↦ ↧ ↨ ↩️ ↪️ ↫ ↬ ↭ ↮ ↯ ↰ ↱ ↲ ↳ ↴ ↵ ↶ ↷ ↸ ↹ ↺ ↻ ↼ ↽ ↾ ↿ ⇀ ⇁ ⇂ ⇃ ⇄ ⇅ ⇆ ⇇ ⇈ ⇉ ⇊ ⇋ ⇌ ⇍ ⇎ ⇏ ⇐ ⇑ ⇒ ⇓ ⇔ ⇕ ⇖ ⇗ ⇘ ⇙ ⇚ ⇛ ⇜ ⇝ ⇞ ⇟ ⇠ ⇡ ⇢ ⇣ ⇤ ⇥ ⇦ ⇧ ⇨ ⇩ ⇪ ⇫ ⇬ ⇭ ⇮ ⇯ ⇰ ⇱ ⇲ ⇳ ⇴ ⇵ ⇶ ⇷ ⇸ ⇹ ⇺ ⇻ ⇼ ⇽ ⇾ ⇿ ∀ ∁ ∂ ∃ ∄ ∅ ∆ ∇ ∈ ∉ ∊ ∋ ∌ ∍ ∎ ∏ ∐ ∑ − ∓ ∔ ∕ ∖ ∗ ∘ ∙ √ ∛ ∜ ∝ ∞ ∟ ∠ ∡ ∢ ∣ ∤ ∥ ∦ ∧ ∨ ∩ ∪ ∫ ∬ ∭ ∮ ∯ ∰ ∱ ∲ ∳ ∴ ∵ ∶ ∷ ∸ ∹ ∺ ∻ ∼ ∽ ∾ ∿ ≀ ≁ ≂ ≃ ≄ ≅ ≆ ≇ ≈ ≉ ≊ ≋ ≌ ≍ ≎ ≏ ≐ ≑ ≒ ≓ ≔ ≕ ≖ ≗ ≘ ≙ ≚ ≛ ≜ ≝ ≞ ≟ ≠ ≡ ≢ ≣ ≤ ≥ ≦ ≧ ≨ ≩ ≪ ≫ ≬ ≭ ≮ ≯ ≰ ≱ ≲ ≳ ≴ ≵ ≶ ≷ ≸ ≹ ≺ ≻ ≼ ≽ ≾ ≿ ⊀ ⊁ ⊂ ⊃ ⊄ ⊅ ⊆ ⊇ ⊈ ⊉ ⊊ ⊋ ⊌ ⊍ ⊎ ⊏ ⊐ ⊑ ⊒ ⊓ ⊔ ⊕ ⊖ ⊗ ⊘ ⊙ ⊚ ⊛ ⊜ ⊝ ⊞ ⊟ ⊠ ⊡ ⊢ ⊣ ⊤ ⊥ ⊦ ⊧ ⊨ ⊩ ⊪ ⊫ ⊬ ⊭ ⊮ ⊯ ⊰ ⊱ ⊲ ⊳ ⊴ ⊵ ⊶ ⊷ ⊸ ⊹ ⊺ ⊻ ⊼ ⊽ ⊾ ⊿ ⋀ ⋁ ⋂ ⋃ ⋄ ⋅ ⋆ ⋇ ⋈ ⋉ ⋊ ⋋ ⋌ ⋍ ⋎ ⋏ ⋐ ⋑ ⋒ ⋓ ⋔ ⋕ ⋖ ⋗ ⋘ ⋙ ⋚ ⋛ ⋜ ⋝ ⋞ ⋟ ⋠ ⋡ ⋢ ⋣ ⋤ ⋥ ⋦ ⋧ ⋨ ⋩ ⋪ ⋫ ⋬ ⋭ ⋮ ⋯ ⋰ ⋱ ⋲ ⋳ ⋴ ⋵ ⋶ ⋷ ⋸ ⋹ ⋺ ⋻ ⋼ ⋽ ⋾ ⋿ ⌀ ⌁ ⌂ ⌃ ⌄ ⌅ ⌆ ⌇ ⌈ ⌉ ⌊ ⌋ ⌌ ⌍ ⌎ ⌏ ⌐ ⌑ ⌒ ⌓ ⌔ ⌕ ⌖ ⌗ ⌘ ⌙ ⌚️ ⌛️ ⌜ ⌝ ⌞ ⌟ ⌠ ⌡ ⌢ ⌣ ⌤ ⌥ ⌦ ⌧ ⌨️ 〈 〉 ⌫ ⌬ ⌭ ⌮ ⌯ ⌰ ⌱ ⌲ ⌳ ⌴ ⌵ ⌶ ⌷ ⌸ ⌹ ⌺ ⌻ ⌼ ⌽ ⌾ ⌿ ⍀ ⍁ ⍂ ⍃ ⍄ ⍅ ⍆ ⍇ ⍈ ⍉ ⍊ ⍋ ⍌ ⍍ ⍎ ⍏ ⍐ ⍑ ⍒ ⍓ ⍔ ⍕ ⍖ ⍗ ⍘ ⍙ ⍚ ⍛ ⍜ ⍝ ⍞ ⍟ ⍠ ⍡ ⍢ ⍣ ⍤ ⍥ ⍦ ⍧ ⍨ ⍩ ⍪ ⍫ ⍬ ⍭ ⍮ ⍯ ⍰ ⍱ ⍲ ⍳ ⍴ ⍵ ⍶ ⍷ ⍸ ⍹ ⍺ ⍻ ⍼ ⍽ ⍾ ⍿ ⎀ ⎁ ⎂ ⎃ ⎄ ⎅ ⎆ ⎇ ⎈ ⎉ ⎊ ⎋ ⎌ ⎍ ⎎ ⎏ ⎐ ⎑ ⎒ ⎓ ⎔ ⎕ ⎖ ⎗ ⎘ ⎙ ⎚ ⎛ ⎜ ⎝ ⎞ ⎟ ⎠ ⎡ ⎢ ⎣ ⎤ ⎥ ⎦ ⎧ ⎨ ⎩ ⎪ ⎫ ⎬ ⎭ ⎮ ⎯ ⎰ ⎱ ⎲ ⎳ ⎴ ⎵ ⎶ ⎷ ⎸ ⎹ ⎺ ⎻ ⎼ ⎽ ⎾ ⎿ ⏀ ⏁ ⏂ ⏃ ⏄ ⏅ ⏆ ⏇ ⏈ ⏉ ⏋ ⏌ ⏍ ⏎ ⏏️ ⏐ ⏑ ⏒ ⏓ ⏔ ⏕ ⏖ ⏗ ⏘ ⏙ ⏚ ⏛ ⏜ ⏝ ⏞ ⏟ ⏠ ⏡ ⏢ ⏣ ⏤ ⏥ ⏦ ␋ ␢ ␣ ① ② ③ ④ ⑤ ⑥ ⑦ ⑧ ⑨ ⑩ ⑪ ⑫ ⑬ ⑭ ⑮ ⑯ ⑰ ⑱ ⑲ ⑳ ⑴ ⑵ ⑶ ⑷ ⑸ ⑹ ⑺ ⑻ ⑼ ⑽ ⑾ ⑿ ⒀ ⒁ ⒂ ⒃ ⒄ ⒅ ⒆ ⒇ ⒈ ⒉ ⒊ ⒋ ⒌ ⒍ ⒎ ⒏ ⒐ ⒑ ⒒ ⒓ ⒔ ⒕ ⒖ ⒗ ⒘ ⒙ ⒚ ⒛ ⒜ ⒝ ⒞ ⒟ ⒠ ⒡ ⒢ ⒣ ⒤ ⒥ ⒦ ⒧ ⒨ ⒩ ⒪ ⒫ ⒬ ⒭ ⒮ ⒯ ⒰ ⒱ ⒲ ⒳ ⒴ ⒵ Ⓐ Ⓑ Ⓒ Ⓓ Ⓔ Ⓕ Ⓖ Ⓗ Ⓘ Ⓙ Ⓚ Ⓛ Ⓜ️ Ⓝ Ⓞ Ⓟ Ⓠ Ⓡ Ⓢ Ⓣ Ⓤ Ⓥ Ⓦ Ⓧ Ⓨ Ⓩ ⓐ ⓑ ⓒ ⓓ ⓔ ⓕ ⓖ ⓗ ⓘ ⓙ ⓚ ⓛ ⓜ ⓝ ⓞ ⓟ ⓠ ⓡ ⓢ ⓣ ⓤ ⓥ ⓦ ⓧ ⓨ ⓩ ⓪ ⓫ ⓬ ⓭ ⓮ ⓯ ⓰ ⓱ ⓲ ⓳ ⓴ ⓵ ⓶ ⓷ ⓸ ⓹ ⓺ ⓻ ⓼ ⓽ ⓾ ⓿ ─ ━ │ ┃ ┄ ┅ ┆ ┇ ┈ ┉ ┊ ┋ ┌ ┍ ┎ ┏ ┐ ┑ ┒ ┓ └ ┕ ┖ ┗ ┘ ┙ ┚ ┛ ├ ┝ ┞ ┟ ┠ ┡ ┢ ┣ ┤ ┥ ┦ ┧ ┨ ┩ ┪ ┫ ┬ ┭ ┮ ┯ ┰ ┱ ┲ ┳ ┴ ┵ ┶ ┷ ┸ ┹ ┺ ┻ ┼ ┽ ┾ ┿ ╀ ╁ ╂ ╃ ╄ ╅ ╆ ╇ ╈ ╉ ╊ ╋ ╌ ╍ ╎ ╏ ═ ║ ╒ ╓ ╔ ╕ ╖ ╗ ╘ ╙ ╚ ╛ ╜ ╝ ╞ ╟ ╠ ╡ ╢ ╣ ╤ ╥ ╦ ╧ ╨ ╩ ╪ ╫ ╬ ╬﹌ ╭ ╮ ╯ ╰ ╰☆╮ ╱ ╲ ╳ ╴ ╵ ╶ ╷ ╸ ╹ ╺ ╻ ╼ ╽ ╾ ╿ ▀ ▁ ▂ ▃ ▄ ▅ ▆ ▇ █ ▉ ▊ ▋ ▌ ▍ ▎ ▏ ▐ ░ ▒ ▓ ▔ ▕ ▖ ▗ ▘ ▙ ▚ ▛ ▜ ▝ ▞ ▟ ■ □ ▢ ▣ ▤ ▥ ▦ ▧ ▨ ▩ ▪️ ▫️ ▬ ▭ ▮ ▯ ▰ ▱ ▲ △ ▴ ▵ ▷ ▸ ▹ ► ▻ ▼ ▽ ▾ ▿  ◁ ◂ ◃ ◄ ◅ ◆ ◇ ◈ ◉ ◊ ○ ◌ ◍ ◎ ● ◐ ◑ ◒ ◓ ◔ ◔ʊ ◕ ◖ ◗ ◘ ◙ ◚ ◛ ◜ ◝ ◞ ◟ ◠ ◡ ◢ ◣ ◤ ◥ ◦ ◧ ◨ ◩ ◪ ◫ ◬ ◭ ◮ ◯ ◰ ◱ ◲ ◳ ◴ ◵ ◶ ◷ ◸ ◹ ◺  ☓☠️ ☡☰ ☱ ☲ ☳ ☴ ☵ ☶ ☷ ♔ ♕ ♖ ♗ ♘ ♙ ♚ ♛ ♜ ♝ ♞ ♟ ♠️ ♡ ♢  ♩ ♪ ♫ ♬ ♭ ♮ ♯ ♰ ♱ ♻️ ♼ ♽ ⚆ ⚇ ⚈ ⚉ ⚊ ⚋ ⚌ ⚍ ⚎ ⚏ ⚐ ⚑ ✐ ✑ ✒️ ✓ ✔️ ✕ ✖️ ✗ ✘ ✙ ✚ ✛ ✜  ✞ ✟ ✠ ✢ ✣ ✤ ✥ ✦ ✧ ✧♱ ✩ ✪ ✫ ✬ ✭ ✮ ✯ ✰ ✱ ✲  ✵ ✶ ✷ ✸ ✹ ✺ ✻ ✼ ✽ ✾ ✿ ❀ ❁ ❂ ❃ ❄️ ❅ ❆ ❈ ❉ ❊ ❋ ❍ ❏ ❐ ❑ ❒ ❖ ❗️ ❘ ❙ ❚ ❛ ❜ ❝ ❞ ❡ ❢ ❣️ ❤️ ❥ ❦ ❧ ❨ ❩ ❪ ❫ ❬ ❭ ❮ ❯ ❰ ❱ ❲ ❳ ❴ ❵ ❶ ❷ ❸ ❹ ❺ ❻ ❼ ❽ ❾ ❿ ➀ ➁ ➂ ➃ ➄ ➅ ➆ ➇ ➈ ➉ ➊ ➋ ➌ ➍ ➎ ➏ ➐➑ ➒ ➓ ➔ ➘ ➙ ➚ ➛ ➜ ➝ ➞ ➟ ➠  ➢ ➣ ➤ ➥ ➦ ➧ ➨ ➩ ➪ ➫ ➬ ➭ ➮ ➯ ➱ ➲ ➳ ➴ ➵ ➶ ➷ ➸ ➹ ➺ ➻ ➼ ➽ ➾ ⟀ ⟁ ⟂ ⟃ ⟄ ⟇ ⟈ ⟉ ⟊ ⟐ ⟑ ⟒ ⟓ ⟔ ⟕ ⟖ ⟗ ⟘ ⟙ ⟚ ⟛ ⟜ ⟝ ⟞ ⟟ ⟠ ⟡ ⟢ ⟣ ⟤ ⟥ ⟦ ⟧ ⟨ ⟩ ⟪ ⟫ ⟰ ⟱ ⟲ ⟳ ⟴ ⟵ ⟶ ⟷ ⟸ ⟹ ⟺ ⟻ ⟼ ⟽ ⟾ ⟿ ⤀ ⤁ ⤂ ⤃ ⤄ ⤅ ⤆ ⤇ ⤈ ⤉ ⤊ ⤋ ⤌ ⤍ ⤎ ⤏ ⤐ ⤑ ⤒ ⤓ ⤔ ⤕ ⤖ ⤗ ⤘ ⤙ ⤚ ⤛ ⤜ ⤝ ⤞ ⤟ ⤠ ⤡ ⤢ ⤣ ⤤ ⤥ ⤦ ⤧ ⤨ ⤩ ⤪ ⤫ ⤬ ⤭ ⤮ ⤯ ⤰ ⤱ ⤲ ⤳ ⤶ ⤷ ⤸ ⤹ ⤺ ⤻ ⤼ ⤽ ⤾ ⤿ ⥀ ⥁ ⥂ ⥃ ⥄ ⥅ ⥆ ⥇ ⥈ ⥉ ⥊ ⥋ ⥌ ⥍ ⥎ ⥏ ⥐ ⥑ ⥒ ⥓ ⥔ ⥕ ⥖ ⥗ ⥘ ⥙ ⥚ ⥛ ⥜ ⥝ ⥞ ⥟ ⥠ ⥡ ⥢ ⥣ ⥤ ⥥ ⥦ ⥧ ⥨ ⥩ ⥪ ⥫ ⥬ ⥭ ⥮ ⥯ ⥰ ⥱ ⥲ ⥳ ⥴ ⥵ ⥶ ⥷ ⥸ ⥹ ⥺ ⥻ ⥼ ⥽ ⥾ ⥿ ⦀ ⦁ ⦂ ⦃ ⦄ ⦅ ⦆ ⦇ ⦈ ⦉ ⦊ ⦋ ⦌ ⦍ ⦎ ⦏ ⦐ ⦑ ⦒ ⦓ ⦔ ⦕ ⦖ ⦗ ⦘ ⦙ ⦚ ⦛ ⦜ ⦝ ⦞ ⦟ ⦠ ⦡ ⦢ ⦣ ⦤ ⦥ ⦦ ⦧ ⦨ ⦩ ⦪ ⦫ ⦬ ⦭ ⦮ ⦯ ⦰ ⦱ ⦲ ⦳ ⦴ ⦵ ⦶ ⦷ ⦸ ⦹ ⦺ ⦻ ⦼ ⦽ ⦾ ⦿ ⧀ ⧁ ⧂ ⧃ ⧄ ⧅ ⧆ ⧇ ⧈ ⧉ ⧊ ⧋ ⧌ ⧍ ⧎ ⧏ ⧐ ⧑ ⧒ ⧓ ⧔ ⧕ ⧖ ⧗ ⧘ ⧙ ⧚ ⧛ ⧜ ⧝ ⧞ ⧟ ⧡ ⧢ ⧣ ⧤ ⧥ ⧦ ⧧ ⧨ ⧩ ⧪ ⧫ ⧬ ⧭ ⧮ ⧯ ⧰ ⧱ ⧲ ⧳ ⧴ ⧵ ⧶ ⧷ ⧸ ⧹ ⧺ɷ
 ﹎﹎﹎﹎﹎﹎﹎﹎﹎﹎
 .",
#'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : › 🔚' ,'callback_data'=>"fuckback"]],
]])
]);
}


if($data  == "11"){
$a = array("
⠀ ⠀ ⠀. 𝙵𝚁𝙾𝙼 #𝙽𝙰𝙹𝙰𝙵 ↻.  
 𓆩 نجمۿ مُلفتۿ ࢪُغم أنطفائيہ 𓆪
⠀  - 𝚆𝙴𝙻𝙲𝙾𝙼𝙴 𝙴𝚅𝙴𝚁𝚈𝙾𝙽𝙴 ↺.
","
⠀ ⠀ ⠀. 𝙵𝚁𝙾𝙼 #𝙱𝙰𝙱𝙸𝙻 ↻.  
 𓆩 أقُضيّہ نُزهۿ فِيہ ؏َـزلتيّہ 𓆪
⠀  - 𝚆𝙴𝙻𝙲𝙾𝙼𝙴 𝙴𝚅𝙴𝚁𝚈𝙾𝙽𝙴 ↺.
","
⠀ . 𝙵𝚁𝙾𝙼 #𝚂𝙰𝙻𝙰𝙷 𝙰𝙳 𝙳𝙸𝙽 ↻.  
 𓆩 أقُضيّہ نُزهۿ فِيہ ؏َـزلتيّہ 𓆪
⠀  - 𝚆𝙴𝙻𝙲𝙾𝙼𝙴 𝙴𝚅𝙴𝚁𝚈𝙾𝙽𝙴 ↺.
","
⠀ ⠀ ⠀. 𝙵𝚁𝙾𝙼 #𝚆𝙰𝚂𝙸𝚃 ↻.  
 𓆩 ࢪأسيہ مڪَان مظلم جداً 𓆪
⠀  - 𝚆𝙴𝙻𝙲𝙾𝙼𝙴 𝙴𝚅𝙴𝚁𝚈𝙾𝙽𝙴 ↺.
","
⠀ ⠀ ⠀. 𝙵𝚁𝙾𝙼 #𝙳𝙷𝙸 𝚀𝙰𝚁 ↻.  
 𓆩 نجمۿ مُلفتۿ ࢪُغم أنطفائيہ 𓆪
⠀  - 𝚆𝙴𝙻𝙲𝙾𝙼𝙴 𝙴𝚅𝙴𝚁𝚈𝙾𝙽𝙴 ↺.
","
⠀ ⠀ ⠀. 𝙵𝚁𝙾𝙼 #𝙳𝙸𝚈𝙰𝙻𝙰 ↻.  
 𓆩 ڪونيہ قويۿ و صـ؏َـبۿ 𓆪
⠀  - 𝚆𝙴𝙻𝙲𝙾𝙼𝙴 𝙴𝚅𝙴𝚁𝚈𝙾𝙽𝙴 ↺.
","
- 𝒉𝒊 : 𝘪 𝘮 𝘵𝘪𝘳𝘦𝘥, 𝘤𝘢𝘯 𝘺𝘰𝘶 𝘩𝘦𝘭𝘱 𝘮𝘦 .",
".🍡🍬◝
    . عندمٚآ ﭑحَببتهُ شعٖݛت بأننيَ صَغيݛتهۃَ .
                      َِ  .  :@  :  . َِ",
"⠀⠀⠀             ⠀شـينْ | #𝚂𝚑𝙴𝙽 〰️
    
    - ڪِان ولا ࢪِ࣪ال المَھࢪب ﭑغنيھ .  🤍
                                ˹ 𝗺𝗲 ✨ .",
". الأولويۿ انتِ ، الناس يهونونّ  .♥️⁉️ .  
    . 𝟺  || 𝟺 .",
"⠀
    ⠀⠀⠀⠀⠀    ⌯𝙁𝙧𝙤𝙢‌ 𝘽𝙖𝙜𝙝𝙙𝙖𝙙 :🦋⤾.
       ⠀⠀    ⠀  . نقيهہۛ ڪانهـا بنـت الغـَيم ⌯
    ⠀⠀⠀⠀⌯ 𝙒𝙚𝙡𝙘𝙤𝙢𝙚 𝙩𝙤‌ 𝙢𝙮 𝙖𝙘𝙘𝙤𝙪𝙣𝙩 ‌.⠀⠀
    ⠀⠀⠀⠀",
"⠀⠀⠀⠀⠀    ‹🇮🇶.
               
    -بيـن فڪريٰ وافڪَاري آنـت🌿.
       .˹𝙙𝙣𝙤..",
". ꒰ 𝖠𝗅𝗅 𝗌𝗈𝗇𝗀𝗌 𝖺𝗋𝖾 ꪀ𝗈𝗋𝗆𝖺𝗅 ,
    . 𝖾𝗑𝖼𝖾𝗉𝗍 𝖿𝗈𝗋 𝗍𝗁𝗈𝗌𝖾 𝗐𝗁𝗈 𝖼𝖺𝗆𝖾 𝖿𝗋𝗈𝗆 𝗒𝗈𝗎 .
    - ℳ𝗒 𝖼𝗁𝖺𝗇𝗇𝖾𝗅 :                       📋 .",
"⠀.  - ‏في صمّتِي أشتاق لكُ,وفي كلاميّ أقصدك .      
    ⠀⠀⠀           ⠀⠀  . 𝗆ꫀ | @?",
".                        ┄༻♥️🖤༺┄
    -﮼ڪُل جميل تلمحهُ ؏َـينيہ أذڪرك فالشيء بالشيء يُذڪر.
                             ⤢𝕱𝒓𝒐𝒎 𝑏𝑎𝑔ℎ𝑑𝑎𝑑⤡",
"˗ˏˋ 𝐙𝐇𝐎𝐒𝐇𝐀 : جـَميلۿہ ˎˊ˗
    : ﻼ تِضيعنيہَٖ تَݛاا يبَۅٚڪَِون ڪَِݪبي🤎✨.
    :  ستـَورʊ̤ 🎞✨🤎.•",
"
˹ 𝟭𝟭:𝟭𝟭 ˼
    - بنيهۃ نخلقت مـטּ لسان طـُويل وضحڪهۃ و ؏ـيوטּ حـُلوهۃ 🍂‼️
                         - 𝓛𝐢𝐯𝐞:𝓲𝐧 𝓑𝐚𝐠𝐝𝐚𝐝 ꪜ");
$b = array_rand($a,1);
bot('EditMessageText',[
 'chat_id'=>$chat_id2,
 'message_id'=>$message_id2, 
 'text'=>"$a[$b]",
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ اެݪتَاެݪيَ :🦋 ›','callback_data'=>'11']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "biotel"){
$bio = [
": ڪݪشي بيہَ حݪو ،                    
    : مثلاً                                      
    : عيونهۿ و ڪݪبهہَ وحتى روحهہَ .           
     . ◟🤍🦋⤾  .
    
                               
    .•🤍 @  ݪہ تۉاެصٰݪ  ◟",
    ": ﭑتچاهل ۅٛ ﭑڪِٰابر وللۿہ‌َ عِايشه 🤍.  
    .↬ 𝖲𝗂𝗍𝖾 : @   .",
    ".  Do not think
    of the lost , so as not
    to lose the existing .
    . @  | @   .",
    "وَ تعلمُ إنَ هذا البُعدَ ذنب
    فَما لكَ عّن ذِنوبك لا تتوب ༨.
                   . ⩨‌ : @ .َ
    ㅤ  ㅤㅤ  . ᥉ : @ .َ",
    ": خُذني إليك فكل شيءٍ موحشٌ  ،
    ‏حتى المسير بلا يديك كئيبُ   . 
          .  š : @  .",
          "- انا مُتناقِضه اُحاوِل نسيَانك واكتبُ عنكَ .
            
    - : @ .",
    "ㅤㅤ⁕ طَاب مَـقامك في فُـؤادِي .
    : 𝖲𝗂𝗍𝖾 . @ 𖢈",
    "- شكوتُ إليها حُبّها فَتبسّمتْ
    - ‏ولمْ أرَ شَمساً قبلها تتبسّمُ .
    - @   || 🥣🤍🤍 .",
    "﮼. ⸂ۅٛبڪُݪ اغنيۿ احبَها ﭑڪِو شِيہٰ يَخصِك🦋🦋.
    
    ڪݪشيہ يخَص ----- |🦋🦋🤌🏿.
    
     ڪݪشيہ ههنـاެ حڪہ -----  |🦋🦋🤌🏿.
     ",
     ". امي تكره الفوضى ، سيجن جنونها .  
    . لـوٛو رأت ما يحدث بہ داخلي !.      
         .◖| sitꫀ̈ : @  | ◗."
         ];
         $rand = $bio[array_rand($bio,1)];
bot('EditMessageText',[
 'chat_id'=>$chat_id2,
 'message_id'=>$message_id2, 
 'text'=>"$rand",
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ اެݪتَاެݪيَ :🦋 ›','callback_data'=>'biotel']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "nob"){
$x = ["
. يوصّلولي الحَچي واضحَك واعِذرك .",
"𝗜 𝘀𝘁𝗶𝗹𝗹 𝗳𝗮𝗹𝗹َ 𝗹𝗼𝘃𝗲 َ𝘄𝗶𝘁𝗵 𝗵ِ𝗶𝗺 𝗲َ𝘃𝗲𝗿𝘆َ 𝗱𝗮 🤍.-",
"معَ من تِحب ، تَجد في أبسط الأشياء فرحاٌ ❤️‍🩹.",
"◟َ𝘢 𝘵𝘪𝘳𝘦𝘥 𝘢𝘯𝘥 𝘴𝘢𝘥 𝘱𝘦𝘳𝘴𝘰𝘯 🥢   ↝",
"هنياݪهم ݪمگابݪين عيونك ݪحݪوه يهنياݪهم 🦋.",
"ﯠ انيٰ احبكَ فوكَ المحِبين حباً .",
"𝗠َِ𝗮𝘆َِ𝗯𝗲 𝗶ِ𝗺 𝗷𝘂َِ𝘀𝘁َِ 𝗵𝗮َِ𝗿𝗱 𝘁𝗼ُِ 𝗹𝗼َِ𝗩𝗲َِ .🎀",
"˛ l have you thats all i need 𓍲 .",
"أنت ليَ وانا على كتفيِك إكتفيت .",
"‏عَيناك يا فاتنةِ أذابتنِي عشقاً.",
"- مازِحاً ترمي كلماتَك و هوَ بكُل جد يتمزّق .",
"◜𝗅𝗂𝖿𝖾 𝖽𝗈𝖾𝗌𝗇'𝗍 , 𝗀𝖾𝗍 𝖾𝖺𝗌𝗂𝖾𝗋 𝗒𝗈𝗎 𝗃𝗎𝗌𝗍 𝗀𝖾𝗍 𝗌𝗍𝗋𝗈𝗇𝗀𝖾𝗋 . .",
"حِتىٰ اݪنوم لمَ يعِد مَݪجأ ݪݪهࢪوبَ .❤️‍🩹",
"𝗐𝖾 𝖽𝗈𝗇’𝗍 𝗌𝖺𝗒 𝗂𝗍 𝖻𝗎𝗍 𝗐𝖾 𝖻𝗈𝗍𝗁 𝖿𝖾𝖾𝗅 𝗂𝗍  🕷️."
];
$rand = $x[array_rand($x,1)];
bot('EditMessageText',[
 'chat_id'=>$chat_id2,
 'message_id'=>$message_id2, 
 'text'=>"$rand",
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ اެݪتَاެݪيَ :🦋 ›','callback_data'=>'nob']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "asm"){
$x = ["اެِسيـَــࢦ
   
 تــباࢪك             ايــفـטּ
 
 حســטּ             ﺣـــسيـטּ
    
 ڪيمࢪ        مــࢪيم
 ","
 ˹¹ 𝐴𝑙𝑖 🇺🇸˼ -
    
 ˹¹ 𝐻𝑎𝑠𝑠𝑎𝑛 🇺🇸˼ -     ˹¹ 𝑆𝑎𝑟𝑎 🇺🇸˼ -
 
 ˹¹ 𝑌𝑎𝑠𝑒𝑟 🇺🇸˼ -      ˹¹ 𝐻𝑖𝑏𝑎 🇺🇸˼ -
 
 𝑚𝑎𝑙𝑎𝑘            ˹¹ 𝑀𝑒𝑀𝑒 🇺🇸˼ -
  
 𝑍ℎ𝑜            𝒎𝒂𝒍𝒂𝒌 𝒉𝒌 𝒆𝒗𝒐 ⚤
 ","
 °• 𝐌!𝐑𝐎 🐆𖥻¹ .   °• 𝐇!𝐍𝐎 🐆𖥻¹ .
  
 °• 𝐇!𝐎𝐑 🐆𖥻¹ .    °• 𝐇!𝐓𝐎 🐆𖥻¹ .
  
 °• 𝐒!𝐑𝐎 🐆𖥻¹ .   °• 𝐇!𝐃𝐎 🐆𖥻¹
 ","
 طيبهَۃ 💘🦋.       مـَࢪيمہَِ💘🦋.
  
 ﭑسـَوو 💘🦋.      نونهَۃ 💘🦋.
    
 مـَلاڪہَِ 💘🦋.           زهـهَو 💘🦋.
 ","
 ﮼ࢦـججَيـטּ
    
 ﮼ححَنيـٰـטּ             ﮼بـَـٰࢪاެءِ
    
 𝗧𝗕ُ𝗢 🕷        𝗭𝗡ُ𝗢 🕷
 
 𝗥𝗞ُ𝗢 🕷        𝗭𝗛ُ𝗢 🕷
  ","
  ☁️ • 𓆩ِ𝑆𝐻𝑂𝑆𝐻𓆪 🕊
 
 ☁️ • 𓆩ِ𝐻𝐷𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝐹𝑂𝐹𝐴𓆪 🕊
 
 ☁️ • 𓆩ِ𝑇𝑂𝑇𝐴𓆪 🕊
 
 ☁️ • 𓆩ِ𝑍𝑁𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝐵𝑁𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝑆𝐽𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝑅𝑂𝑅𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝑆𝑂𝑆𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝐻𝑆𝑂𓆪 🕊
 
 ☁️ • 𓆩ِ𝑵𝑨𝑵𝑶𓆪 🕊
 
 ☁️ • 𓆩ِ𝑍𝑂𝑍𝐴𓆪 🕊
 
  ☁️ • 𓆩ِ𝐴𝑆𝑂𝑂𓆪 🕊
  ","
  - 𝑯𝒂𝒛𝒂𝒎 .
 
 - 𝑯𝒂𝒕𝒂𝒎 .      - 𝑯𝒂𝒅𝒐 .
 
 - 𝑯𝒂𝒊𝒅𝒂𝒓 .      - 𝑨𝒌𝒓𝒂𝒎 .
 ","
 اެِפـَﻣـَـↄ  اެِࢦ  جـَبـَـꪮࢪʊ‌       ڪࢪاࢪ  اެِࢦ  خـࢪ࣪ࢪجـَـʊ‌
   
 حـَمـࢪ࣪ۿہ اެِࢦ مـَꪮسـَوʊ‌       פـَيـَـↄࢪ  اެِࢦ  عـَاެِمـَـࢪʊ‌
 
  عـَلــَʊ‌ اެِࢦ تـﻣـَيـﻣـَـʊ‌        عـَبـاެِس اެِࢦ  ↄࢪاެِجـَـʊ‌
 
   مـــꪮ عـــࢦش ﻇـيم ꪮ عـــلـʊ‌
 
   مـــꪮ ﻣﻣـلاڪـك ﻇـيم ꪮ عـــلـʊ‌
   
 مـــꪮ مُـඋـمد ﻇـيم ꪮ عـــلـʊ‌
  
 حـدꪮ اެِࢦ يـاެِســࢪ       مـــꪮ غـديࢪ ﻇـيم ꪮ عـــلـʊ‌
 
   مـــꪮ ࢪ࣪ڪَـࢪياެِ  ﻇـيم ꪮ عـــلـʊ‌           ﻣمـَࢪꪮۿۿۃ
 
 عـَبـﯾــَࢪ         شيـَـﻣمـَاެِء
 ","
 ممَـࢪވششَ🦋🦋.
  
 ممَـࢪيـمٛـہ 🦋🦋.            ففَـطۅۅششَہ🦋🦋.
  
 ࢪففَـݪ 🦋🦋.              ࢪ࣪يـننـَۿۃ 🦋🦋.
 
 ࢪ࣪يَننَب 🦋🦋.             تتَـبـاެࢪڪك 🦋🦋.
 ","
 - 𝘮𝘢𝘭𝘢𝘬 𖠗 .
 
 - 𝘢𝘴𝘳𝘢𝘢 𖠗 .          - 𝘪𝘮𝘢𝘯 𖠗 .
  
 - 𝘥𝘶𝘢𝘢 𖠗 .           - 𝘴𝘢𝘳𝘢 𖠗 .
 "];
$rand = $x[array_rand($x,1)];
bot('EditMessageText',[
 'chat_id'=>$chat_id2,
 'message_id'=>$message_id2, 
 'text'=>"$rand",
 'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ اެݪتَاެݪيَ :🦋 ›','callback_data'=>'asm']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])]);}
if($data == "age"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"-₁₉₉₀
-₁₉₉₁
-₁₉₉₂
-₁₉₉₃
-₁₉₉₄
-₁₉₉₅
-₁₉₉₆
-₁₉₉₇
-₁₉₉₈
-₁₉₉₉
 -₂₀₀₀
-₂₀₀₁
-₂₀₀₂
-₂₀₀₃
-₂₀₀₄
-₂₀₀₅
-₂₀₀₆
-₂₀₀₇",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'  ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);}
$setzh = json_decode(file_get_contents('set.json'),1);
function saver($arr){
file_put_contents('set.json',json_encode($arr));
}
if($text and $work["$chat_id"]['data'] == "arr"){
$a5 = ["جَ","حِ","خِ","هِ","عَ","غِ","فَ","قِ","ثَ","صِ","ضِ","ة","كَ","مِ","نِ","تَ","اެ","ݪ","بَ","يَ","سِ","شِ","ۅٛ","ࢪ","ࢪ࣪","دَ","ذِ","طَ","ظِ"];
$a1 = ["ج","ح","خ","ه","ع","غ","ف","ق","ث","ص","ض","ة","ك","م","ن","ت","اެ","ݪ","ب","ي","س","ش","ۅٛ","ࢪ","ࢪ࣪","د","ذ","ط","ظ"];
$a2 = ["ج","ح","خ","ه","ع","غ","ف","ق","ث","ص","ض","ة","ڪ","م","ڼ","ت","أ","ݪ","بٰ","ي","س","ش","ۅٛ","ࢪ","ࢪ࣪","د","ذ","ط","ظ"];
$a3 = ["﮼ج","ح","خ","ه","ع","غ","ف","ق","ث","ص","ض","ة","ك","م","ن","ت","ا","ل","ب","ي","س","ش","و","ر","ز","د","ذ","ط","ظ"];
$a4 = ["ج","ح","خ","ه","ع","غ","ف","ق","ث","ص","ض","ة","ك","م","ن","ت","ا","ل","ب","ي","س","ش","و","ر","ز","د","ذ","ط","ظ"];
$a =["ج","ح","خ","ه","ع","غ","ف","ق","ث","ص","ض","ة","ك","م","ن","ت","ا","ل","ب","ي","س","ش","و","ر","ز","د","ذ","ط","ظ"];
$x = [$a1,$a2,$a3,$a4,$a5];
for($i=0;$i<count($x);$i++){
bot('sendmessage',['chat_id'=>$chat_id,
'text'=>"*𓏺".str_replace($a,$x[$i],$text)."*",'parse_mode'=>'markdown',
]);
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'• تم الانتهاء من زخرفة '.$text,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id"]['data'] = "don";
file_put_contents("data/x.json",json_encode($work));
}
if($text and $work["$chat_id"]['data'] == "10"){
$text = strtolower($text);
$a =["q","w","e","r","t","y","u","i","o","p","a","s","d","f","g","h","j","k","l","z","x","c","v","b","n","m"];
$a1 = ["ᑫ","᭙","ᥱ","ᖇ","ƚ","ᥡ","ᥙ","Ꭵ","᥆","ρ","ᥲ","᥉","ძ","ƒ","ᘜ","ɦ","᧒","ƙ","ᥣ","ᤁ","ꪎ","ᥴ","᥎","ხ","ꪀ","ꪔ"];
$a2 = ["ᑫ","ꪝ","꧖","ᖇ","ﾋ","ꪗ","ꪊ","Ꭵ","᥆","ρ","ꪖ","᥉","ᦔ","ƒ","ᧁ","ꫝ","᧒","ƙ","ᥣ","ᤁ","ꪎ","ᥴ","ꪜ","Ⴆ","ᥒ","᧗"];
$a3 = ["ُᑫ","ِ᭙","ُِᥱ","َِᖇ","َِƚ","ِᥡ","ُِᥙ","َِᎥ","ُِ᥆","ُِρ","ُِᥲ","َِ᥉","ُძ","َِƒ","ᘜ","َِɦ","َِ᧒","َِƙَِ","ᥣ","ُِᤁ","َِꪎ","ُِᥴ","ُِ᥎","َِხ","َِꪀ","ُِꪔ"];
$a3 = ["ُِᑫ","ُِꪝ","ُِ꧖","َِᖇ","َِﾋ","ُِꪗ","َِꪊ","ُِᎥ","َِ᥆","َِρ","ُِꪖ","َِ᥉","ُِᦔ","َِƒ","ُِᧁ","َِꫝ","َِ᧒","ُِƙَِ","ᥣ","ُِᤁ","َِꪎ","َِᥴ","ُِꪜ","َِႦ","َِᥒ","َِ᧗"];
$a4 = ["ᵠ","ʷ","ᵉ","ʳ","ᵗ","ʸ","ᵘ","ᶤ","ᵒ","ᵖ","ᵃ","ˢ","ᵈ","ᶠ","ᵍ","ʰ","ʲ","ᵏ","ˡ","z","ˣ","ᶜ","ᵛ","ᵇ","ᶰ","ᵐ"];
$a5 = ["ǫ","ᴡ","ᴇ","ʀ","ᴛ","ʏ","ᴜ","ɪ","ᴏ","ᴘ","ᴀ","s","ᴅ","ғ","ɢ","ʜ","ᴊ","ᴋ","ʟ","ᴢ","x","ᴄ","ᴠ","ʙ","ɴ","ᴍ"];
$a6 = ["𝗾","𝘄","𝗲","𝗿","𝘁","𝘆","𝘂","𝗶","𝗼","𝗽","𝗮","𝘀","𝗱","𝗳","𝗴","𝗵","𝗷","𝗸","𝗹","𝘇","𝘅","𝗰","𝘃","𝗯","𝗻","𝗺"];
$a6 =["𝚀","𝚆","𝙴","𝚁","𝚃","𝚈","𝚄","𝙸","𝙾","𝙿","𝙰","𝚂","𝙳","𝙵","𝙶","𝙷","𝙹","𝙺","𝙻","𝚉","𝚇","𝙲","𝚅","𝙱","𝙽","𝙼"];
$a7 = ["𝘲","𝘸","𝘦","𝘳","𝘵","𝘺","𝘶","𝘪","𝘰","𝘱","𝘢","𝘴","𝘥","𝘧","𝘨","𝘩","𝘫","𝘬","𝘭","𝘻","𝘹","𝘤","𝘷","𝘣","𝘯","𝘮"];
$a7 = ["𝖖","𝒘","𝖊","𝖗","𝖙","𝒚","𝖚","𝖎","𝖔","𝖕","𝖆","𝖘","𝖉","𝖋","𝖌","𝖍","𝖏","𝖐","𝖗","𝒛","𝖝","𝖈","𝒗","𝖉","𝖓","𝖒"];
$a8 = ["𝔔","𝔚","𝔈","ℜ","𝔗","𝔜","𝔘","ℑ","𝔒","𝔓","𝔄","𝔖","𝔇","𝔉","𝔊","ℌ","𝔍","𝔎","𝔏","ℨ","𝔛","ℭ","𝔙","𝔅","𝔑","𝔐"];
$a9 = ["𝙦","𝙬","𝙚","𝙧","𝙩","𝙮","𝙪","𝙞","𝙤","𝙥","𝙖","𝙨","𝙙","𝙛","𝙜","𝙝","𝙟","𝙠","𝙡","𝙯","𝙭","𝙘","𝙫","𝙗","𝙣","𝙢"];
$a10 = ["𝖖","𝖜","𝖊","𝖗","𝖙","𝖞","𝖚","𝖎","𝖔","𝖕","𝖆","𝖘","𝖉","𝖋","𝖌","𝖍","𝖏","𝖐","𝖑","𝖟","𝖝","𝖈","𝖛","𝖇","𝖓","𝖒"];
$a11 =["ℚ","𝕎","𝔼","ℝ","𝕋","Ý","𝕌","𝕀","𝕆","ℙ","𝔸","𝕊","𝔻","𝔽","𝔾","ℍ","𝕁","𝕂","𝕃","ℤ","𝕏","ℂ","𝕍","𝔹","ℕ","𝕄"];
$a12 = ["𝐐","𝐖","𝐄","𝐑","𝐓","𝐘","𝐔","𝐈","𝐎","𝐏","𝐀","𝐒","𝐃","𝐅","𝐆","𝐇","𝐉","𝐊","𝑳","𝐙","𝐗","𝐂","𝐕","𝐁","𝐍","𝐌"];
$a13 =["𝓺","𝔀","𝓮","𝓻","𝓽","𝔂","𝓾","𝓲","𝓸","𝓹","𝓪","𝓼","𝓭","𝓯","𝓰","𝓱","𝓳","𝓴","𝓵","𝔃","𝔁","𝓬","𝓿","𝓫","𝓷","𝓶"];
$a14 = ["𝗤","𝗪","𝗘","𝗥","𝗧","𝗬","𝗨","𝗜","𝗢","𝗣","𝗔","𝗦","𝗗","𝗙","𝗚","𝗛","𝗝","𝗞","𝗟","𝗭","𝗫","𝗖","𝗩","𝗕","𝗡","𝗠"];
$a15 = ["𝙌","𝙒","𝙀","𝙍","𝙏","𝙔","𝙐","𝙄","𝙊","𝙋","𝘼","𝙎","𝘿","𝙁","𝙂","𝙃","𝙅","𝙆","𝙇","𝙕","𝙓","𝘾","𝙑","𝘽","𝙉","𝙈"];
$a16 = ["ᑫ","ᗯ","ᗴ","ᖇ","T","Y","ᑌ","I","O","ᑭ","ᗩ","Տ","ᗪ","ᖴ","ᘜ","ᕼ","ᒍ","K","ᒪ","ᘔ","᙭","ᑕ","ᐯ","ᗷ","ᑎ","ᗰ"];
$a17 =["𝘘","𝘞","𝘌","𝘙","𝘛","𝘠","𝘜","𝘐","𝘖","𝘗","𝘈","𝘚","𝘋","𝘍","𝘎","𝘏","𝘑","𝘒","𝘓","𝘡","𝘟","𝘊","𝘝","𝘉","𝘕","𝘔"];
$a18 = ["𝒬","𝒲","ℰ","ℛ","𝒯","𝒴","𝒰","ℐ","𝒪","𝒫","𝒜","𝒮","𝒟","ℱ","𝒢","ℋ","𝒥","𝒦","ℒ","𝒵","𝒳","𝒞","𝒱","ℬ","𝒩","ℳ"];
$a19 = ["𝚚","𝚠","𝚎","𝚛","𝚝","𝚢","𝚞","𝚒","𝚘","𝚙","𝚊","𝚜","𝚍","𝚏","𝚐","𝚑","𝚓","𝚔","𝚕","𝚣","𝚡","𝚌","𝚟","𝚋","𝚗","𝚖"];
$a20 = ["𝗊","ᥕ","𝖾","𝗋","𝗍","𝗒","ᥙ","Ꭵ","᥆","𝗉","α","𝗌","ძ","𝖿","𝗀","h","𝖩","𝗄","𝗅","ᤁ","ꪎ","ᥴ","᥎","𝖻","ᥒ","𝗆"];
$a21 = ["𝗊","𝗐","𝖾","𝗋","𝗍","𝗒","𝗎","𝗂","𝗈","𝗉","𝖺","𝗌","𝖽","𝖿","𝗀","𝗁","𝗃","𝗄","𝗅","ᴢ","x","𝖼","𝗏","𝖻","𝗇","𝗆"];
$a22 = ["𝖰","𝖶","𝖤","𝖱","𝖳","𝖸","𝖴","𝖨","𝖮","𝖯","𝖠","𝖲","𝖣","𝖥","𝖦","𝖧","𝖩","𝖪","𝖫","𝖹","𝖷","𝖢","𝖵","𝖡","𝖭","𝖬"];
$x = [$a1,$a2,$a3,$a4,$a5,$a6,$a7,$a8,$a9,$a10,$a11,$a12,$a13,$a14,$a15,$a16,$a17,$a18,$a19,$a20,$a21,$a22];
for($i=0;$i<count($x);$i++){
bot('sendmessage',['chat_id'=>$chat_id,
'text'=>"*𓏺".str_replace($a,$x[$i],$text)."*",'parse_mode'=>'markdown',
]);
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'• تم الانتهاء من زخرفة '.$text,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id"]['data'] = "don";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "en"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'- حسنا قم بأرسال اسمك بلغة الانكليزية فقط 🌳','reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);   
$work["$chat_id2"]['data'] = "10";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "ar"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'- حسنا قم بأرسال اسمك بلغة العربيةهَ فقط 🌵.','reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);   
$work["$chat_id2"]['data'] = "arr";
file_put_contents("data/x.json",json_encode($work));
}


if($text and $work["$chat_id"]['data'] == "edddn"){
$av = ["Q","W","E","R","T","Y","U","I","O","P","A","S","D","F","G","H","J","K","L","Z","X","C","V","B","N","M","q","w","e","r","t","y","u","i","o","p","a","s","d","f","g","h","j","k","l","z","x","c","v","b","n","m"];
$a1 = ["َِ𝘘","َِ𝘞","َِ𝘌","َِ𝘙","َِ𝘛","َِ𝘠","َِ𝘜","َِ𝘐","َِ𝘖","َِ𝘗","َِ𝘈","َِ𝘚","َِ𝘋","َِ𝘍","َِ𝘎","َِ𝘏","َِ𝘑","َِ𝘒","َِ𝘓","َِ𝘡","َِ𝘟","َِ𝘊","َِ𝘝","َِ𝘉","َِ𝘕","َِ𝘔","𝗊","𝗐","𝖾","𝗋","𝗍","𝗒","𝗎","𝗂","𝗈","𝗉","𝖺","𝗌","𝖽","𝖿","𝗀","𝗁","𝗃","𝗄","𝗅","ᴢ","x","𝖼","𝗏","𝖻","𝗇","𝗆"];
$a2 = [" َِ𝙌","َِ𝙒","َِ𝙀","َِ𝙍","َِ𝙏","َِ𝙔","َِ𝙐","َِ𝙄","َِ𝙊","َِ𝙋","َِ𝘼","َِ𝙎","َِ𝘿","َِ𝙁","َِ𝙂","َِ𝙃","َِ𝙅","َِ𝙆","َِ𝙇","َِ𝙕","َِ𝙓","َِ𝘾","َِ𝙑","َِ𝘽","َِ𝙉","َِ𝙈"," َِ𝘲","َِ𝘸","َِ𝘦","َِ𝘳","َِ𝘵","َِ𝘺","َِ𝘶","َِ𝘪","َِ𝘰","َِ𝘱","َِ𝘢","َِ𝘴","َِ𝘥","ََِِ𝙁","َِ𝘨","َِ𝘩","َِ𝘫","َِ𝘬","َِ𝘭","َِ𝘻","َِ𝘹","َِ𝘤","َِ𝘷","َِ𝘣","َِ𝘯","َِ𝘮"];
$a3 = [" َِ𝗤","َِ𝗪","َِ𝗘","َِ𝗥","َِ𝗧","َِ𝗬","َِ𝗨","َِ𝗜","َِ𝗢","َِ𝗣","َِ𝗔","َِ𝗦","َِ𝗗","َِ𝗙","َِ𝗚","َِ𝗛","َِ𝗝","َِ𝗞","َِ𝗟","َِ𝗭","َِ𝗫","َِ𝗖","َِ𝗩","َِ𝗕","َِ𝗡","َِ𝗠","𝗾","𝘄","𝗲","𝗿","𝘁","𝘆","𝘂","𝗶","𝗼","𝗽","𝗮","𝘀","𝗱","𝗳","𝗴","𝗵","𝗷","𝗸","𝗹","𝘇","𝘅","𝗰","𝘃","𝗯","𝗻","𝗺"];
$a5 = [" َِ𝖰","َِ𝖶","َِ𝖤","َِ𝖱","َِ𝖳","َِ𝖸","َِ𝖴","َِ𝖨","َِ𝖮","َِ𝖯","َِ𝖠","َِ𝖲","َِ𝖣","َِ𝖥","َِ𝖦","َِ𝖧","َِ𝖩","َِ𝖪","َِ𝖫","َِ𝖹","َِ𝖷","َِ𝖢","َِ𝖵","َِ𝖡","َِ𝖭","َِ𝖬","𝘲","𝘸","𝘦","𝘳","𝘵","𝘺","𝘶","𝘪","𝘰","𝘱","𝘢","𝘴","𝘥","𝙁","𝘨","𝘩","𝘫","𝘬","𝘭","𝘻","𝘹","𝘤","𝘷","𝘣","𝘯","𝘮"];
$a6 =  ["𝘘","𝘞","𝘌","𝘙","𝘛","𝘠","𝘜","𝘐","𝘖","𝘗","𝘈","𝘚","𝘋","𝘍","𝘎","𝘏","𝘑","𝘒","𝘓","𝘡","𝘟","𝘊","𝘝","𝘉","𝘕","𝘔"," َِ𝗊","َِ𝗐","َِ𝖾","َِ𝗋","َِ𝗍","َِ𝗒","َِ𝗎","َِ𝗂","َِ𝗈","َِ𝗉","َِ𝖺","َِ𝗌","َِ𝖽","َِ𝖿","َِ𝗀","َِ𝗁","َِ𝗃","َِ𝗄","َِ𝗅","َِᴢ","َِx","َِ𝖼","َِ𝗏","َِ𝖻","َِ𝗇","َِ𝗆"];
$a7 =  ["𝙌","𝙒","𝙀","𝙍","𝙏","𝙔","𝙐","𝙄","𝙊","𝙋","𝘼","𝙎","𝘿","F","𝙂","𝙃","𝙅","𝙆","𝙇","𝙕","𝙓","𝘾","𝙑","𝘽","𝙉","𝙈","𝘲","𝘸","𝘦","𝘳","𝘵","𝘺","𝘶","𝘪","𝘰","𝘱","𝘢","𝘴","𝘥","𝘧","𝘨","𝘩","𝘫","𝘬","𝘭","𝘻","𝘹","𝘤","𝘷","𝘣","𝘯","𝘮"];
$a8 = ["𝗤","𝗪","𝗘","𝗥","𝗧","َ𝗬","𝗨","𝗜","𝗢","𝗣","𝗔","𝗦","𝗗","𝗙","𝗚","𝗛","𝗝","𝗞","𝗟","َِ𝗭","𝗫","𝗖","𝗩","𝗕","𝗡","𝗠"," َِ𝗾","َِ𝘄","َِ𝗲","َِ𝗿","َِ𝘁","َِ𝘆","َِ𝘂","َِ𝗶","َِ𝗼","َِ𝗽","َِ𝗮","َِ𝘀","َِ𝗱","َِ𝗳","َِ𝗴","َِ𝗵","َِ𝗷","َِ𝗸","َِ𝗹","َِ𝘇","َِ𝘅","َِ𝗰","َِ𝘃","َِ𝗯","َِ𝗻","َِ𝗺"];
$a9 = ["𝖰","𝖶","𝖤","𝖱","𝖳","𝖸","𝖴","𝖨","𝖮","𝖯","𝖠","𝖲","𝖣","𝖥","𝖦","𝖧","𝖩","𝖪","𝖫","𝖹","𝖷","𝖢","𝖵","𝖡","𝖭","𝖬"," َِ𝘲","َِ𝘸","َِ𝘦","َِ𝘳","َِ𝘵","َِ𝘺","َِ𝘶","َِ𝘪","َِ𝘰","َِ𝘱","َِ𝘢","َِ𝘴","َِ𝘥","َِ𝘧","َِ𝘨","َِ𝘩","َِ𝘫","َِ𝘬","َِ𝘭","َِ𝘻","َِ𝘹","َِ𝘤","َِ𝘷","َِ𝘣","َِ𝘯","َِ𝘮"];
$x = [$a1,$a2,$a3,$a5,$a6,$a7,$a8,$a9];
for($i=0;$i<count($x);$i++){
bot('sendmessage',['chat_id'=>$chat_id,
'text'=>"*𓏺".str_replace($av,$x[$i],$text)."*",'parse_mode'=>'markdown',
]);
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'• تم الانتهاء من زخرفة '.$text,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id"]['data'] = "don";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "edddn"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'- حسنا قم بأرسال اسمك  🌵.','reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);   
$work["$chat_id2"]['data'] = "edddn";
file_put_contents("data/x.json",json_encode($work));
}
if($text and $work["$chat_id"]['data'] == "ko"){
$a = ["q","w","e","r","t","y","u","i","o","p","a","s","d","f","g","h","j","k","l","z","x","c","v","b","n","m"];
$a2 = ["큐","승","이자형","아르 자형","티","와이","유","나","영형","피","ㅏ","에스","디","에프","g","시간","제이","케이","엘","지","엑스","씨","V","비","N","중"];
bot('sendmessage',['chat_id'=>$chat_id,
'text'=>"*𓏺".str_replace($a,$a2,strtolower($text))."*",'parse_mode'=>'markdown',
]);
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'*تم زغرفةهَ الاسم كتابة اسمك بالكوري .*','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id"]['data'] = "don";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "ko"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'‹ : حسنا ارسل اسمك باللغة الانكليزية فقط و يجب ان يكون صحيحا كما في المثال .
  ‹ : `Sara` : ›','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);   
$work["$chat_id2"]['data'] = "ko";
file_put_contents("data/x.json",json_encode($work));
}

if($text and $work["$chat_id"]['data'] == "numz"){
$a = ["fuckback","2","3","4","5","6","7","8","9","0"];
$a1 =["𝟙","𝟚","𝟛","𝟜","𝟝","𝟞","𝟟","𝟠","𝟡","𝟘"];
$a2 = ["𝟷","𝟸","𝟹","𝟺","𝟻","𝟼","𝟽","𝟾","𝟿","𝟶"];
$a3 = ["𝟣","𝟤","𝟥","𝟦","𝟧","𝟨","𝟩","𝟪","𝟫","𝟢"];
$a4 = ["𝟭","𝟮","𝟯","𝟰","𝟱","𝟲","𝟳","𝟴","𝟵","𝟬"];
$a5 = ["¹","²","³","⁴","⁵","⁶","⁷","⁸","⁹","⁰"];
$a6 = ["𝟏","𝟐","𝟑","𝟒","𝟓","𝟔","𝟕","𝟖","𝟗","𝟎"];
$a7 =["❶","❷","❸","❹","❺","❻","❼","❽","❾","⓿"];
$a8 = ["յ","շ","Յ","կ","Տ","ճ","Դ","Ց","գ","օ"];
$x = [$a1,$a2,$a3,$a4,$a5,$a6,$a7,$a8];
for($i=0;$i<count($x);$i++){
bot('sendmessage',['chat_id'=>$chat_id,
'text'=>"*𓏺".str_replace($a,$x[$i],$text)."*",'parse_mode'=>'markdown',
]);
}
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'• تم الانتهاء من زخرفة '.$text,
'reply_markup'=>json_encode([
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id"]['data'] = "don";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "numz"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'- ارسل الرقم باللغة الانكليزية فقط 🌵 .','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);   
$work["$chat_id2"]['data'] = "numz";
file_put_contents("data/x.json",json_encode($work));
}


if($message->text and $work["$chat_id"]['data'] == "age"){
bot('sendmessage',[
'chat_id'=>$chat_id,
'text'=>'*يتم حساب عمرك  الان 🕸*','parse_mode'=>"Markdown",
]);
$hours_in_day = 24;
$minutes_in_hour = 60;
$seconds_in_mins = 60;
$birth_date = new DateTime($text);
$current_date = new DateTime();
date_default_timezone_set("Asia/Baghdad");
$date = date('n');
$dat = date('j');
$diff = $birth_date->diff($current_date);
$years = $diff->y;
$mn = $diff->m;
$doy = $diff->d;
$months = ($diff->y * 12);
$weeks = floor($diff->days/7); echo "\n";
$days = $diff->days;
$hours = $diff->h + ($diff->days * $hours_in_day);
$mins = $diff->h + ($diff->days * $hours_in_day * $minutes_in_hour);
$seconds = $diff->h + ($diff->days * $hours_in_day * $minutes_in_hour * $seconds_in_mins);
bot('Sendmessage',[
'chat_id'=>$chat_id,
'text'=>"*  تم حساب عمرك بالتفصيل،
 
عمرك هوا الان : $years سـنةه، و $mn اشهر،
 مر على ولادتك : $months. شهر،
 مر على ولادتك : $weeks. اسبوع،
 مر على ولادتك : $days. يوم،
 مر على ولادتك : $hours. ساعه،
 مر على ولادتك : $mins. دقيقةه،
 مر على ولادتك : $seconds. ثانيةه، 🐾
--------------
*",
'parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id"]['data'] = "0";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "agex"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'*
 ارسل عمرك :
 اليوم/الشهر/السنه :
 📮 :1998/7/6 ✅
-----------------------*','parse_mode'=>"MarkDown",
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);
$work["$chat_id2"]['data'] = "age";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "fuckback" ){
bot('deleteMessage',[
'chat_id'=>$update->callback_query->message->chat->id,
'message_id'=>$update->callback_query->message->message_id,
]);
bot('sendmessage',[
'chat_id'=>$chat_id2,
'text'=>$start."\n".$makertext,
'reply_to_message_id'=>$message->message_id,
'disable_web_page_preview'=> true ,
'parse_mode'=>"Markdown",
'reply_markup'=>json_encode([
'inline_keyboard'=>$array
])
]);
$work["$chat_id2"]['data'] = "done";
file_put_contents("data/x.json",json_encode($work));
}
if($data == "abi"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'- اهلا بك عزيزي 🌵 .
————','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>'‹ : 𓏺حساެب اެݪعمࢪ : ›','callback_data'=>'agex']],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
]])
]);   
}
if($data == "mzid"){
bot('EditMessageText',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>'- اهلا بك عزيزي باوامر الترفيه 🌵 .
––––','parse_mode'=>'markdown',
'reply_markup'=>json_encode([
 'inline_keyboard'=>[
[['text'=>"متحࢪڪأت ⋯ 𝗀Ꭵ𝖿",'callback_data'=>"23"],['text'=>"فۅٛيࢪ࣪ ⋯ ᥎᥆Ꭵᥴ𝖾",'callback_data'=>"24"]],
[['text'=>"ستۅٛࢪي ⋯ ᥎Ꭵძ𝖾᥆",'callback_data'=>"25"],['text'=>"𓏺مݪصق...᥉ƚᎥᥴƙᥱᖇ",'callback_data'=>"stik"]],
[['text'=>"ρɦ᥆ƚ᥆ ⋯صِۅٛࢪ",'callback_data'=>"phot"],['text'=>"فَيَدَيَۅٛ ⋯ ƒᎥᥣꪔ",'callback_data'=>"film"]],
[['text'=>' ‹ : ࢪجَۅٛعَ : ›' ,'callback_data'=>"fuckback"]],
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