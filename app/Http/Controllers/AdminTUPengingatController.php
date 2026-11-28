<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminTUPengingatController extends Controller
{
    /**
     * Menampilkan halaman Pengingat Presensi Admin TU.
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Tanggal Presensi
        |--------------------------------------------------------------------------
        */

        $today = Carbon::now('Asia/Makassar')->toDateString();

        /*
        |--------------------------------------------------------------------------
        | Mengambil Data Guru
        |--------------------------------------------------------------------------
        */

        $teachers = User::where('role', 'Guru')
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Mengambil Data Presensi Hari Ini
        |--------------------------------------------------------------------------
        */

        $attendanceToday = collect();

        if (
            Schema::hasTable('attendances') &&
            Schema::hasColumn('attendances', 'attendance_date') &&
            Schema::hasColumn('attendances', 'user_id')
        ) {
            $attendanceToday = DB::table('attendances')
                ->whereDate('attendance_date', $today)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | Mengidentifikasi Guru yang Sudah Presensi
        |--------------------------------------------------------------------------
        */

        $attendedIds = $attendanceToday
            ->pluck('user_id')
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Mengambil Guru yang Belum Presensi
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Menghitung Statistik Pengingat
        |--------------------------------------------------------------------------
        */

        $totalGuru = $teachers->count();

        $totalBelumPresensi = $belumAbsen->count();

        $telegramConnected = $teachers
            ->filter(function ($teacher) {
                return !empty($teacher->telegram_chat_id);
            })
            ->count();

        $belumDiingatkan = $belumAbsen
            ->filter(function ($teacher) {
                return !$teacher->sudah_diingatkan
                    && !empty($teacher->telegram_chat_id);
            })
            ->count();

        $sudahDiingatkan = $belumAbsen
            ->filter(function ($teacher) {
                return $teacher->sudah_diingatkan;
            })
            ->count();

        $tanpaChatId = $belumAbsen
            ->filter(function ($teacher) {
                return empty($teacher->telegram_chat_id);
            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Mengambil Riwayat Notifikasi Telegram
        |--------------------------------------------------------------------------
        */

        $riwayatNotifikasi = collect();

        $logTable = 'telegram_notification_logs';

        $requiredColumns = [
            'user_id',
            'notification_type',
            'status',
            'sent_at',
            'created_at',
        ];

        $logTableReady = Schema::hasTable($logTable);

        if ($logTableReady) {
            foreach ($requiredColumns as $column) {
                if (!Schema::hasColumn($logTable, $column)) {
                    $logTableReady = false;
                    break;
                }
            }
        }

        if ($logTableReady) {
            $riwayatNotifikasi = DB::table($logTable)
                ->join(
                    'users',
                    $logTable . '.user_id',
                    '=',
                    'users.id'
                )
                ->where(
                    $logTable . '.notification_type',
                    'manual_reminder'
                )
                ->select(
                    'users.name',
                    $logTable . '.notification_type',
                    $logTable . '.status',
                    $logTable . '.sent_at',
                    $logTable . '.created_at'
                )
                ->orderByDesc($logTable . '.created_at')
                ->limit(20)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | Mengirim Data ke Blade
        |--------------------------------------------------------------------------
        */

        return view('admin-tu.pengingat.index', compact(
            'today',
            'teachers',
            'belumAbsen',
            'totalGuru',
            'totalBelumPresensi',
            'telegramConnected',
            'belumDiingatkan',
            'sudahDiingatkan',
            'tanpaChatId',
            'riwayatNotifikasi'
        ));
    }

    /**
     * Memeriksa status pengiriman pengingat guru.
     */
    private function sudahDiingatkan(
        int $userId,
        string $tanggal
    ): bool {

        $table = 'teacher_notifications';

        $requiredColumns = [
            'user_id',
            'type',
            'related_date',
            'telegram_sent_at',
        ];

        if (!Schema::hasTable($table)) {
            return false;
        }

        foreach ($requiredColumns as $column) {
            if (!Schema::hasColumn($table, $column)) {
                return false;
            }
        }

        return DB::table($table)
            ->where('user_id', $userId)
            ->where('type', 'manual_reminder')
            ->whereDate('related_date', $tanggal)
            ->whereNotNull('telegram_sent_at')
            ->exists();
    }
}