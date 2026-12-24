<?php
/**
 * Chat Message Handler
 * معالج الرسائل والمحادثات
 * يتعامل مع جميع أنواع التفاعلات من المستخدمين
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/telegram_api.php';
require_once __DIR__ . '/database.php';

class ChatHandler {
    private $update;
    private $message;
    private $callbackQuery;
    private $telegram;
    private $db;
    
    // معرّفات
    private $chatId;
    private $userId;
    private $username;
    private $firstName;
    private $messageId;
    private $messageText;
    private $callbackData;
    
    public function __construct($update, $telegramBot = null) {
        $this->update = $update;
        $this->telegram = $telegramBot ?? new TelegramBot();
        $this->db = Database::getInstance();
        
        $this->parseUpdate();
    }
    
    /**
     * تحليل الـ Update من التيليجرام
     */
    private function parseUpdate() {
        // معالجة الرسائل العادية
        if (isset($this->update->message)) {
            $this->message = $this->update->message;
            $this->chatId = $this->message->chat->id;
            $this->userId = $this->message->from->id;
            $this->username = $this->message->from->username ?? null;
            $this->firstName = $this->message->from->first_name ?? 'User';
            $this->messageId = $this->message->message_id;
            $this->messageText = $this->message->text ?? '';
        }
        
        // معالجة استعلامات الأزرار (Callback Queries)
        if (isset($this->update->callback_query)) {
            $this->callbackQuery = $this->update->callback_query;
            $this->chatId = $this->callbackQuery->message->chat->id;
            $this->userId = $this->callbackQuery->from->id;
            $this->username = $this->callbackQuery->from->username ?? null;
            $this->firstName = $this->callbackQuery->from->first_name ?? 'User';
            $this->messageId = $this->callbackQuery->message->message_id;
            $this->callbackData = $this->callbackQuery->data;
        }
    }
    
    /**
     * الحصول على معلومات الرسالة
     */
    public function getMessage() {
        return [
            'chatId' => $this->chatId,
            'userId' => $this->userId,
            'username' => $this->username,
            'firstName' => $this->firstName,
            'messageId' => $this->messageId,
            'text' => $this->messageText,
            'callbackData' => $this->callbackData
        ];
    }
    
    /**
     * معالجة الرسائل الواردة
     */
    public function handle() {
        // تسجيل الرسالة
        $this->logMessage();
        
        // التحقق من أن المستخدم من المسموح له
        if (!$this->isAuthorized()) {
            $this->handleUnauthorized();
            return;
        }
        
        // معالجة الأوامر
        if (!empty($this->messageText)) {
            if (substr($this->messageText, 0, 1) === '/') {
                $this->handleCommand();
            } else {
                $this->handleText();
            }
        }
        
        // معالجة استعلامات الأزرار
        if (!empty($this->callbackData)) {
            $this->handleCallback();
        }
    }
    
    /**
     * التحقق من التفويض
     */
    private function isAuthorized() {
        // السماح للمسؤول الرئيسي دائماً
        if ($this->userId == TELEGRAM_ADMIN_ID) {
            return true;
        }
        
        // يمكن إضافة تحقق من قاعدة البيانات هنا
        return true; // للآن نسمح للجميع
    }
    
    /**
     * التعامل مع المستخدمين غير المصرح لهم
     */
    private function handleUnauthorized() {
        $this->sendMessage("❌ عذراً، لا توجد لديك صلاحيات كافية للوصول إلى هذا البوت.");
    }
    
    /**
     * معالجة الأوامر (Commands)
     */
    private function handleCommand() {
        $command = trim(strtolower($this->messageText));
        $parts = explode(' ', $command);
        $cmd = $parts[0];
        $args = array_slice($parts, 1);
        
        switch ($cmd) {
            case '/start':
                $this->commandStart();
                break;
            case '/help':
                $this->commandHelp();
                break;
            case '/admin':
                $this->commandAdmin($args);
                break;
            case '/stats':
                $this->commandStats();
                break;
            case '/settings':
                $this->commandSettings($args);
                break;
            default:
                $this->sendMessage("❓ أمر غير معروف: {$cmd}\n" .
                                 "اكتب /help للحصول على قائمة الأوامر");
        }
    }
    
    /**
     * أمر /start
     */
    private function commandStart() {
        $message = "� <b>أهلاً وسهلاً بك!</b>\n\n";
        $message .= "مرحباً بك في <b>البوت الخاص بك</b> 🤖\n";
        $message .= "يمكنك الآن استخدام الخدمات المتاحة بسهولة وسرعة.\n\n";
        $message .= "• ابدأ بالتواصل مباشرة\n";
        $message .= "• استخدم الأزرار أدناه\n";
        $message .= "• اطلب المساعدة في أي وقت\n\n";
        $message .= "اكتب <b>/help</b> لمعرفة المزيد من الخيارات";
        
        $keyboard = [
            'inline_keyboard' => [
                [['text' => '📩 ابدأ الآن', 'callback_data' => 'start_now']],
                [['text' => '❓ المساعدة', 'callback_data' => 'help']],
                [['text' => '⚙️ الإعدادات', 'callback_data' => 'settings']],
            ]
        ];
        
        $this->sendMessage($message, ['reply_markup' => json_encode($keyboard)]);
    }
    
    /**
     * أمر /help
     */
    private function commandHelp() {
        $message = "🆘 <b>قائمة الأوامر</b>\n\n";
        $message .= "<b>الأوامر العامة:</b>\n";
        $message .= "/start - ابدأ من جديد\n";
        $message .= "/help - اعرض هذه الرسالة\n";
        $message .= "/stats - إحصائيات الاستخدام\n\n";
        $message .= "<b>الأوامر الإدارية:</b>\n";
        $message .= "/admin - قائمة الأوامر الإدارية\n";
        $message .= "/settings - الإعدادات\n\n";
        $message .= "💡 يمكنك أيضاً إرسال رقم الصفحة مباشرة (1-604)";
        
        $this->sendMessage($message);
    }
    
    /**
     * أمر /admin
     */
    private function commandAdmin($args) {
        if ($this->userId != TELEGRAM_ADMIN_ID) {
            $this->sendMessage("❌ هذا الأمر متاح للمسؤول فقط");
            return;
        }
        
        $message = "👨‍💼 <b>لوحة المسؤول</b>\n\n";
        $message .= "الخيارات المتاحة:\n";
        $message .= "• /admin users - إحصائيات المستخدمين\n";
        $message .= "• /admin broadcast - بث رسالة\n";
        $message .= "• /admin stats - إحصائيات النظام\n";
        
        $this->sendMessage($message);
    }
    
    /**
     * أمر /stats
     */
    private function commandStats() {
        // الحصول على إحصائيات من قاعدة البيانات
        $stats = $this->getStats();
        
        $message = "📊 <b>الإحصائيات</b>\n\n";
        $message .= "عدد المستخدمين: " . ($stats['users'] ?? 0) . "\n";
        $message .= "عدد الرسائل: " . ($stats['messages'] ?? 0) . "\n";
        $message .= "آخر تحديث: " . date('Y-m-d H:i:s');
        
        $this->sendMessage($message);
    }
    
    /**
     * أمر /settings
     */
    private function commandSettings($args) {
        $message = "⚙️ <b>الإعدادات</b>\n\n";
        $message .= "قريباً ستتوفر خيارات لتخصيص تجربتك...";
        
        $this->sendMessage($message);
    }
    
    /**
     * معالجة النصوص العادية
     */
    private function handleText() {
        $text = trim($this->messageText);
        
        // إذا كان النص رقم، قد يكون رقم صفحة
        if (is_numeric($text)) {
            $this->handlePageNumber((int)$text);
        } else {
            // معالجة البحث
            $this->handleSearch($text);
        }
    }
    
    /**
     * معالجة أرقام الصفحات
     */
    private function handlePageNumber($page) {
        if ($page < 1 || $page > 604) {
            $this->sendMessage("❌ رقم الصفحة يجب أن يكون بين 1 و 604");
            return;
        }
        
        // جلب صورة الصفحة
        $photoUrl = "http://www.daily-quran.com/quran/page_{$page}.jpg";
        $caption = "📖 الصفحة رقم: <b>$page</b>";
        
        $this->sendPhoto($photoUrl, $caption);
    }
    
    /**
     * معالجة البحث
     */
    private function handleSearch($query) {
        $this->sendMessage("🔍 البحث عن: <b>$query</b>\n\nقريباً ستتاح هذه الميزة");
    }
    
    /**
     * معالجة استعلامات الأزرار (Callbacks)
     */
    private function handleCallback() {
        $data = $this->callbackData;
        
        // الرد على الزر أولاً
        $this->answerCallback("تم معالجة الطلب ✅");
        
        // معالجة البيانات
        if (strpos($data, 'browse_') === 0) {
            $this->handleBrowseCallback($data);
        } elseif (strpos($data, 'listen_') === 0) {
            $this->handleListenCallback($data);
        } elseif ($data === 'settings') {
            $this->handleSettingsCallback();
        }
    }
    
    /**
     * معالجة استعلامات الاستعراض
     */
    private function handleBrowseCallback($data) {
        $this->editMessage("📖 اختر سورة أو أدخل رقم الصفحة");
    }
    
    /**
     * معالجة استعلامات الاستماع
     */
    private function handleListenCallback($data) {
        $this->editMessage("🎵 قريباً ستتاح ميزة الاستماع");
    }
    
    /**
     * معالجة استعلامات الإعدادات
     */
    private function handleSettingsCallback() {
        $this->editMessage("⚙️ الإعدادات قيد الإنشاء");
    }
    
    /**
     * إرسال رسالة
     */
    public function sendMessage($text, $options = []) {
        return $this->telegram->sendMessage($this->chatId, $text, $options);
    }
    
    /**
     * إرسال صورة
     */
    public function sendPhoto($photoUrl, $caption = '', $options = []) {
        return $this->telegram->sendPhoto($this->chatId, $photoUrl, $caption, $options);
    }
    
    /**
     * تحرير رسالة
     */
    public function editMessage($text, $options = []) {
        return $this->telegram->editMessageText($this->chatId, $this->messageId, $text, $options);
    }
    
    /**
     * الرد على استعلام الزر
     */
    public function answerCallback($text = '', $options = []) {
        if (isset($this->callbackQuery->id)) {
            return $this->telegram->answerCallbackQuery($this->callbackQuery->id, $text, $options);
        }
    }
    
    /**
     * تسجيل الرسالة
     */
    private function logMessage() {
        $log = [
            'user_id' => $this->userId,
            'username' => $this->username,
            'chat_id' => $this->chatId,
            'message' => $this->messageText ?? $this->callbackData ?? '',
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        logError("Message Logged", $log);
    }
    
    /**
     * الحصول على الإحصائيات
     */
    private function getStats() {
        $stats = [
            'users' => 0,
            'messages' => 0
        ];
        
        // يمكن استعلام قاعدة البيانات هنا
        
        return $stats;
    }
}

?>
