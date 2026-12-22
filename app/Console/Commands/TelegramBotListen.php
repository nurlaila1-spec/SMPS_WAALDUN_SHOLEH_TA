<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramBotListen extends Command
{
    protected $signature = 'telegram:listen';

    protected $description = 'Menjalankan Telegram Bot Presensi Waladun Sholeh';

    public function handle()
    {
        $token = config('services.telegram.bot_token');

        // Periksa token Telegram
        if (!$token) {
            $this->error('Token Telegram belum ditemukan di file .env.');
            return self::FAILURE;
        }

        $api = "https://api.telegram.org/bot{$token}/";

        $this->info('==========================================');
        $this->info(' TELEGRAM BOT PRESENSI WALADUN SHOLEH');
        $this->info('==========================================');
        $this->info('Memeriksa koneksi Telegram...');

        try {
            // Periksa token menggunakan getMe
            $checkToken = Http::timeout(15)->get($api . 'getMe');

            if (!$checkToken->successful()) {
                $this->error('Token Telegram tidak dapat digunakan.');
                $this->error('HTTP Status: ' . $checkToken->status());
                $this->error('Detail: ' . $checkToken->body());

                return self::FAILURE;
            }

            $bot = $checkToken->json('result.username');

            $this->info("Bot berhasil terhubung: @{$bot}");

            // Hapus webhook agar Long Polling bisa digunakan.
            $deleteWebhook = Http::timeout(15)->post(
                $api . 'deleteWebhook',
                ['drop_pending_updates' => false]
            );

            if (!$deleteWebhook->successful()) {
                $this->error('Gagal menghapus webhook.');
                $this->error('HTTP Status: ' . $deleteWebhook->status());
                $this->error('Detail: ' . $deleteWebhook->body());

                return self::FAILURE;
            }

            $this->info('Webhook berhasil diperiksa.');
            $this->info('Bot Telegram sekarang aktif.');
            $this->info('Silakan kirim /start ke bot Telegram.');
            $this->info('Tekan CTRL + C untuk menghentikan bot.');
            $this->info('------------------------------------------');

        } catch (\Throwable $e) {
            $this->error('Gagal menghubungkan ke Telegram.');
            $this->error('Penyebab: ' . $e->getMessage());

            Log::error('Telegram Connection Error', [
                'message' => $e->getMessage(),
            ]);

            return self::FAILURE;
        }

        // Long polling
        $offset = 0;

        while (true) {
            try {
                $response = Http::timeout(35)->get(
                    $api . 'getUpdates',
                    [
                        'offset' => $offset,
                        'timeout' => 25,
                        'allowed_updates' => ['message'],
                    ]
                );

                // Tampilkan detail jika gagal mengambil pesan
                if (!$response->successful()) {
                    $this->error('Gagal mengambil pesan Telegram.');
                    $this->error('HTTP Status: ' . $response->status());
                    $this->error('Detail: ' . $response->body());

                    Log::error('Telegram getUpdates Error', [
                        'status' => $response->status(),
                        'response' => $response->body(),
                    ]);

                    sleep(3);
                    continue;
                }

                $updates = $response->json('result', []);

                foreach ($updates as $update) {
                    $offset = $update['update_id'] + 1;

                    $message = $update['message'] ?? null;

                    if (!$message) {
                        continue;
                    }

                    $chatId = $message['chat']['id'] ?? null;
                    $text = trim($message['text'] ?? '');

                    if (!$chatId) {
                        continue;
                    }

                    $this->info("Pesan diterima: {$text}");

                    // Balasan perintah START
                    if (
                        $text === '/start' ||
                        str_starts_with($text, '/start ')
                    ) {
                        $reply = "Assalamu'alaikum!\n\n"
                            . "Selamat datang di Bot Presensi Waladun Sholeh.\n\n"
                            . "Bot berhasil terhubung dengan sistem presensi.\n\n"
                            . "Terima kasih telah menggunakan layanan kami.";

                    } elseif ($text === '/help') {

                        $reply = "BANTUAN BOT PRESENSI\n\n"
                            . "/start - Memulai bot\n"
                            . "/help - Menampilkan bantuan";

                    } else {

                        $reply = "Pesan kamu berhasil diterima.\n\n"
                            . "Silakan ketik /start untuk memulai bot.";
                    }

                    // Kirim balasan ke Telegram
                    $sendMessage = Http::timeout(15)->post(
                        $api . 'sendMessage',
                        [
                            'chat_id' => $chatId,
                            'text' => $reply,
                        ]
                    );

                    if (!$sendMessage->successful()) {
                        $this->error('Gagal mengirim balasan Telegram.');
                        $this->error(
                            'HTTP Status: ' . $sendMessage->status()
                        );
                        $this->error(
                            'Detail: ' . $sendMessage->body()
                        );

                        Log::error('Telegram Send Message Error', [
                            'status' => $sendMessage->status(),
                            'response' => $sendMessage->body(),
                        ]);

                        continue;
                    }

                    $this->info(
                        "Pesan berhasil diproses dari chat ID: {$chatId}"
                    );
                }

            } catch (\Throwable $e) {

                $this->error('Terjadi kesalahan pada Telegram Bot.');
                $this->error('Penyebab: ' . $e->getMessage());

                Log::error('Telegram Bot Error', [
                    'message' => $e->getMessage(),
                ]);

                sleep(3);
            }
        }

        return self::SUCCESS;
    }
}