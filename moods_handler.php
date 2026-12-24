<?php
/**
 * Moods Handler
 * معالج الحالات/الأزاج (Moods)
 * 
 * معالج الحالات الخاص بنقطة الدخول الحديثة
 * ملفات mood1.php - mood36.php القديمة منفصلة ومحمية بـ legacy_guard.php
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/telegram_api.php';
require_once __DIR__ . '/database.php';

class MoodsHandler {
    private $db;
    private $telegram;
    private $moods;
    
    public function __construct($telegram = null) {
        $this->db = Database::getInstance();
        $this->telegram = $telegram !== null ? $telegram : new TelegramBot();
        $this->loadMoods();
    }

    public function setTelegram($telegram) {
        if (is_object($telegram)) {
            $this->telegram = $telegram;
        }
    }
    
    /**
     * تحميل قائمة الأزاج المتاحة
     */
    private function loadMoods() {
        $this->moods = [
            'happy' => [
                'emoji' => '😊',
                'name' => 'سعيد',
                'messages' => [
                    'ما أجمل هذا الشعور! 🌞',
                    'شارك فرحتك مع الآخرين 💝',
                    'اليوم يوم رائع بالفعل! ✨'
                ]
            ],
            'sad' => [
                'emoji' => '😢',
                'name' => 'حزين',
                'messages' => [
                    'كل حزن سيمضي... 💙',
                    'الله يخفف عليك الأحزان 🤲',
                    'قد تكون الحياة أقسى قليلاً اليوم، لكن غد أفضل ☀️'
                ]
            ],
            'angry' => [
                'emoji' => '😠',
                'name' => 'غاضب',
                'messages' => [
                    'خذ نفساً عميقاً 🌬️',
                    'هذا الشعور سيمر... 🧘',
                    'اصبر وستجد السلام 🕊️'
                ]
            ],
            'tired' => [
                'emoji' => '😴',
                'name' => 'متعب',
                'messages' => [
                    'تستحق الراحة 💤',
                    'نم قليلاً وستشعر بتحسن 🛌',
                    'الراحة هي أفضل علاج ✨'
                ]
            ],
            'excited' => [
                'emoji' => '🤩',
                'name' => 'متحمس',
                'messages' => [
                    'طاقتك عالية جداً! ⚡',
                    'استثمر هذه الطاقة فيما تحب 🎯',
                    'أنت قادر على كل شيء اليوم! 💪'
                ]
            ],
            'calm' => [
                'emoji' => '🧘',
                'name' => 'هادئ',
                'messages' => [
                    'السلام الداخلي أجمل شعور 🙏',
                    'استمتع بهذا الهدوء 🌿',
                    'الحياة الحقيقية في اللحظات الهادئة 🍃'
                ]
            ],
            'anxious' => [
                'emoji' => '😰',
                'name' => 'قلق',
                'messages' => [
                    'القلق لن يغير شيء... 🧘',
                    'ركز على ما تستطيع فعله فقط 🎯',
                    'الله يحمل عنك الهموم 🤲'
                ]
            ],
            'motivated' => [
                'emoji' => '🚀',
                'name' => 'مندفع',
                'messages' => [
                    'الآن الوقت المناسب للبدء! 🎬',
                    'لا تضيع هذا الدافع 💨',
                    'الاستمرارية مفتاح النجاح 🔑'
                ]
            ]
        ];
    }
    
    /**
     * الحصول على قائمة الأزاج
     */
    public function getMoodsList() {
        return array_keys($this->moods);
    }
    
    /**
     * الحصول على معلومات مزاج معين
     */
    public function getMoodInfo($moodId) {
        return $this->moods[$moodId] ?? null;
    }
    
    /**
     * عرض قائمة الأزاج
     */
    public function displayMoodsMenu($chatId) {
        $keyboard = [
            'inline_keyboard' => []
        ];
        
        foreach ($this->moods as $id => $mood) {
            $keyboard['inline_keyboard'][] = [
                [
                    'text' => $mood['emoji'] . ' ' . $mood['name'],
                    'callback_data' => 'mood_' . $id
                ]
            ];
        }
        
        $text = "😊 <b>كيف تشعر الآن؟</b>\n\n";
        $text .= "اختر حالتك الحالية لنرسل لك الرسالة المناسبة:";
        
        return $this->telegram->sendMessage($chatId, $text, [
            'reply_markup' => json_encode($keyboard),
            'parse_mode' => 'HTML'
        ]);
    }
    
    /**
     * معالجة اختيار مزاج
     */
    public function handleMoodSelection($chatId, $moodId, $messageId = null) {
        $mood = $this->getMoodInfo($moodId);
        
        if (!$mood) {
            return $this->telegram->sendMessage($chatId, "❌ مزاج غير معروف");
        }
        
        // اختيار رسالة عشوائية من الرسائل المتاحة
        $message = $mood['messages'][array_rand($mood['messages'])];
        
        $text = $mood['emoji'] . " <b>" . $mood['name'] . "</b>\n\n";
        $text .= $message . "\n\n";
        $text .= "═══════════════════════\n";
        $text .= "💝 نتمنى لك يوماً جميلاً! ☀️";
        
        // الخيارات الإضافية
        $keyboard = [
            'inline_keyboard' => [
                [
                    ['text' => '↩️ رجوع', 'callback_data' => 'moods_menu']
                ],
                [
                    ['text' => '📞 اتصل بالدعم', 'callback_data' => 'support'],
                    ['text' => '💬 اقترح شيئاً', 'callback_data' => 'suggest']
                ]
            ]
        ];
        
        if ($messageId) {
            // تحرير الرسالة السابقة
            return $this->telegram->editMessageText($chatId, $messageId, $text, [
                'reply_markup' => json_encode($keyboard),
                'parse_mode' => 'HTML'
            ]);
        } else {
            // إرسال رسالة جديدة
            return $this->telegram->sendMessage($chatId, $text, [
                'reply_markup' => json_encode($keyboard),
                'parse_mode' => 'HTML'
            ]);
        }
    }
    
    /**
     * حفظ حالة المستخدم
     */
    public function saveMoodLog($userId, $moodId) {
        $timestamp = date('Y-m-d H:i:s');
        
        $data = [
            'user_id' => $userId,
            'mood' => $moodId,
            'timestamp' => $timestamp
        ];
        
        // Keep routine mood selections out of the error log.
        logInfo("Mood Selected", $data);
        
        return true;
    }
    
    /**
     * الحصول على إحصائيات الأزاج
     */
    public function getMoodStats($userId = null) {
        $stats = [];
        
        // يمكن جلب البيانات من قاعدة البيانات
        // هنا مثال بسيط
        foreach ($this->moods as $id => $mood) {
            $stats[$id] = 0;
        }
        
        return $stats;
    }
    
    /**
     * تحليل اتجاه الحالة النفسية
     */
    public function analyzeTrend($userId, $days = 7) {
        // تحليل تطور حالة المستخدم على مدى أيام
        $trend = [
            'average_mood' => 'neutral',
            'trend' => 'stable',
            'improvement' => false,
            'days_data' => []
        ];
        
        // يمكن حساب هذا من قاعدة البيانات
        
        return $trend;
    }
}

// دالة مساعدة عام
function getMoodsHandler($telegram = null) {
    static $handler = null;
    if ($handler === null) {
        $handler = new MoodsHandler($telegram);
    } elseif (is_object($telegram)) {
        $handler->setTelegram($telegram);
    }
    return $handler;
}
