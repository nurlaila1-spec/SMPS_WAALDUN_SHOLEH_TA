<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class TelegramTestController extends Controller
{
    public function index()
    {
        $token = config('services.telegram.bot_token');

        if (empty($token)) {
            return response()->json([
                'success' => false,
                'message' => 'Token Telegram Bot belum dikonfigurasi.'
            ], 500);
        }

        try {
            $response = Http::acceptJson()
                ->timeout(20)
                ->get("https://api.telegram.org/bot{$token}/getMe");

            $result = $response->json();

            if (!$response->successful() || !($result['ok'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Koneksi Telegram gagal.',
                    'telegram_error' => $result['description'] ?? 'Telegram tidak memberikan keterangan.'
                ], 502);
            }

            return response()->json([
                'success' => true,
                'message' => 'Koneksi Telegram berhasil.',
                'bot_name' => $result['result']['first_name'] ?? null,
                'bot_username' => $result['result']['username'] ?? null
            ]);

        } catch (ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Laravel tidak dapat terhubung ke server Telegram.'
            ], 503);
        }
    }

    public function getUpdates()
    {
        $token = config('services.telegram.bot_token');

        if (empty($token)) {
            return response()->json([
                'success' => false,
                'message' => 'Token Telegram Bot belum dikonfigurasi.'
            ], 500);
        }

        try {
            $response = Http::acceptJson()
                ->timeout(20)
                ->get("https://api.telegram.org/bot{$token}/getUpdates");

            $result = $response->json();

            if (!$response->successful() || !($result['ok'] ?? false)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil pembaruan Telegram.',
                    'telegram_error' => $result['description'] ?? 'Telegram tidak memberikan keterangan.'
                ], 502);
            }

            $updates = $result['result'] ?? [];

            $chats = collect($updates)
                ->map(function ($update) {
                    return data_get($update, 'message.chat')
                        ?? data_get($update, 'edited_message.chat')
                        ?? data_get($update, 'callback_query.message.chat');
                })
                ->filter()
                ->unique('id')
                ->map(function ($chat) {
                    return [
                        'chat_id' => $chat['id'] ?? null,
                        'first_name' => $chat['first_name'] ?? null,
                        'username' => $chat['username'] ?? null,
                        'type' => $chat['type'] ?? null
                    ];
                })
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Pembaruan Telegram berhasil diambil.',
                'chats' => $chats
            ]);

        } catch (ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Laravel tidak dapat terhubung ke server Telegram.'
            ], 503);
        }
    }
}