<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class TelegramService
{
    public function sendMessage(string $chatId, string $message): bool
    {
        $token = config('services.telegram.bot_token');

        if (empty($token)) {
            throw new RuntimeException(
                'Token Telegram Bot belum dikonfigurasi.'
            );
        }

        $chatId = trim($chatId);
        $message = trim($message);

        if (!preg_match('/^-?\d+$/', $chatId)) {
            throw new RuntimeException(
                'Chat ID Telegram tidak valid.'
            );
        }

        if ($message === '') {
            throw new RuntimeException(
                'Pesan Telegram tidak boleh kosong.'
            );
        }

        if (mb_strlen($message) > 4096) {
            throw new RuntimeException(
                'Pesan Telegram melebihi batas 4096 karakter.'
            );
        }

        try {
            $response = Http::acceptJson()
                ->asForm()
                ->timeout(20)
                ->post(
                    "https://api.telegram.org/bot{$token}/sendMessage",
                    [
                        'chat_id' => $chatId,
                        'text' => $message,
                    ]
                );

            $result = $response->json();

            if (
                !$response->successful() ||
                !($result['ok'] ?? false)
            ) {
                throw new RuntimeException(
                    $result['description']
                    ?? 'Telegram gagal mengirim pesan.'
                );
            }

            return true;
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Laravel tidak dapat terhubung ke server Telegram.',
                0,
                $e
            );
        }
    }
}