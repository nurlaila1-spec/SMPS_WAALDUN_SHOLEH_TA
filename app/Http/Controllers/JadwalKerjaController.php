<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class JadwalKerjaController extends Controller
{
    public function index()
    {
        $timezone = 'Asia/Makassar';

        $today = Carbon::now($timezone);
        $tanggalHariIni = $today->toDateString();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | PRESENSI GURU YANG SEDANG LOGIN
        |--------------------------------------------------------------------------
        */

        $attendance = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $tanggalHariIni)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA PRESENSI SELURUH GURU
        |--------------------------------------------------------------------------
        */

        $presensiGuru = Attendance::with('user')
            ->whereDate('attendance_date', $tanggalHariIni)
            ->whereNotNull('check_in')
            ->whereHas('user', function ($query) {
                $query->where('role', 'Guru');
            })
            ->get();

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI TOTAL KATEGORI
        |--------------------------------------------------------------------------
        */

        $totalPresensi = 0;
        $totalPiket = 0;
        $totalReguler = 0;
        $totalDiLuarJadwal = 0;

        /*
        |--------------------------------------------------------------------------
        | DATA TABEL PRESENSI
        |--------------------------------------------------------------------------
        */

        $attendances = $presensiGuru
            ->unique('user_id')
            ->map(function ($item) use (
                &$totalPiket,
                &$totalReguler,
                &$totalDiLuarJadwal
            ) {

                $jamMasuk = Carbon::parse($item->check_in)
                    ->format('H:i');

                /*
                | KATEGORI GURU PIKET
                */

                if ($jamMasuk >= '07:00' && $jamMasuk <= '07:10') {

                    $kelompok = 'Guru Piket';

                    $ketentuan = '07:00 - 07:10 WITA';

                    $status = 'Sesuai Jadwal';

                    $statusClass = 'success';

                    $totalPiket++;

                /*
                | KATEGORI GURU REGULER
                */

                } elseif ($jamMasuk >= '07:30') {

                    $kelompok = 'Guru Reguler';

                    $ketentuan = '07:30 WITA atau setelahnya';

                    $status = 'Sesuai Jadwal';

                    $statusClass = 'success';

                    $totalReguler++;

                /*
                | KATEGORI DI LUAR JADWAL
                */

                } else {

                    $kelompok = 'Di Luar Jadwal';

                    if ($jamMasuk < '07:00') {
                        $ketentuan = 'Sebelum 07:00 WITA';
                    } else {
                        $ketentuan = '07:11 - 07:29 WITA';
                    }

                    $status = 'Di Luar Jadwal';

                    $statusClass = 'pending';

                    $totalDiLuarJadwal++;
                }

                return [
                    'nama' => $item->user->name ?? 'Nama tidak tersedia',

                    'kelompok' => $kelompok,

                    'jam_masuk' => $jamMasuk,

                    'ketentuan' => $ketentuan,

                    'status_class' => $statusClass,

                    'status' => $status,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | TOTAL GURU SUDAH PRESENSI
        |--------------------------------------------------------------------------
        */

        $totalPresensi = $attendances->count();

        /*
        |--------------------------------------------------------------------------
        | KATEGORI JADWAL GURU YANG SEDANG LOGIN
        |--------------------------------------------------------------------------
        */

        $jamMasuk = null;

        $kategori = 'Belum Presensi';

        $keterangan = 'Lakukan presensi wajah untuk mengetahui kategori jadwal kerjamu.';

        $waktu = 'Menunggu presensi';

        $warna = 'blue';

        $ikon = '◷';

        $statusJadwal = 'menunggu';

        if ($attendance && $attendance->check_in) {

            $jamMasuk = Carbon::parse($attendance->check_in)
                ->format('H:i');

            if ($jamMasuk >= '07:00' && $jamMasuk <= '07:10') {

                $kategori = 'Guru Piket';

                $keterangan = 'Presensi masuk pada rentang waktu pelaksanaan piket.';

                $waktu = '07:00 - 07:10 WITA';

                $warna = 'purple';

                $ikon = '◷';

                $statusJadwal = 'piket';

            } elseif ($jamMasuk >= '07:11' && $jamMasuk <= '07:29') {

                $kategori = 'Di Luar Jadwal';

                $keterangan = 'Waktu presensi berada di antara jadwal piket dan reguler.';

                $waktu = '07:11 - 07:29 WITA';

                $warna = 'orange';

                $ikon = '!';

                $statusJadwal = 'di-luar-jadwal';

            } elseif ($jamMasuk >= '07:30') {

                $kategori = 'Guru Reguler';

                $keterangan = 'Presensi masuk pada pukul 07:30 WITA atau setelahnya.';

                $waktu = '07:30 WITA atau setelahnya';

                $warna = 'blue';

                $ikon = '◷';

                $statusJadwal = 'reguler';

            } else {

                $kategori = 'Di Luar Jadwal';

                $keterangan = 'Presensi dilakukan sebelum rentang waktu piket.';

                $waktu = 'Sebelum 07:00 WITA';

                $warna = 'orange';

                $ikon = '!';

                $statusJadwal = 'di-luar-jadwal';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | DATA JADWAL PENGGUNA
        |--------------------------------------------------------------------------
        */

        $jadwal = [
            'kategori' => $kategori,
            'keterangan' => $keterangan,
            'waktu' => $waktu,
            'warna' => $warna,
            'ikon' => $ikon,
            'status' => $statusJadwal,
            'jam_masuk' => $jamMasuk,
        ];

        /*
        |--------------------------------------------------------------------------
        | KIRIM SELURUH DATA KE BLADE
        |--------------------------------------------------------------------------
        */

        return view('guru.jadwal-kerja', compact(
            'today',
            'user',
            'attendance',
            'jadwal',
            'totalPresensi',
            'totalPiket',
            'totalReguler',
            'totalDiLuarJadwal',
            'attendances'
        ));
    }
}