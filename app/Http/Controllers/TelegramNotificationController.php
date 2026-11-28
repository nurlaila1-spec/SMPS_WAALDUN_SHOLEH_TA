<?php

namespace App\Http\Controllers;

use App\Models\TelegramNotificationLog;
use App\Models\TelegramNotificationPreference;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class TelegramNotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $preferences = TelegramNotificationPreference::firstOrCreate(
            ['user_id' => $user->id]
        );

        $logs = TelegramNotificationLog::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('guru.notifikasi', compact(
            'user',
            'preferences',
            'logs'
        ));
    }

    public function saveChatId(Request $request)
    {
        $request->validate([
            'telegram_chat_id' => [
                'required',
                'string',
                'regex:/^-?\d+$/',
                'max:50',
            ],
        ], [
            'telegram_chat_id.required' => 'Chat ID Telegram wajib diisi.',
            'telegram_chat_id.regex' => 'Format Chat ID Telegram tidak valid.',
        ]);

        $user = Auth::user();

        $user->telegram_chat_id = $request->telegram_chat_id;
        $user->save();

        return redirect()
            ->route('guru.notifikasi.index')
            ->with('success', 'Chat ID berhasil disimpan. Lakukan tes pesan untuk memastikan bot dapat menghubungi akun Telegram tersebut.');
    }

    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'attendance_success' => ['nullable', 'boolean'],
            'late_attendance' => ['nullable', 'boolean'],
            'absence_reminder' => ['nullable', 'boolean'],
            'leave_updates' => ['nullable', 'boolean'],
            'system_updates' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();

        TelegramNotificationPreference::updateOrCreate(
            ['user_id' => $user->id],
            [
                'attendance_success' => $request->boolean('attendance_success'),
                'late_attendance' => $request->boolean('late_attendance'),
                'absence_reminder' => $request->boolean('absence_reminder'),
                'leave_updates' => $request->boolean('leave_updates'),
                'system_updates' => $request->boolean('system_updates'),
            ]
        );

        return redirect()
            ->route('guru.notifikasi.index')
            ->with('success', 'Pengaturan notifikasi berhasil disimpan.');
    }

    public function sendTest(TelegramService $telegramService)
    {
        $user = Auth::user();

        if (empty($user->telegram_chat_id)) {
            return redirect()
                ->route('guru.notifikasi.index')
                ->with('error', 'Simpan Chat ID Telegram terlebih dahulu.');
        }

        $message = "🔔 <b>TES NOTIFIKASI PRESENSI</b>\n\n"
            . "Halo, {$user->name}.\n"
            . "Koneksi Telegram dengan Sistem Presensi SMPS Waladun Sholeh berhasil.\n\n"
            . "Waktu pengujian: " . now('Asia/Makassar')->format('d-m-Y H:i:s') . " WITA";

        $log = TelegramNotificationLog::create([
            'user_id' => $user->id,
            'recipient_chat_id' => $user->telegram_chat_id,
            'notification_type' => 'test',
            'message' => 'Tes koneksi Telegram.',
            'status' => 'pending',
        ]);

        try {
            $telegramService->sendMessage(
                $user->telegram_chat_id,
                $message
            );

            $log->update([
                'status' => 'success',
                'sent_at' => now('Asia/Makassar'),
            ]);

            return redirect()
                ->route('guru.notifikasi.index')
                ->with('success', 'Pesan percobaan berhasil dikirim ke Telegram.');

        } catch (Throwable $e) {
            $log->update([
                'status' => 'failed',
                'error_message' => mb_substr($e->getMessage(), 0, 1000),
            ]);

            report($e);

            return redirect()
                ->route('guru.notifikasi.index')
                ->with('error', 'Pesan Telegram gagal dikirim. Periksa Chat ID dan koneksi bot.');
        }
    }
}