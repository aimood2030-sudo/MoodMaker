<?php
/**
 * Telegram Bot API Handler
 * معالج API التيليجرام
 * يتعامل مع جميع عمليات الاتصال بـ Telegram Bot API
 */

require_once __DIR__ . '/config.php';

class TelegramBot {
    private $token;
    private $apiUrl = 'https://api.telegram.org/bot';
    
    public function __construct($token = null) {
        $this->token = $token ?? TELEGRAM_BOT_TOKEN;
    }
    
    /**
     * إرسال طلب إلى API التيليجرام
     * @param string $method اسم الدالة (sendMessage, sendPhoto, etc)
     * @param array $data البيانات المراد إرسالها
     * @return stdClass|null النتيجة
     */
    public function call($method, $data = []) {
        $url = $this->apiUrl . $this->token . '/' . $method;
        
        try {
            $response = $this->sendRequest($url, $data);
            
            if ($response === false) {
                logError("API Call Failed", ['method' => $method, 'url' => $url]);
                return null;
            }
            
            $decoded = json_decode($response);
            
            if (!$decoded->ok) {
                logError("Telegram API Error", [
                    'method' => $method,
                    'error_code' => $decoded->error_code ?? 'unknown',
                    'description' => $decoded->description ?? 'unknown'
                ]);
                return null;
            }
            
            return $decoded->result ?? $decoded;
        } catch (Exception $e) {
            logError("Exception in API Call", ['error' => $e->getMessage()]);
            return null;
        }
    }
    
    /**
     * إرسال طلب HTTP الآمن
     * @param string $url الرابط
     * @param array $data البيانات
     * @return string|false
     */
    private function sendRequest($url, $data = []) {
        $useMultipart = $this->hasFileInData($data);
        
        if ($useMultipart) {
            return $this->sendMultipartRequest($url, $data);
        } else {
            return $this->sendFormRequest($url, $data);
        }
    }
    
    /**
     * التحقق من وجود ملف في البيانات
     */
    private function hasFileInData($data) {
        foreach ($data as $value) {
            if ($value instanceof CURLFile) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * إرسال طلب Form مع التحقق من SSL
     */
    private function sendFormRequest($url, $data) {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($data),
                'timeout' => 30,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            $error = error_get_last();
            logError("HTTP Request Failed", [
                'url' => $url,
                'error' => $error['message'] ?? 'Unknown error'
            ]);
        }
        
        return $response;
    }
    
    /**
     * إرسال طلب Multipart (للملفات) مع التحقق من SSL
     */
    private function sendMultipartRequest($url, $data) {
        $boundary = uniqid();
        $body = $this->buildMultipartBody($data, $boundary);
        
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: multipart/form-data; boundary=$boundary\r\n",
                'content' => $body,
                'timeout' => 60,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === false) {
            $error = error_get_last();
            logError("Multipart Request Failed", [
                'url' => $url,
                'error' => $error['message'] ?? 'Unknown error'
            ]);
        }
        
        return $response;
    }
    
    /**
     * بناء جسم الطلب Multipart
     */
    private function buildMultipartBody($data, $boundary) {
        $body = '';
        
        foreach ($data as $key => $value) {
            $body .= "--$boundary\r\n";
            
            if ($value instanceof CURLFile) {
                $filename = basename($value->getFilename());
                $content = file_get_contents($value->getFilename());
                $body .= "Content-Disposition: form-data; name=\"$key\"; filename=\"$filename\"\r\n";
                $body .= "Content-Type: " . $value->getMimeType() . "\r\n\r\n";
                $body .= $content . "\r\n";
            } else {
                $body .= "Content-Disposition: form-data; name=\"$key\"\r\n\r\n";
                $body .= $value . "\r\n";
            }
        }
        
        $body .= "--$boundary--\r\n";
        return $body;
    }
    
    /**
     * إرسال رسالة نصية
     */
    public function sendMessage($chatId, $text, $options = []) {
        $data = array_merge([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML'
        ], $options);
        
        return $this->call('sendMessage', $data);
    }
    
    /**
     * إرسال صورة
     */
    public function sendPhoto($chatId, $photo, $caption = '', $options = []) {
        $data = array_merge([
            'chat_id' => $chatId,
            'photo' => $photo,
            'caption' => $caption
        ], $options);
        
        return $this->call('sendPhoto', $data);
    }
    
    /**
     * تحرير رسالة
     */
    public function editMessageText($chatId, $messageId, $text, $options = []) {
        $data = array_merge([
            'chat_id' => $chatId,
            'message_id' => $messageId,
            'text' => $text,
            'parse_mode' => 'HTML'
        ], $options);
        
        return $this->call('editMessageText', $data);
    }
    
    /**
     * الحصول على معلومات البوت
     */
    public function getMe() {
        return $this->call('getMe');
    }
    
    /**
     * الحصول على معلومات الويب هوك
     */
    public function getWebhookInfo() {
        return $this->call('getWebhookInfo');
    }
    
    /**
     * تعيين الويب هوك
     */
    public function setWebhook($url, $allowedUpdates = []) {
        $data = [
            'url' => $url,
            'allowed_updates' => json_encode($allowedUpdates),
            'drop_pending_updates' => 'true'
        ];
        
        return $this->call('setWebhook', $data);
    }
    
    /**
     * الإجابة على استعلام الزر
     */
    public function answerCallbackQuery($callbackQueryId, $text = '', $options = []) {
        $data = array_merge([
            'callback_query_id' => $callbackQueryId,
            'text' => $text
        ], $options);
        
        return $this->call('answerCallbackQuery', $data);
    }
    
    /**
     * إعادة توجيه رسالة
     */
    public function forwardMessage($chatId, $fromChatId, $messageId) {
        return $this->call('forwardMessage', [
            'chat_id' => $chatId,
            'from_chat_id' => $fromChatId,
            'message_id' => $messageId
        ]);
    }
}

// إنشاء instance عام يمكن استخدامه في أي مكان
$telegram = new TelegramBot();

/**
 * دالة مساعدة عامة
 */
function sendTelegram($method, $data) {
    global $telegram;
    return $telegram->call($method, $data);
}

?>
