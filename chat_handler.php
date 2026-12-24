<?php
/**
 * Handle Telegram messages and callback queries.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/telegram_api.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/moods_handler.php';

class ChatHandler {
    private $update;
    private $message;
    private $callbackQuery;
    private $telegram;
    private $db;

    private $chatId;
    private $userId;
    private $username;
    private $firstName;
    private $messageId;
    private $messageText = '';
    private $callbackData = '';
    private $updateType = 'unknown';

    public function __construct($update, $telegramBot = null) {
        $this->update = is_object($update) ? $update : null;
        $this->telegram = $telegramBot !== null ? $telegramBot : new TelegramBot();
        $this->db = Database::getInstance();
        $this->parseUpdate();
    }

    private function parseUpdate() {
        if (!$this->update) {
            return;
        }

        $message = null;
        if (isset($this->update->message) && is_object($this->update->message)) {
            $message = $this->update->message;
            $this->message = $message;
            $this->updateType = 'message';
        } elseif (isset($this->update->edited_message) && is_object($this->update->edited_message)) {
            $message = $this->update->edited_message;
            $this->message = $message;
            $this->updateType = 'edited_message';
        }

        if ($message) {
            $this->chatId = isset($message->chat->id) ? $message->chat->id : null;
            $this->userId = isset($message->from->id) ? $message->from->id : null;
            $this->username = isset($message->from->username) ? $message->from->username : null;
            $this->firstName = isset($message->from->first_name) ? $message->from->first_name : 'User';
            $this->messageId = isset($message->message_id) ? $message->message_id : null;
            $this->messageText = isset($message->text) && is_string($message->text) ? $message->text : '';
        }

        if (isset($this->update->callback_query) && is_object($this->update->callback_query)) {
            $this->callbackQuery = $this->update->callback_query;
            $this->updateType = 'callback_query';
            $this->userId = isset($this->callbackQuery->from->id) ? $this->callbackQuery->from->id : null;
            $this->username = isset($this->callbackQuery->from->username) ? $this->callbackQuery->from->username : null;
            $this->firstName = isset($this->callbackQuery->from->first_name) ? $this->callbackQuery->from->first_name : 'User';
            $this->callbackData = isset($this->callbackQuery->data) && is_string($this->callbackQuery->data)
                ? $this->callbackQuery->data
                : '';

            if (isset($this->callbackQuery->message) && is_object($this->callbackQuery->message)) {
                $callbackMessage = $this->callbackQuery->message;
                $this->chatId = isset($callbackMessage->chat->id) ? $callbackMessage->chat->id : null;
                $this->messageId = isset($callbackMessage->message_id) ? $callbackMessage->message_id : null;
            }
        }
    }

    public function getMessage() {
        return [
            'chatId' => $this->chatId,
            'userId' => $this->userId,
            'username' => $this->username,
            'firstName' => $this->firstName,
            'messageId' => $this->messageId,
            'text' => $this->messageText,
            'callbackData' => $this->callbackData,
        ];
    }

    public function handle() {
        // Inline callbacks may not have a chat/message to edit; still answer them.
        if ($this->callbackQuery && $this->chatId === null) {
            $this->answerCallback();
            return true;
        }

        if ($this->chatId === null || $this->userId === null) {
            logError('Invalid Telegram Update', ['type' => $this->updateType]);
            return false;
        }

        $this->logMessage();

        if (!$this->isAuthorized()) {
            $this->handleUnauthorized();
            return true;
        }

        if ($this->callbackQuery) {
            $this->handleCallback();
            return true;
        }

        if ($this->messageText !== '') {
            if (strpos($this->messageText, '/') === 0) {
                $this->handleCommand();
            } else {
                $this->handleText();
            }
        }

        return true;
    }

    private function isAuthorized() {
        if ($this->isAdmin($this->userId)) {
            return true;
        }

        $allowed = array_filter(array_map('trim', explode(',', ALLOWED_USER_IDS)), 'strlen');
        // An empty allow-list keeps the bot public, as in the original version.
        return empty($allowed) || in_array((string) $this->userId, $allowed, true);
    }

    private function isAdmin($userId) {
        if (TELEGRAM_ADMIN_ID === '') {
            return false;
        }
        $admins = array_filter(array_map('trim', preg_split('/[,;\s]+/', TELEGRAM_ADMIN_ID)), 'strlen');
        return in_array((string) $userId, $admins, true);
    }

    private function handleUnauthorized() {
        $this->sendMessage('❌ عذراً، لا توجد لديك صلاحيات كافية للوصول إلى هذا البوت.');
    }

    private function handleCommand() {
        $parts = preg_split('/\s+/', trim($this->messageText));
        $cmd = strtolower(array_shift($parts));
        // Support /start@BotName while ignoring the bot username suffix.
        $cmd = preg_replace('/@.*$/', '', $cmd);
        $args = $parts;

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
                $safeCommand = htmlspecialchars($cmd, ENT_QUOTES, 'UTF-8');
                $this->sendMessage("❓ أمر غير معروف: {$safeCommand}\nاكتب /help للحصول على قائمة الأوامر");
        }
    }

    private function commandStart() {
        $message = "👋 <b>أهلاً وسهلاً بك!</b>\n\n";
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
            ],
        ];
        $this->sendMessage($message, ['reply_markup' => json_encode($keyboard)]);
    }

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

    private function commandAdmin($args) {
        if (!$this->isAdmin($this->userId)) {
            $this->sendMessage('❌ هذا الأمر متاح للمسؤول فقط');
            return;
        }

        if (isset($args[0]) && in_array(strtolower($args[0]), ['users', 'stats'], true)) {
            $this->commandStats();
            return;
        }

        $message = "👨‍💼 <b>لوحة المسؤول</b>\n\n";
        $message .= "الخيارات المتاحة:\n";
        $message .= "• /admin users - إحصائيات المستخدمين\n";
        $message .= "• /admin stats - إحصائيات النظام\n";
        $this->sendMessage($message);
    }

    private function commandStats() {
        $stats = $this->getStats();
        $message = "📊 <b>الإحصائيات</b>\n\n";
        $message .= 'عدد المستخدمين: ' . ($stats['users'] ?? 0) . "\n";
        $message .= 'عدد الرسائل: ' . ($stats['messages'] ?? 0) . "\n";
        $message .= 'آخر تحديث: ' . date('Y-m-d H:i:s');
        $this->sendMessage($message);
    }

    private function commandSettings($args) {
        $this->sendMessage("⚙️ <b>الإعدادات</b>\n\nقريباً ستتوفر خيارات لتخصيص تجربتك...");
    }

    private function handleText() {
        $text = trim($this->messageText);
        if ($text === '') {
            return;
        }

        if (ctype_digit($text)) {
            $this->handlePageNumber((int) $text);
        } else {
            $this->handleSearch($text);
        }
    }

    private function handlePageNumber($page) {
        if ($page < 1 || $page > 604) {
            $this->sendMessage('❌ رقم الصفحة يجب أن يكون بين 1 و 604');
            return;
        }

        $photoUrl = 'https://www.daily-quran.com/quran/page_' . $page . '.jpg';
        $caption = '📖 الصفحة رقم: <b>' . $page . '</b>';
        $this->sendPhoto($photoUrl, $caption);
    }

    private function handleSearch($query) {
        $safeQuery = htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
        $this->sendMessage("🔍 البحث عن: <b>{$safeQuery}</b>\n\nقريباً ستتاح هذه الميزة");
    }

    private function handleCallback() {
        // Always acknowledge the callback so Telegram stops showing a spinner.
        $this->answerCallback();
        $data = $this->callbackData;

        if (strpos($data, 'mood_') === 0) {
            $moodId = substr($data, 5);
            $handler = getMoodsHandler($this->telegram);
            if ($handler->getMoodInfo($moodId) === null) {
                $this->sendMessage('❌ مزاج غير معروف');
                return;
            }
            $handler->handleMoodSelection($this->chatId, $moodId, $this->messageId);
            $handler->saveMoodLog($this->userId, $moodId);
        } elseif ($data === 'moods_menu') {
            getMoodsHandler($this->telegram)->displayMoodsMenu($this->chatId);
        } elseif (strpos($data, 'browse_') === 0) {
            $this->handleBrowseCallback($data);
        } elseif (strpos($data, 'listen_') === 0) {
            $this->handleListenCallback($data);
        } elseif ($data === 'settings') {
            $this->handleSettingsCallback();
        } elseif ($data === 'start_now') {
            $this->commandStart();
        } elseif ($data === 'help') {
            $this->commandHelp();
        } elseif ($data === 'support' || $data === 'suggest') {
            $this->sendMessage('شكراً لاقتراحك. سيتم مراجعة الملاحظات.');
        } else {
            $this->sendMessage('ℹ️ هذا الزر غير مفعّل حالياً.');
        }
    }

    private function handleBrowseCallback($data) {
        $this->editMessage('📖 اختر سورة أو أدخل رقم الصفحة');
    }

    private function handleListenCallback($data) {
        $this->editMessage('🎵 قريباً ستتاح ميزة الاستماع');
    }

    private function handleSettingsCallback() {
        $this->editMessage('⚙️ الإعدادات قيد الإنشاء');
    }

    public function sendMessage($text, $options = []) {
        if ($this->chatId === null) {
            return null;
        }
        return $this->telegram->sendMessage($this->chatId, $text, $options);
    }

    public function sendPhoto($photoUrl, $caption = '', $options = []) {
        if ($this->chatId === null) {
            return null;
        }
        return $this->telegram->sendPhoto($this->chatId, $photoUrl, $caption, $options);
    }

    public function editMessage($text, $options = []) {
        if ($this->chatId === null || $this->messageId === null) {
            return null;
        }
        return $this->telegram->editMessageText($this->chatId, $this->messageId, $text, $options);
    }

    public function answerCallback($text = '', $options = []) {
        if (isset($this->callbackQuery->id)) {
            return $this->telegram->answerCallbackQuery($this->callbackQuery->id, $text, $options);
        }
        return null;
    }

    /** Log metadata only; never write message contents to an error log. */
    private function logMessage() {
        logInfo('Update Processed', [
            'update_id' => isset($this->update->update_id) ? $this->update->update_id : null,
            'type' => $this->updateType,
            'chat_id' => $this->chatId,
            'user_id' => $this->userId,
        ]);
    }

    private function getStats() {
        $stats = ['users' => 0, 'messages' => 0];

        try {
            $users = $this->db->fetchOne('SELECT COUNT(*) AS total FROM `' . TABLE_USERS . '`');
            $messages = $this->db->fetchOne('SELECT COUNT(*) AS total FROM `' . TABLE_MESSAGES_LOG . '`');
            if (is_array($users) && isset($users['total'])) {
                $stats['users'] = (int) $users['total'];
            }
            if (is_array($messages) && isset($messages['total'])) {
                $stats['messages'] = (int) $messages['total'];
            }
        } catch (Throwable $e) {
            logError('Stats Unavailable', ['exception' => get_class($e)]);
        }

        return $stats;
    }
}
