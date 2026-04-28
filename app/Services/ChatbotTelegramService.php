<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotTelegramService
{
    protected $baseUrl;
    protected $token;
    protected $chatId;

    public function __construct()
    {
        // Ambil dari .env. Centered-text agar pesan terlihat di tengah.
        $this->baseUrl = env('TELEGRAM_BOT_BASE_URL');
        $this->token = env('TELEGRAM_BOT_TOKEN');
        $this->chatId =  env('TELEGRAM_GROUP_ID');
    }

    /**
     * Kirim pesan sederhana ke Telegram.
     * 
     * @param string $message Isi pesan
     * @param string|null $chatId ID Chat (default: grup yang terhubung di .env)
     * @return bool
     */
    public function sendMessage(string $message, string $tempPath, string $fileName)
    {
        $url = "https://api.telegram.org/bot{$this->token}/sendDocument";

        try {

            $response = Http::attach(
                'document',                      
                file_get_contents($tempPath),    
                $fileName                        
            )->post($url, [
                'chat_id' => $this->chatId,
                'caption' => $message,
                'text' => $message,
                'parse_mode' => 'Markdown',
            ]);


            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            if ($response->successful()) {
                Log::info('Telegram message sent successfully.');
                return true;
            } else {
                Log::error('Failed to send Telegram message: ' . $response->body());
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Telegram send failed: ' . $e->getMessage());
            return false;
        }
    }
}
