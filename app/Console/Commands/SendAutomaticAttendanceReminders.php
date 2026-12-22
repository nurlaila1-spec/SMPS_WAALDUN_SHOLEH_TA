<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SendAutomaticAttendanceReminders extends Command
{
    protected $signature = 'presensi:kirim-pengingat';

    protected $description = 'Mengirim pengingat presensi Guru dan laporan kepada Admin TU';

    public function handle(TelegramService $telegram): int
    {
        $now = Carbon::now('Asia/Makassar');
        $today = $now->toDateString();

        $this->info('Memeriksa presensi Guru tanggal ' . $today);

        $berhasil = 0;
        $gagal = 0;
        $dilewati = 0;

        if (!Schema::hasTable('attendances')) {
            $this->error('Tabel attendances tidak ditemukan.');
            return self::FAILURE;
        }

        $teachers = User::where('role', 'Guru')
            ->orderBy('name')
            ->get();

        // Ambil data presensi hari ini.
        $attendanceRows = DB::table('attendances')
            ->join('users', 'users.id', '=', 'attendances.user_id')
            ->whereDate('attendances.attendance_date', $today)
            ->where('users.role', 'Guru')
            ->select(
                'users.id',
                'users.name',
                'attendances.check_in',
                'attendances.status'
            )
            ->get()
            ->keyBy('id');

        $guruHadir = [];
        $guruBelumHadir = [];

        foreach ($teachers as $teacher) {
            try {
                $attendance = $attendanceRows->get($teacher->id);

                // Guru yang sudah presensi tidak dikirimi pengingat.
                if ($attendance) {
                    $guruHadir[] = [
                        'name' => $teacher->name,
                        'check_in' => $attendance->check_in,
                    ];

                    $dilewati++;
                    continue;
                }

                $guruBelumHadir[] = $teacher->name;

                // Periksa pengaturan notifikasi Guru.
                $preference = DB::table('telegram_notification_preferences')
                    ->where('user_id', $teacher->id)
                    ->value('absence_reminder');

                if ($preference !== null && !(bool) $preference) {
                    $dilewati++;
                    continue;
                }

                // Cegah pengingat otomatis terkirim dua kali.
                $sudahDiingatkan = DB::table('teacher_notifications')
                    ->where('user_id', $teacher->id)
                    ->where('type', 'automatic_reminder')
                    ->whereDate('related_date', $today)
                    ->whereNotNull('telegram_sent_at')
                    ->exists();

                if ($sudahDiingatkan) {
                    $dilewati++;
                    continue;
                }

                if (empty($teacher->telegram_chat_id)) {
                    $this->catatLog(
                        $teacher,
                        null,
                        'Pengingat tidak terkirim karena Guru belum menghubungkan Telegram.',
                        'gagal',
                        'Chat ID Telegram belum tersedia.'
                    );

                    $gagal++;
                    continue;
                }

                $tanggal = $now->locale('id')
                    ->translatedFormat('d F Y');

                $namaGuru = htmlspecialchars(
                    $teacher->name,
                    ENT_QUOTES,
                    'UTF-8'
                );

                $pesan = "🔔 <b>PENGINGAT PRESENSI GURU</b>\n\n"
                    . "Yth. Bapak/Ibu {$namaGuru},\n\n"
                    . "Anda belum melakukan presensi hari ini.\n\n"
                    . "Mohon segera melakukan presensi melalui sistem "
                    . "presensi wajah SMPS Waladun Sholeh.\n\n"
                    . "Tanggal: {$tanggal}\n"
                    . "Waktu pengingat: 11.30 WITA\n\n"
                    . "Terima kasih.";

                $terkirim = $telegram->sendMessage(
                    (string) $teacher->telegram_chat_id,
                    $pesan
                );

                if (!$terkirim) {
                    throw new \RuntimeException(
                        'Telegram gagal mengirim pesan.'
                    );
                }

                DB::table('teacher_notifications')->updateOrInsert(
                    [
                        'user_id' => $teacher->id,
                        'type' => 'automatic_reminder',
                        'related_date' => $today,
                    ],
                    [
                        'sender_id' => null,
                        'title' => 'Pengingat Presensi Otomatis',
                        'message' => strip_tags($pesan),
                        'telegram_sent_at' => $now,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $this->catatLog(
                    $teacher,
                    (string) $teacher->telegram_chat_id,
                    strip_tags($pesan),
                    'berhasil',
                    null
                );

                $berhasil++;

            } catch (\Throwable $e) {
                Log::error('Pengingat presensi otomatis gagal.', [
                    'user_id' => $teacher->id,
                    'error' => $e->getMessage(),
                ]);

                $this->catatLog(
                    $teacher,
                    $teacher->telegram_chat_id,
                    'Pengingat presensi otomatis gagal dikirim.',
                    'gagal',
                    $e->getMessage()
                );

                $gagal++;
            }
        }

        // Kirim laporan presensi kepada Admin TU.
        $admin = User::where('role', 'Kepala TU')->first();

        if ($admin) {
            $this->kirimLaporanAdmin(
                $admin,
                $guruHadir,
                $guruBelumHadir,
                $today,
                $now,
                $telegram
            );
        } else {
            Log::warning('Akun Admin TU dengan role Kepala TU tidak ditemukan.');
        }

        $this->info('Pengingat selesai diproses.');
        $this->info("Berhasil: {$berhasil}");
        $this->info("Gagal: {$gagal}");
        $this->info("Dilewati: {$dilewati}");

        return self::SUCCESS;
    }

    private function kirimLaporanAdmin(
        User $admin,
        array $guruHadir,
        array $guruBelumHadir,
        string $today,
        Carbon $now,
        TelegramService $telegram
    ): void {
        try {
            $type = 'admin_attendance_report';

            // Periksa apakah laporan hari ini sudah berhasil dikirim.
            $notifikasiLama = DB::table('teacher_notifications')
                ->where('user_id', $admin->id)
                ->where('type', $type)
                ->whereDate('related_date', $today)
                ->first();

            if (
                $notifikasiLama &&
                $notifikasiLama->telegram_sent_at !== null
            ) {
                $this->info('Laporan Admin TU hari ini sudah pernah dikirim.');
                return;
            }

            $tanggal = $now->locale('id')
                ->translatedFormat('d F Y');

            $jumlahHadir = count($guruHadir);
            $jumlahBelumHadir = count($guruBelumHadir);

            $pesan = "📋 <b>LAPORAN PRESENSI GURU</b>\n\n";
            $pesan .= "Tanggal: {$tanggal}\n";
            $pesan .= "Waktu laporan: " . $now->format('H:i') . " WITA\n\n";

            $pesan .= "✅ <b>GURU SUDAH PRESENSI ({$jumlahHadir})</b>\n";

            if (count($guruHadir) > 0) {
                foreach ($guruHadir as $guru) {
                    $nama = htmlspecialchars(
                        $guru['name'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $jam = $guru['check_in']
                        ? Carbon::parse($guru['check_in'])->format('H:i')
                        : '-';

                    $pesan .= "• {$nama} — {$jam}\n";
                }
            } else {
                $pesan .= "Belum ada guru yang presensi.\n";
            }

            $pesan .= "\n❌ <b>GURU BELUM PRESENSI ({$jumlahBelumHadir})</b>\n";

            if (count($guruBelumHadir) > 0) {
                foreach ($guruBelumHadir as $namaGuru) {
                    $nama = htmlspecialchars(
                        $namaGuru,
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    $pesan .= "• {$nama}\n";
                }
            } else {
                $pesan .= "Semua guru sudah presensi.\n";
            }

            $pesan .= "\n<i>Laporan otomatis sistem presensi SMPS Waladun Sholeh.</i>";

            // Kirim Telegram ke Admin TU.
            $terkirim = $telegram->sendAdminMessage($pesan);

            // Simpan notifikasi dashboard Admin TU.
            $dataNotifikasi = [
                'sender_id' => null,
                'title' => 'Laporan Presensi Guru',
                'message' => strip_tags($pesan),
                'telegram_sent_at' => $terkirim ? $now : null,
                'updated_at' => $now,
            ];

            if ($notifikasiLama) {
                DB::table('teacher_notifications')
                    ->where('id', $notifikasiLama->id)
                    ->update($dataNotifikasi);
            } else {
                DB::table('teacher_notifications')->insert([
                    'user_id' => $admin->id,
                    'type' => $type,
                    'related_date' => $today,
                    ...$dataNotifikasi,
                    'created_at' => $now,
                ]);
            }

            if ($terkirim) {
                $this->info('Laporan presensi berhasil dikirim ke Admin TU.');
            } else {
                Log::error('Laporan presensi Telegram ke Admin TU gagal dikirim.');
                $this->warn('Laporan tersimpan di dashboard, tetapi Telegram Admin TU gagal.');
            }

        } catch (\Throwable $e) {
            Log::error('Gagal membuat laporan presensi Admin TU.', [
                'error' => $e->getMessage(),
            ]);

            $this->error('Laporan Admin TU gagal diproses.');
        }
    }

    private function catatLog(
        User $teacher,
        ?string $chatId,
        string $pesan,
        string $status,
        ?string $error
    ): void {
        try {
            DB::table('telegram_notification_logs')->insert([
                'user_id' => $teacher->id,
                'recipient_chat_id' => $chatId,
                'notification_type' => 'automatic_reminder',
                'message' => $pesan,
                'status' => $status,
                'error_message' => $error,
                'sent_at' => $status === 'berhasil'
                    ? now('Asia/Makassar')
                    : null,
                'created_at' => now('Asia/Makassar'),
                'updated_at' => now('Asia/Makassar'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan log pengingat otomatis.', [
                'user_id' => $teacher->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}