<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KepalaSekolahDashboardController extends Controller
{
    /**
     * Dashboard utama Kepala Sekolah.
     */
    public function index(Request $request)
    {
        $timezone = 'Asia/Makassar';
        $today = Carbon::now($timezone)->toDateString();

        $request->validate([
            'periode' => ['nullable', 'in:harian,mingguan,bulanan,rentang'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $periode = $request->input('periode', 'harian');

        switch ($periode) {
            case 'mingguan':
                $startDate = Carbon::now($timezone)
                    ->startOfWeek()
                    ->toDateString();

                $endDate = Carbon::now($timezone)
                    ->endOfWeek()
                    ->toDateString();
                break;

            case 'bulanan':
                $startDate = Carbon::now($timezone)
                    ->startOfMonth()
                    ->toDateString();

                $endDate = Carbon::now($timezone)
                    ->endOfMonth()
                    ->toDateString();
                break;

            case 'rentang':
                $startDate = $request->input('start_date', $today);
                $endDate = $request->input('end_date', $today);
                break;

            default:
                $startDate = $today;
                $endDate = $today;
                $periode = 'harian';
                break;
        }

        $data = $this->buildRekapData(
            $startDate,
            $endDate,
            'semua'
        );

        $totalKategori = $data['totalKategori'];

        $persentase = function ($jumlah) use ($totalKategori) {
            return $totalKategori > 0
                ? round(($jumlah / $totalKategori) * 100, 1)
                : 0;
        };

        $grafik = [
            'hadir' => $persentase($data['totalHadir']),
            'terlambat' => $persentase($data['totalTerlambat']),
            'izin' => $persentase($data['totalIzin']),
            'sakit' => $persentase($data['totalSakit']),
            'dinas_luar' => $persentase($data['totalDinasLuar']),
        ];

        $namaPeriode = $this->formatNamaPeriode(
            $startDate,
            $endDate
        );

        return view('kepala-sekolah.dashboard', array_merge(
            $data,
            [
                'grafik' => $grafik,
                'periode' => $periode,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'namaPeriode' => $namaPeriode,
            ]
        ));
    }

    /**
     * Halaman Rekapitulasi Presensi.
     */
    public function rekapitulasi(Request $request)
    {
        $timezone = 'Asia/Makassar';
        $today = Carbon::now($timezone)->toDateString();

        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => [
                'nullable',
                'in:semua,hadir,terlambat,izin,sakit,dinas luar'
            ],
        ]);

        $startDate = $request->input('start_date', $today);
        $endDate = $request->input('end_date', $today);
        $statusFilter = $request->input('status', 'semua');

        $data = $this->buildRekapData(
            $startDate,
            $endDate,
            $statusFilter
        );

        $namaPeriode = $this->formatNamaPeriode(
            $startDate,
            $endDate
        );

        return view('kepala-sekolah.rekapitulasi', array_merge(
            $data,
            [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'statusFilter' => $statusFilter,
                'namaPeriode' => $namaPeriode,
            ]
        ));
    }

    /**
     * Halaman Laporan Presensi Kepala Sekolah.
     */
    public function laporanPresensi(Request $request)
    {
        $timezone = 'Asia/Makassar';
        $today = Carbon::now($timezone)->toDateString();

        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => [
                'nullable',
                'in:semua,hadir,terlambat,izin,sakit,dinas luar'
            ],
        ]);

        $startDate = $request->input('start_date', $today);
        $endDate = $request->input('end_date', $today);
        $statusFilter = $request->input('status', 'semua');

        $data = $this->buildRekapData(
            $startDate,
            $endDate,
            $statusFilter
        );

        $totalKategori = $data['totalKategori'];

        $persentase = function ($jumlah) use ($totalKategori) {
            return $totalKategori > 0
                ? round(($jumlah / $totalKategori) * 100, 1)
                : 0;
        };

        $grafik = [
            'hadir' => $persentase($data['totalHadir']),
            'terlambat' => $persentase($data['totalTerlambat']),
            'izin' => $persentase($data['totalIzin']),
            'sakit' => $persentase($data['totalSakit']),
            'dinas_luar' => $persentase($data['totalDinasLuar']),
        ];

        $namaPeriode = $this->formatNamaPeriode(
            $startDate,
            $endDate
        );

        return view('kepala-sekolah.laporan-presensi', array_merge(
            $data,
            [
                'startDate' => $startDate,
                'endDate' => $endDate,
                'statusFilter' => $statusFilter,
                'namaPeriode' => $namaPeriode,
                'grafik' => $grafik,
            ]
        ));
    }

    /**
     * Mengambil dan menghitung rekap presensi guru.
     */
    private function buildRekapData(
        string $startDate,
        string $endDate,
        string $statusFilter = 'semua'
    ): array {
        $teachers = User::where('role', 'Guru')
            ->orderBy('name')
            ->get();

        $teacherIds = $teachers->pluck('id');

        $attendanceData = DB::table('attendances')
            ->whereIn('user_id', $teacherIds)
            ->whereBetween('attendance_date', [
                $startDate,
                $endDate
            ])
            ->get();

        /*
         * Hanya pengajuan yang sudah disetujui Kepala Sekolah
         * yang masuk ke rekapitulasi.
         */
        $leaveData = DB::table('leave_requests')
            ->whereIn('user_id', $teacherIds)
            ->where('status', 'approved')
            ->whereNotNull('principal_approved_by')
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->get();

        $rekapGuru = $teachers->map(function ($teacher) use (
            $attendanceData,
            $leaveData,
            $startDate,
            $endDate
        ) {
            $attendance = $attendanceData->where(
                'user_id',
                $teacher->id
            );

            $leave = $leaveData->where(
                'user_id',
                $teacher->id
            );

            $hadir = $attendance->filter(function ($item) {
                return strtolower(trim($item->status ?? '')) === 'hadir';
            })->count();

            $terlambat = $attendance->filter(function ($item) {
                return strtolower(trim($item->status ?? '')) === 'terlambat';
            })->count();

            $izin = 0;
            $sakit = 0;
            $dinasLuar = 0;

            foreach ($leave as $item) {
                $jenis = strtolower(trim($item->leave_type ?? ''));

                $mulai = Carbon::parse($item->start_date)
                    ->max(Carbon::parse($startDate));

                $selesai = Carbon::parse($item->end_date)
                    ->min(Carbon::parse($endDate));

                if ($mulai->gt($selesai)) {
                    continue;
                }

                $jumlahHari = CarbonPeriod::create(
                    $mulai->toDateString(),
                    $selesai->toDateString()
                )->count();

                if (in_array($jenis, [
                    'izin pribadi',
                    'keperluan keluarga',
                    'lainnya',
                    'izin'
                ], true)) {
                    $izin += $jumlahHari;
                } elseif ($jenis === 'sakit') {
                    $sakit += $jumlahHari;
                } elseif (in_array($jenis, [
                    'dinas',
                    'dinas luar'
                ], true)) {
                    $dinasLuar += $jumlahHari;
                }
            }

            return (object) [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'izin' => $izin,
                'sakit' => $sakit,
                'dinas_luar' => $dinasLuar,
            ];
        });

        /*
         * Terapkan filter status pada setiap guru.
         * Kolom kategori lain menjadi nol ketika satu status dipilih.
         */
        if ($statusFilter !== 'semua') {
            $rekapGuru = $rekapGuru->map(function ($guru) use ($statusFilter) {
                $guru->hadir = $statusFilter === 'hadir'
                    ? $guru->hadir : 0;

                $guru->terlambat = $statusFilter === 'terlambat'
                    ? $guru->terlambat : 0;

                $guru->izin = $statusFilter === 'izin'
                    ? $guru->izin : 0;

                $guru->sakit = $statusFilter === 'sakit'
                    ? $guru->sakit : 0;

                $guru->dinas_luar = $statusFilter === 'dinas luar'
                    ? $guru->dinas_luar : 0;

                return $guru;
            });
        }

        $totalHadir = $rekapGuru->sum('hadir');
        $totalTerlambat = $rekapGuru->sum('terlambat');
        $totalIzin = $rekapGuru->sum('izin');
        $totalSakit = $rekapGuru->sum('sakit');
        $totalDinasLuar = $rekapGuru->sum('dinas_luar');

        $totalKategori = $totalHadir
            + $totalTerlambat
            + $totalIzin
            + $totalSakit
            + $totalDinasLuar;

        return [
            'teachers' => $teachers,
            'rekapGuru' => $rekapGuru,
            'totalGuru' => $teachers->count(),
            'totalHadir' => $totalHadir,
            'totalTerlambat' => $totalTerlambat,
            'totalIzin' => $totalIzin,
            'totalSakit' => $totalSakit,
            'totalDinasLuar' => $totalDinasLuar,
            'totalKategori' => $totalKategori,
        ];
    }

    /**
     * Format tanggal laporan dalam bahasa Indonesia.
     */
    private function formatNamaPeriode(
        string $startDate,
        string $endDate
    ): string {
        $namaPeriode = Carbon::parse($startDate)
            ->locale('id')
            ->translatedFormat('d F Y');

        if ($startDate !== $endDate) {
            $namaPeriode .= ' - ' . Carbon::parse($endDate)
                ->locale('id')
                ->translatedFormat('d F Y');
        }

        return $namaPeriode;
    }
}