<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanPresensiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => [
                'nullable',
                'in:Hadir,Terlambat,Izin,Tidak Hadir',
            ],
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $user = Auth::user();

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $selectedStatus = $request->input('status');

        $query = Attendance::where('user_id', $user->id);

        if ($startDate) {
            $query->whereDate('attendance_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('attendance_date', '<=', $endDate);
        }

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        $attendances = (clone $query)
            ->orderByDesc('attendance_date')
            ->orderByDesc('check_in')
            ->get();

        $summaryQuery = Attendance::where('user_id', $user->id);

        if ($startDate) {
            $summaryQuery->whereDate('attendance_date', '>=', $startDate);
        }

        if ($endDate) {
            $summaryQuery->whereDate('attendance_date', '<=', $endDate);
        }

        $summary = [
            'total' => (clone $summaryQuery)->count(),
            'hadir' => (clone $summaryQuery)->where('status', 'Hadir')->count(),
            'terlambat' => (clone $summaryQuery)->where('status', 'Terlambat')->count(),
            'izin' => (clone $summaryQuery)->where('status', 'Izin')->count(),
            'tidak_hadir' => (clone $summaryQuery)->where('status', 'Tidak Hadir')->count(),
        ];

        $periodLabel = 'Semua Riwayat Presensi';

        if ($startDate && $endDate) {
            $periodLabel = Carbon::parse($startDate)->translatedFormat('d F Y')
                . ' sampai '
                . Carbon::parse($endDate)->translatedFormat('d F Y');
        } elseif ($startDate) {
            $periodLabel = 'Mulai '
                . Carbon::parse($startDate)->translatedFormat('d F Y');
        } elseif ($endDate) {
            $periodLabel = 'Sampai '
                . Carbon::parse($endDate)->translatedFormat('d F Y');
        }

        return view('guru.laporan-presensi', compact(
            'user',
            'attendances',
            'summary',
            'startDate',
            'endDate',
            'selectedStatus',
            'periodLabel'
        ));
    }
}