<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::now('Asia/Makassar');
        $user = Auth::user();

        $formattedName = str_replace('.', ' ', trim($user->name));
        $formattedName = mb_convert_case($formattedName, MB_CASE_TITLE, 'UTF-8');

        $nameParts = preg_split('/\s+/', $formattedName);

        $initials = collect(array_slice($nameParts, 0, 2))
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->implode('');

        $displayName = strtolower(trim($user->role)) === 'guru'
            ? $formattedName . ', S.Pd.'
            : $formattedName;

        $teacher = [
            'name' => $displayName,
            'role' => $user->role,
            'initials' => mb_strtoupper($initials),
        ];

        $todayAttendanceRecord = Attendance::where('user_id', $user->id)
            ->whereDate('attendance_date', $today->toDateString())
            ->first();

        $todayCheckIn = null;
        $scheduleCategory = 'Belum Presensi';
        $scheduleDescription = 'Kategori jadwal akan ditentukan setelah kamu melakukan presensi.';
        $scheduleTime = '-';

        if ($todayAttendanceRecord && $todayAttendanceRecord->check_in) {
            $todayCheckIn = Carbon::parse($todayAttendanceRecord->check_in)
                ->format('H:i');

            if ($todayCheckIn >= '07:00' && $todayCheckIn <= '07:10') {
                $scheduleCategory = 'Guru Piket';
                $scheduleDescription = 'Presensi masuk pada rentang waktu piket.';
                $scheduleTime = '07:00–07:10 WITA';
            } elseif ($todayCheckIn >= '07:11' && $todayCheckIn <= '07:29') {
                $scheduleCategory = 'Di Luar Jadwal';
                $scheduleDescription = 'Waktu presensi berada di antara jadwal piket dan reguler.';
                $scheduleTime = '07:11–07:29 WITA';
            } elseif ($todayCheckIn >= '07:30') {
                $scheduleCategory = 'Guru Reguler';
                $scheduleDescription = 'Presensi masuk pada pukul 07:30 WITA atau setelahnya.';
                $scheduleTime = '07:30 WITA';
            } else {
                $scheduleCategory = 'Di Luar Jadwal';
                $scheduleDescription = 'Presensi dilakukan sebelum rentang waktu piket.';
                $scheduleTime = 'Sebelum 07:00 WITA';
            }
        }

        $todayAttendance = [
            'status' => $todayAttendanceRecord->status ?? 'Belum Presensi',
            'check_in' => $todayCheckIn
                ? $todayCheckIn . ' WITA'
                : null,
            'check_out' => $todayAttendanceRecord && $todayAttendanceRecord->check_out
                ? Carbon::parse($todayAttendanceRecord->check_out)->format('H:i') . ' WITA'
                : null,
        ];

        $schedules = [];

        if ($todayCheckIn) {
            $schedules[] = [
                'name' => $scheduleCategory,
                'description' => $scheduleDescription,
                'time' => $scheduleTime,
            ];
        } else {
            $schedules[] = [
                'name' => 'Menunggu Presensi',
                'description' => $scheduleDescription,
                'time' => 'Belum ditentukan',
            ];
        }

        $endDate = $today->copy()->startOfDay();
        $startDate = $endDate->copy()->subDays(29);

        $attendanceRecords = Attendance::where('user_id', $user->id)
            ->whereBetween('attendance_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->orderBy('attendance_date')
            ->get();

        $attendanceSummary = [
            'total' => $attendanceRecords->count(),
            'on_time' => $attendanceRecords->filter(function ($attendance) {
                return stripos((string) $attendance->status, 'hadir') !== false
                    && stripos((string) $attendance->status, 'terlambat') === false;
            })->count(),
            'late' => $attendanceRecords->filter(function ($attendance) {
                return stripos((string) $attendance->status, 'terlambat') !== false;
            })->count(),
            'absent' => $attendanceRecords->filter(function ($attendance) {
                return stripos((string) $attendance->status, 'tidak hadir') !== false;
            })->count(),
            'leave' => 0,
        ];

        $attendanceByDate = $attendanceRecords->keyBy(function ($attendance) {
            return Carbon::parse($attendance->attendance_date)->format('Y-m-d');
        });

        $dailyAttendance = [];

        for (
            $date = $startDate->copy();
            $date->lte($endDate);
            $date->addDay()
        ) {
            $dateKey = $date->format('Y-m-d');

            $dailyAttendance[] = [
                'date' => $date->format('d/m'),
                'total' => $attendanceByDate->has($dateKey) ? 1 : 0,
                'status' => $attendanceByDate->has($dateKey) ? 'hadir' : 'kosong',
            ];
        }

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->orderByDesc('attendance_date')
            ->limit(5)
            ->get()
            ->map(function ($attendance) {
                return [
                    'date' => Carbon::parse($attendance->attendance_date)
                        ->locale('id')
                        ->translatedFormat('d F Y'),
                    'check_in' => $attendance->check_in
                        ? Carbon::parse($attendance->check_in)->format('H:i') . ' WITA'
                        : '-',
                    'check_out' => $attendance->check_out
                        ? Carbon::parse($attendance->check_out)->format('H:i') . ' WITA'
                        : '-',
                    'status' => $attendance->status ?? '-',
                ];
            })
            ->values()
            ->all();

        return view('guru.dashboard', compact(
            'attendanceSummary',
            'todayAttendance',
            'schedules',
            'dailyAttendance',
            'recentAttendances',
            'teacher',
            'today',
            'startDate',
            'endDate'
        ));
    }
}