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
$start = "• اهلا بك ؛ 
- في بوت تحليل الشخصية ♥️.
- كل ماعليك هو الاجابة ع الاسألة التالية🧾.
- سيقوم البوت بتحليل شخصيتك .
- من خلال اجابتك على الاسألة الخمسة ..
- كل ما عليك الاجابه علئ بعض الاسئله ..
• شارك البوت الان مع اصدقائك ..
———";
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
$array[] = [['text'=>'إبدأ بتحليل شخصيتك .📄','callback_data'=>"Q1"]];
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
}
if($data == "Q1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"السؤال الاول: ماهي هوايتكَ المُفضلة ؟",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'الرسم ؟','callback_data'=>"A1"],['text'=>'الخياطة ؟','callback_data'=>"A2"]],
[['text'=>'التصوير ؟','callback_data'=>"A3"],['text'=>'الطبخ ؟','callback_data'=>"A4"]],
[['text'=>'الرقص ؟','callback_data'=>"A5"]],
]
])
]);
}
if($data == "A1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنتَ شخص يُحب العزلة مع إنكَ لديكَ الكثير من الأصدقاء ، أنتَ شخص حنون وصادق في مشاعرِه ، رومانسي قي بعضِ الاحيان ، طبيعي لاتُحب التصنع .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q2"]],
]
])
]);
}
if($data == "A2"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص غير طموح تُضيع الكثير من وقتِك ، غالباً ماتفشل في علاقاتِك ، شخصيتُكَ قوية ، غير جاد في عِلاقات الحُب ، شخص قنوع بِما لديه .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q2"]],
]
])
]);
}
///@you_sef_kh ///

if($data == "A3"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنتَ شخص رومانسي ، طموح جداً لاتبحث عن الحُب بل تبحث عن الوفاء ، نضراتُك دائماً مُرتبكة ، حساس ، أنتَ شخص يُحب النوم والأحلام ، لديكَ قلق عِندما تواجِه مَن تُحب .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q2"]],
]
])
]);
}
if($data == "A4"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنتَ شخص مرح وخفيف الظل ، لاتؤمن بالحُب مِن النظرة الأولى ، شخصيتُكَ ضعيفة جداً ، مُتكبر ، اصدقائُكَ مُحددون و قليلون .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q2"]],
]
])
]);
}
if($data == "A5"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنتَ شخص راقي تتميز بِصفات لا يتملكها كُل الناس ، جميل ، في اغلب الأوقات رومانسي ، حساس وتُحب الأناقة .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q2"]],
]
])
]);
}
if($data == "Q2"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"السؤال الثاني: ماهو لونكَ المُفصل ؟",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'بنفسجي؟','callback_data'=>"B1"],['text'=>'برتقالي؟','callback_data'=>"B2"]],
[['text'=>'ازرق؟','callback_data'=>"B3"],['text'=>'احمر؟','callback_data'=>"B4"]],
[['text'=>'اصفر؟','callback_data'=>"B5"],['text'=>'اخضر؟','callback_data'=>"B6"]],
]
])
]);
}
if($data == "B1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"نت شخص بسيط ومبدع ، اجتماعي ، جدير بثقه الجميع ، تحب تكوين علاقات جديدة ، تمتلك روح الدعابه والحكمه في نفس الوقت .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q3"]],
]
])
]);
}
if($data == "B2"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص جذاب ، ودود ، نشيط ، عفوي ، تحب إسعاد الآخرين حتى لوكان ذلك ع حساب سعادتك الشخصية ، طيب القلب ، مخلص لعائلتك واصدقائك .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q3"]],
]
])
]);
}
///@you_sef_kh ///

if($data == "B3"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص عفوي ، جميل ، أنيق ، تحب أن تبذل كُل مافي وسعك لتثبت نفسك وللآخرين أنك الافضل على الإطلاق ، رومانسي ، شجاع .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q3"]],
]
])
]);
}
if($data == "B4"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص لبق ، لديك أخلاق عالية ، نشيط ، عاطفي ، إجتماعي ، احياناً غيور .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q3"]],
]
])
]);
}
if($data == "B5"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص قيادي ، لديك القدرة على فهم المشاكل وحلَّها ، تتمتع بشخصيه قوية ، هادئة وعقلانية ، تحفظ الاسرار .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q3"]],
]
])
]);
}
if($data == "B6"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص حذر ، لاتثق بالآخرين بسهولة ولاتقع بالحب بسهولة ايضاً ، قادر على تحمُل المسؤولية ، ومُتقِن لِعملك .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q3"]],
]
])
]);
}
if($data == "Q3"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"السؤال الثالث: أختر رقم من الارقام التالية",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'1','callback_data'=>"C1"],['text'=>'5','callback_data'=>"C2"]],
[['text'=>'2','callback_data'=>"C3"],['text'=>'7','callback_data'=>"C4"]],
[['text'=>'4','callback_data'=>"C5"],['text'=>'8','callback_data'=>"C6"]],
]
])
]);
}
if($data == "C1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"مايميزك عن غيرك هو أنك تعتمد ع مبدأ كل شيء أو لاشيء في حياتك ، فأنت لا تختار الوسطية ولا ترضى بأنصاف الحلول ، أما مشاعر الحب لديك تنقلب بيرعة الى كره ونفور ، يعتبرك الآخرين سريع الغضب و مندفع ولا تتصرف بعقلانية .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q4"]],
]
])
]);
}
if($data == "C2"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"شخصيتك من اكثر إثارة للجدل ، فمحاولة حل الالغاز الأكثر تعقيدا أسهل من فهم شخصيتك ، السبب يرتبط بأنك مازلت تحاول اكتشاف ذاتك فكلما تكتشف مجموع من الخصال الخاصه بك تقوم يتغيير شخصيتك و تبدء ببناء شخصيه جديدة أما الآخرون فيعتقدون أنك من النوعيه المتحفظة الغريبة بعض الشيء .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q4"]],
]
])
]);
}
if($data == "C3"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"نت عبارة عن كتاب مفتوح ، شخصيه اجتماعيه ومحبوبة ، مشكلتك الوحيدة في أنك تقع في الحب بسهولة ، والبعض يستخدم طيبه قلبك لأستغلالك وإلحاق الأذى بِك ، أنت تعيش وفق مبدأ المخاطرة والخسارة أفضل من عدم القيام بشيء ، تحاول اخفاء جانبك الحساس عن الآخرين لتحمي نفسك .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q4"]],
]
])
]);
}
if($data == "C4"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"نت من الاشخاص الذين يخافون السباحة عكس التيار ، تملك نظره مميزة وفريدة تجاه العالم ، رغم قناعاتك واهتماماتك التي تبدو غريبه للآخرين ، المقابل أنت لاتكترث كثيراً لِما يظنون أو يفكرون ، أنت من النوعيه التي لاتسير بسكل أعمى خلف الحشود ، ولاتمتلك عقليه القطيع ، لاتخاف من رأي المجتمع .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q4"]],
]
])
]);
}
if($data == "C5"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت تميل الى رؤيه المعاني العميقه المرتبطه بكل شيء في حياتك ، أنت بعيد كل البعد عن الأندفاع والعشوائيه وتفكر بكل خطوة تقوم بها بشكل عقلاني ومنطقي الآخرون يعتبرونك حل لمشاكلهم لذلك يلجأون إليك للحصول ع النصائح .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q4"]],
]
])
]);
}
if($data == "C6"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخص عقلاني وحكيم بغض النظر عن عمرك ، وكأنك تحمل خبرة سنوات طويلة جداً جعلتك تملك نظرة مميزة للعالم ، رغم كونك من الاشخاص الذين يتعلمون من اخطائهم ، لكنك تدرك أن حياتك لن تسير دائما كما تريد او تخطط لها .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q4"]],
]
])
]);
}
if($data == "Q4"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"السؤال الرابع : ماهو اكثر شي تحبه ؟",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'القطط؟','callback_data'=>"D1"],['text'=>'الغيوم؟','callback_data'=>"D2"]],
[['text'=>'النحل؟','callback_data'=>"D3"],['text'=>'الشجر؟','callback_data'=>"D4"]],
[['text'=>'الورد؟','callback_data'=>"D5"]],
]
])
]);
}
if($data == "D1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخصية محبوبة جدا من قبل أصدقائك.",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q5"]],
]
])
]);
}
if($data == "D2"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"تمتلك شخصية قوية وجادة ومحبة للنقاش ، لا تعرف الكسل ونشيط دائما في كل اعمالك .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q5"]],
]
])
]);
}
if($data == "D3"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>" أنت تمتلك شخصية مزاجية ومتعدلبة دائما لديك غرور وكبرياء قوي.",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q5"]],
]
])
]);
}
if($data == "D4"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>" أنت انسان حساس تنجرح من ابسط الامور .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q5"]],
]
])
]);
}
if($data == "D5"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت  شخصية كريمة جدا لديك الكثير من الطيبة والحنية وانت مثال على الصبر وحب الخير لكل الناس .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"Q5"]],
]
])
]);
}
if($data == "Q5"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"السؤال الخامس: لو خيروك ترسم اشكال هندسية ماذا ستختار ؟",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'مربع؟','callback_data'=>"E1"],['text'=>'مثلث؟','callback_data'=>"E2"]],
[['text'=>'دائرة؟','callback_data'=>"E3"],['text'=>'مستطيل؟','callback_data'=>"E4"]],
]
])
]);
}
if($data == "E1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت منطقي وعقلاني أكثر من كونه عاطفي ، لا يحب التأخر عن المواعيد المحددة ويلتزم بها ، يحب النظام ولا يميل للفوضى كثيرا ، يمتاز بقدرته على الإعداد والتخطيط ، يهتم بالتفاصيل ودقيق في مواعيده ووعوده ، يميل أحيانًا للعزلة بسبب ارتياحه لها ، شخصية تقدر ولا تتغير سريعا ،  وفي ومخلص ويحترمه الآخرون ، لا حب المجازفات والمخاطرات ، يميل لكل ما هو مضمون ، ومعروفة نتيجته مسبقا.",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"95"]],
]
])
]);
}
if($data == "E2"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"أنت شخصية قوية وحاسمة وواثق جدا من نفسه ، ذكي وله قدرة كبيرة على التركيز ، يأخذ القرارات الصحيحة والحاسمة ، جدي في تحقيق هدفه ، لا يحب التأخر عن مواعيده ويحرص على الوصول مبكرا ومنهم من يقاطع غيره أثناء الكلام ، ملتزم بالتميز والتفوق ، واضح ولا يحب  اللف والدوران والكذب ، يجيد التعامل مع الأزمات ، مخلص في واجباته وأعماله ، يصلح للقيادة وتولي زمام الأمور ، سريع الغضب ولا يعترف بأخطائه أحياناً .",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"95"]],
]
])
]);
}
if($data == "E3"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"يحب التعامل مع الناس بلطف ، ويحب التبسم في وجوههم ، يمدح الاخرين ويحفزهم خاصة إذا طلب رأيه ومساعدته في امرا ما ، لديه القدرة على إقناع الآخرين وإثبات رأيه ، يتمتع بخفة الدم وتقبله من قبل الآخرين وحب الناس لتواجده معهم ، رقيق المشاعر ومجامل ويحب الهدوء ويجد  راحته فيه ، يحب الإحتفاظ بالذكريات ، مشاعره حفيقية وليست مزيفة مثل: الإهتمام ، الإخلاص ، الولاء ، الثقة ، الدعم ، الرعاية.  تسيطر عليهم عاطفتهم أحيانًا مما يوقعهم في المشاكل ، كثير اللوم النفسي عند ارتكابابه لخطا ما خاصة اذا أثر على نفسية أحد.",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"95"]],
]
])
]);
}
if($data == "E4"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"غير مستقر في وقته الحالي ويمر بالكثير من التحولات النفسية ، متقلب المزاج وينسى كثيرة ولا تسير حياته بالشكل الذي يريده ، وهو في طريق تغيير حياته والبحث عن حياة أفضل ، هو ليس أقل من غيره ولكنه لم يجد نفسيه بعد ولا يعلم امكانياته وما هو قادر عليه  ليس لديه اهداف يسعى اليها في الفترة الحالية واهم ما يفترض به أن يفعله في هذا الوقت هو ايجاد نفسه الحقيقية اللتي تتناسب معه.",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• السوال التالي 📧.','callback_data'=>"95"]],
]
])
]);
}
if($data == "95"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"عذرا عزيزي تم الانتهاء من الاسأله سيتم اضافه العديد من الاسئله في القريب العاجل .
قم بمعرفه شخصيتك في كلمه ..",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• تحليل الان .🧾','callback_data'=>"F1"]],
]
])
]);
}
$SK = array("مغامر ،🤍","فضولي ،🌿","شجاع ،💪","محبوب ،😻","كسول ،😴","غيور ،🤦‍♂️","منعزل ،👩‍🦯","اجتماعي ،🙋‍♂️","عصبي ،😾","مسالم ،💗","حنون ،😽");
$sz = array_rand($SK, 1);
$sau = $SK[$sz];
if($data == "F1"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• تم معرفه شخصيتك الان ..
• شخصيتك 📄👇🏻..
• $sau ؛

• قم بمشاركه البوت ..",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'• البدايه 📨.','callback_data'=>"5"]],
]
])
]);
}
$name2 = $update->callback_query->from->first_name;
if($data == "5"){
bot('editMessagetext',[
'chat_id'=>$chat_id2,
'message_id'=>$message_id2,
'text'=>"• اهلا بك ؛ [$name2](tg://user?id=$chat_id) 
- في بوت تحليل الشخصية ♥️.
- كل ماعليك هو الاجابة ع الاسألة التالية🧾.
- سيقوم البوت بتحليل شخصيتك .
- من خلال اجابتك على الاسألة الخمسة ..
- كل ما عليك الاجابه علئ بعض الاسئله ..
• شارك البوت الان مع اصدقائك ..",
'parse_mode' => "MarkDown",
'disable_web_page_preview' => true,
'reply_markup'=>json_encode([ 
'inline_keyboard'=>[
[['text'=>'إبدأ بتحليل شخصيتك .📄','callback_data'=>"Q1"]],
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