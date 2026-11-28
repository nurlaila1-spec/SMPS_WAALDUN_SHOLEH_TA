<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeaveRequest;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class AdminTUDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::now('Asia/Makassar')->toDateString();

        $teachers = User::where('role', 'Guru')
            ->orderBy('name')
            ->get();

        $attendanceToday = collect();

        if (Schema::hasTable('attendances')) {
            $attendanceToday = DB::table('attendances')
                ->whereDate('attendance_date', $today)
                ->get();
        }

        $attendedIds = $attendanceToday
            ->pluck('user_id')
            ->unique()
            ->values();

        $totalGuru = $teachers->count();
        $totalHadir = $attendedIds->count();

        $belumAbsen = $teachers
            ->whereNotIn('id', $attendedIds)
            ->map(function ($teacher) use ($today) {
                $teacher->sudah_diingatkan = $this->sudahDiingatkan(
                    $teacher->id,
                    $today
                );

                return $teacher;
            })
            ->values();

        $belumPresensi = $belumAbsen->count();

        $terlambat = $attendanceToday
            ->filter(function ($attendance) {
                return strtolower(trim((string) ($attendance->status ?? ''))) === 'terlambat';
            })
            ->count();

        $menungguIzin = 0;
        $pengajuanIzin = collect();

        if (Schema::hasTable('leave_requests')) {
            $menungguIzin = LeaveRequest::where('status', 'pending_tu')->count();

            $pengajuanIzin = LeaveRequest::with('user')
                ->where('status', 'pending_tu')
                ->latest()
                ->paginate(10);
        }

        $aktivitasPresensi = collect();

        if (
            Schema::hasTable('attendances') &&
            Schema::hasTable('users')
        ) {
            $aktivitasPresensi = DB::table('attendances')
                ->join('users', 'attendances.user_id', '=', 'users.id')
                ->whereDate('attendances.attendance_date', $today)
                ->select(
                    'users.name',
                    'attendances.check_in',
                    'attendances.status',
                    'attendances.created_at'
                )
                ->orderByDesc('attendances.created_at')
                ->limit(5)
                ->get();
        }

        $riwayatNotifikasi = collect();

        if (
            Schema::hasTable('telegram_notification_logs') &&
            Schema::hasColumn('telegram_notification_logs', 'user_id') &&
            Schema::hasColumn('telegram_notification_logs', 'notification_type') &&
            Schema::hasColumn('telegram_notification_logs', 'status') &&
            Schema::hasColumn('telegram_notification_logs', 'sent_at') &&
            Schema::hasColumn('telegram_notification_logs', 'created_at')
        ) {
            $riwayatNotifikasi = DB::table('telegram_notification_logs')
                ->join(
                    'users',
                    'telegram_notification_logs.user_id',
                    '=',
                    'users.id'
                )
                ->select(
                    'users.name',
                    'telegram_notification_logs.notification_type',
                    'telegram_notification_logs.status',
                    'telegram_notification_logs.sent_at'
                )
                ->orderByDesc('telegram_notification_logs.created_at')
                ->limit(5)
                ->get();
        }

        $grafik = [
            'hadir' => $totalHadir,
            'terlambat' => $terlambat,
            'belum' => $belumPresensi,
        ];

        return view('admin-tu.dashboard', compact(
            'today',
            'teachers',
            'attendanceToday',
            'attendedIds',
            'totalGuru',
            'totalHadir',
            'belumPresensi',
            'terlambat',
            'menungguIzin',
            'belumAbsen',
            'aktivitasPresensi',
            'riwayatNotifikasi',
            'grafik',
            'pengajuanIzin'
        ));
    }

    public function kirimPengingat(
        Request $request,
        TelegramService $telegram
    ) {
        $validated = $request->validate([
            'teacher_ids' => ['required', 'array', 'min:1'],
            'teacher_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
        ], [
            'teacher_ids.required' => 'Pilih minimal satu guru.',
            'teacher_ids.min' => 'Pilih minimal satu guru.',
            'teacher_ids.*.exists' => 'Data guru tidak ditemukan.',
        ]);

        $today = Carbon::now('Asia/Makassar')->toDateString();

        $teachers = User::where('role', 'Guru')
            ->whereIn('id', $validated['teacher_ids'])
            ->get();

        $berhasil = 0;
        $gagal = 0;
        $dilewati = 0;

        foreach ($teachers as $teacher) {
            if ($this->sudahPresensi($teacher->id, $today)) {
                $dilewati++;
                continue;
            }

            if ($this->sudahDiingatkan($teacher->id, $today)) {
                $dilewati++;
                continue;
            }

            if (empty($teacher->telegram_chat_id)) {
                $this->catatLog(
                    $teacher,
                    null,
                    'Pengingat tidak terkirim karena Chat ID Telegram belum tersedia.',
                    'gagal',
                    'Chat ID Telegram belum tersedia.'
                );

                $gagal++;
                continue;
            }

            $tanggal = Carbon::now('Asia/Makassar')
                ->locale('id')
                ->translatedFormat('d F Y');

            $pesan = "🔔 PENGINGAT PRESENSI GURU\n\n"
                . "Yth. Bapak/Ibu {$teacher->name},\n\n"
                . "Anda belum melakukan presensi hari ini.\n\n"
                . "Mohon segera melakukan presensi melalui sistem "
                . "presensi wajah SMPS Waladun Sholeh.\n\n"
                . "Tanggal: {$tanggal}\n"
                . "Waktu: WITA\n\n"
                . "Terima kasih.";

            try {
                $terkirim = $telegram->sendMessage(
                    (string) $teacher->telegram_chat_id,
                    $pesan
                );

                if (!$terkirim) {
                    throw new RuntimeException('Telegram gagal mengirim pesan.');
                }

                $berhasil++;

                $this->simpanStatusPengingat(
                    $teacher->id,
                    $today,
                    $pesan
                );

                $this->catatLog(
                    $teacher,
                    (string) $teacher->telegram_chat_id,
                    $pesan,
                    'berhasil',
                    null
                );
            } catch (\Throwable $e) {
                Log::error('Pengingat Telegram gagal', [
                    'user_id' => $teacher->id,
                    'error' => $e->getMessage(),
                ]);

                $this->catatLog(
                    $teacher,
                    (string) $teacher->telegram_chat_id,
                    $pesan,
                    'gagal',
                    $e->getMessage()
                );

                $gagal++;
            }
        }

        return redirect()
            ->route('admin-tu.dashboard')
            ->with(
                'success',
                "Pengingat selesai diproses. Berhasil: {$berhasil}, gagal: {$gagal}, dilewati: {$dilewati}."
            );
    }

    private function sudahPresensi(int $userId, string $tanggal): bool
    {
        if (!Schema::hasTable('attendances')) {
            return false;
        }

        return DB::table('attendances')
            ->where('user_id', $userId)
            ->whereDate('attendance_date', $tanggal)
            ->exists();
    }

    private function sudahDiingatkan(int $userId, string $tanggal): bool
    {
        if (
            !Schema::hasTable('teacher_notifications') ||
            !Schema::hasColumn('teacher_notifications', 'user_id') ||
            !Schema::hasColumn('teacher_notifications', 'type') ||
            !Schema::hasColumn('teacher_notifications', 'related_date') ||
            !Schema::hasColumn('teacher_notifications', 'telegram_sent_at')
        ) {
            return false;
        }

        return DB::table('teacher_notifications')
            ->where('user_id', $userId)
            ->where('type', 'manual_reminder')
            ->whereDate('related_date', $tanggal)
            ->whereNotNull('telegram_sent_at')
            ->exists();
    }

    private function simpanStatusPengingat(
        int $userId,
        string $tanggal,
        string $pesan
    ): void {
        if (
            !Schema::hasTable('teacher_notifications') ||
            !Schema::hasColumn('teacher_notifications', 'user_id') ||
            !Schema::hasColumn('teacher_notifications', 'type') ||
            !Schema::hasColumn('teacher_notifications', 'related_date')
        ) {
            return;
        }

        $columns = Schema::getColumnListing('teacher_notifications');

        $values = [
            'sender_id' => Auth::id(),
            'title' => 'Pengingat Presensi',
            'message' => $pesan,
            'telegram_sent_at' => now('Asia/Makassar'),
            'updated_at' => now('Asia/Makassar'),
            'created_at' => now('Asia/Makassar'),
        ];

        $values = array_intersect_key($values, array_flip($columns));

        DB::table('teacher_notifications')->updateOrInsert(
            [
                'user_id' => $userId,
                'type' => 'manual_reminder',
                'related_date' => $tanggal,
            ],
            $values
        );
    }

    private function catatLog(
        User $teacher,
        ?string $chatId,
        string $pesan,
        string $status,
        ?string $error
    ): void {
        try {
            if (!Schema::hasTable('telegram_notification_logs')) {
                return;
            }

            $columns = Schema::getColumnListing('telegram_notification_logs');

            $values = [
                'user_id' => $teacher->id,
                'recipient_chat_id' => $chatId,
                'notification_type' => 'manual_reminder',
                'message' => $pesan,
                'status' => $status,
                'error_message' => $error,
                'sent_at' => $status === 'berhasil'
                    ? now('Asia/Makassar')
                    : null,
                'created_at' => now('Asia/Makassar'),
                'updated_at' => now('Asia/Makassar'),
            ];

            $values = array_intersect_key($values, array_flip($columns));

            DB::table('telegram_notification_logs')->insert($values);
        } catch (\Throwable $e) {
            Log::error('Gagal mencatat riwayat notifikasi Telegram', [
                'user_id' => $teacher->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}