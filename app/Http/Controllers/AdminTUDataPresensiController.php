<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminTUDataPresensiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['nullable', 'date'],
            'status' => ['nullable', Rule::in(['Tepat Waktu', 'Terlambat'])],
        ]);

        $today = Carbon::now('Asia/Makassar')->toDateString();

        $totalGuru = DB::table('users')
            ->where('role', 'Guru')
            ->count();

        $presensiHariIni = DB::table('attendances')
            ->whereDate('attendance_date', $today)
            ->count();

        $terlambatHariIni = DB::table('attendances')
            ->whereDate('attendance_date', $today)
            ->where('status', 'Terlambat')
            ->count();

        $tepatWaktuHariIni = max(
            $presensiHariIni - $terlambatHariIni,
            0
        );

        $belumPresensiHariIni = max(
            $totalGuru - $presensiHariIni,
            0
        );

        $kolom = [
            'attendances.*',
            'users.name as nama_guru',
            'users.username as username',
        ];

        if (Schema::hasColumn('attendances', 'check_out')) {
            $kolom[] = 'attendances.check_out';
        }

        $query = DB::table('attendances')
            ->join('users', 'attendances.user_id', '=', 'users.id')
            ->where('users.role', 'Guru')
            ->select($kolom);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate(
                'attendances.attendance_date',
                $request->tanggal
            );
        }

        if ($request->status === 'Tepat Waktu') {
            $query->where('attendances.status', '!=', 'Terlambat');
        }

        if ($request->status === 'Terlambat') {
            $query->where('attendances.status', 'Terlambat');
        }

        $presensi = $query
            ->orderByDesc('attendances.attendance_date')
            ->orderByDesc('attendances.check_in')
            ->paginate(10)
            ->withQueryString();

        return view('admin-tu.data-presensi.index', compact(
            'presensi',
            'totalGuru',
            'presensiHariIni',
            'tepatWaktuHariIni',
            'terlambatHariIni',
            'belumPresensiHariIni',
            'today'
        ));
    }
}