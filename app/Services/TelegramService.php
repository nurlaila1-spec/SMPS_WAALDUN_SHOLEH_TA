<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    /**
     * Mengirim pesan ke Admin.
     */
    public function sendAdminMessage(string $message): bool
    {
        $chatId = config('services.telegram.admin_chat_id');

        if (!$chatId) {
            Log::error('Chat ID Admin Telegram belum diatur.');
            return false;
        }

        return $this->sendMessage(
            (string) $chatId,
            $message
        );
    }

    /**
     * Mengirim pesan ke Chat ID Telegram tertentu.
     * Digunakan untuk Admin maupun Guru.
     */
    public function sendMessage(
        string|int $chatId,
        string $message
    ): bool {
        $token = config('services.telegram.bot_token');

        if (!$token || !$chatId) {
            Log::error('Token atau Chat ID Telegram belum diatur.');
            return false;
        }

        try {
            $response = Http::timeout(15)->post(
                "https://api.telegram.org/bot{$token}/sendMessage",
                [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ]
            );

            if (
                !$response->successful() ||
                $response->json('ok') !== true
            ) {
                Log::error('Gagal mengirim pesan Telegram.', [
                    'chat_id' => $chatId,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return false;
            }

            return true;

        } catch (\Throwable $e) {
            Log::error('Telegram notification error.', [
                'chat_id' => $chatId,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}