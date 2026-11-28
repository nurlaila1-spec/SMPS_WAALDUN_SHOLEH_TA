<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;

class AdminTUJadwalKerjaController extends Controller
{
    public function index()
    {
        $timezone = 'Asia/Makassar';
        $today = Carbon::now($timezone);

        $attendanceRecords = Attendance::with('user')
            ->whereDate('attendance_date', $today->toDateString())
            ->whereNotNull('check_in')
            ->orderBy('check_in', 'asc')
            ->get();

        $attendances = $attendanceRecords->map(function ($attendance) use ($timezone) {
            $jamMasuk = Carbon::parse(
                $attendance->check_in,
                $timezone
            )->format('H:i');

            if ($jamMasuk >= '07:00' && $jamMasuk <= '07:10') {
                $kelompok = 'Guru Piket';
                $status = 'Teridentifikasi';
                $statusClass = 'success';
                $ketentuan = '07.00–07.10 WITA';
            } elseif ($jamMasuk >= '07:11' && $jamMasuk <= '07:29') {
                $kelompok = 'Di Luar Jadwal';
                $status = 'Di Luar Jadwal';
                $statusClass = 'pending';
                $ketentuan = '07.11–07.29 WITA';
            } elseif ($jamMasuk >= '07:30') {
                $kelompok = 'Guru Reguler';
                $status = 'Teridentifikasi';
                $statusClass = 'success';
                $ketentuan = '07.30 WITA atau setelahnya';
            } else {
                $kelompok = 'Di Luar Jadwal';
                $status = 'Di Luar Jadwal';
                $statusClass = 'pending';
                $ketentuan = 'Sebelum 07.00 WITA';
            }

            return [
                'nama' => $attendance->user?->name ?? 'Nama tidak ditemukan',
                'kelompok' => $kelompok,
                'jam_masuk' => $jamMasuk,
                'status' => $status,
                'status_class' => $statusClass,
                'ketentuan' => $ketentuan,
            ];
        });

        $totalPresensi = $attendances->count();

        $totalPiket = $attendances
            ->where('kelompok', 'Guru Piket')
            ->count();

        $totalReguler = $attendances
            ->where('kelompok', 'Guru Reguler')
            ->count();

        $totalDiLuarJadwal = $attendances
            ->where('kelompok', 'Di Luar Jadwal')
            ->count();

        return view('admin-tu.jadwal-kerja', [
            'today' => $today,
            'attendances' => $attendances,
            'totalPresensi' => $totalPresensi,
            'totalPiket' => $totalPiket,
            'totalReguler' => $totalReguler,
            'totalDiLuarJadwal' => $totalDiLuarJadwal,
        ]);
    }
}