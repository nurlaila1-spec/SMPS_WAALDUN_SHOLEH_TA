<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminTULaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->query('bulan', now('Asia/Makassar')->month);
        $tahun = (int) $request->query('tahun', now('Asia/Makassar')->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now('Asia/Makassar')->month;
        }

        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now('Asia/Makassar')->year;
        }

        $awalBulan = Carbon::createFromDate($tahun, $bulan, 1, 'Asia/Makassar')
            ->startOfMonth();

        $akhirBulan = $awalBulan->copy()->endOfMonth();

        $namaBulan = $awalBulan->locale('id')->translatedFormat('F');

        $teachers = User::where('role', 'Guru')
            ->orderBy('name')
            ->get();

        $rekapPresensi = collect();

        $totalCatatan = 0;
        $totalHadir = 0;
        $totalTerlambat = 0;
        $totalIzin = 0;

        $tabelTersedia = Schema::hasTable('attendances')
            && Schema::hasColumn('attendances', 'user_id')
            && Schema::hasColumn('attendances', 'attendance_date')
            && Schema::hasColumn('attendances', 'check_in')
            && Schema::hasColumn('attendances', 'status');

        if ($tabelTersedia) {
            $dataPresensi = DB::table('attendances')
                ->whereBetween('attendance_date', [
                    $awalBulan->toDateString(),
                    $akhirBulan->toDateString(),
                ])
                ->get([
                    'user_id',
                    'attendance_date',
                    'check_in',
                    'status',
                ]);

            $presensiPerGuru = $dataPresensi->groupBy('user_id');

            $rekapPresensi = $teachers->map(function ($teacher) use ($presensiPerGuru) {
                $catatan = $presensiPerGuru->get($teacher->id, collect());

                $jumlahCatatan = $catatan->count();
                $jumlahHadir = 0;
                $jumlahTerlambat = 0;
                $jumlahIzin = 0;

                foreach ($catatan as $item) {
                    $status = strtolower(trim((string) $item->status));

                    if (str_contains($status, 'izin')) {
                        $jumlahIzin++;
                    } elseif (str_contains($status, 'terlambat')) {
                        $jumlahTerlambat++;
                    } elseif (!empty($item->check_in)) {
                        $jumlahHadir++;
                    }
                }

                return (object) [
                    'id' => $teacher->id,
                    'nama' => $teacher->name,
                    'total_catatan' => $jumlahCatatan,
                    'hadir' => $jumlahHadir,
                    'terlambat' => $jumlahTerlambat,
                    'izin' => $jumlahIzin,
                ];
            });

            $totalCatatan = $rekapPresensi->sum('total_catatan');
            $totalHadir = $rekapPresensi->sum('hadir');
            $totalTerlambat = $rekapPresensi->sum('terlambat');
            $totalIzin = $rekapPresensi->sum('izin');
        }

        return view('admin-tu.laporan.index', compact(
            'bulan',
            'tahun',
            'namaBulan',
            'awalBulan',
            'akhirBulan',
            'teachers',
            'rekapPresensi',
            'totalCatatan',
            'totalHadir',
            'totalTerlambat',
            'totalIzin',
            'tabelTersedia'
        ));
    }
}