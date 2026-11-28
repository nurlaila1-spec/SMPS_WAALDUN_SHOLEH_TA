<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminTURiwayatNotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $riwayatNotifikasi = collect();
        $totalNotifikasi = 0;
        $totalBerhasil = 0;
        $totalGagal = 0;

        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $tanggalMulai = trim((string) $request->query('tanggal_mulai', ''));
        $tanggalSelesai = trim((string) $request->query('tanggal_selesai', ''));

        $table = 'telegram_notification_logs';

        $requiredColumns = [
            'user_id',
            'notification_type',
            'status',
            'sent_at',
            'created_at',
        ];

        $tableReady = Schema::hasTable($table);

        if ($tableReady) {
            foreach ($requiredColumns as $column) {
                if (!Schema::hasColumn($table, $column)) {
                    $tableReady = false;
                    break;
                }
            }
        }

        if ($tableReady) {
            $baseQuery = DB::table($table)
                ->join('users', $table . '.user_id', '=', 'users.id')
                ->whereNotNull($table . '.user_id');

            $baseQuery->when($search !== '', function ($query) use ($search, $table) {
                $query->where('users.name', 'like', '%' . $search . '%');
            });

            $baseQuery->when($status !== '', function ($query) use ($status, $table) {
                $query->where($table . '.status', $status);
            });

            $baseQuery->when($tanggalMulai !== '', function ($query) use ($tanggalMulai, $table) {
                $query->whereDate($table . '.sent_at', '>=', $tanggalMulai);
            });

            $baseQuery->when($tanggalSelesai !== '', function ($query) use ($tanggalSelesai, $table) {
                $query->whereDate($table . '.sent_at', '<=', $tanggalSelesai);
            });

            $totalNotifikasi = (clone $baseQuery)->count();

            $totalBerhasil = (clone $baseQuery)
                ->where($table . '.status', 'berhasil')
                ->count();

            $totalGagal = (clone $baseQuery)
                ->where($table . '.status', '!=', 'berhasil')
                ->count();

            $riwayatNotifikasi = $baseQuery
                ->select(
                    $table . '.id',
                    'users.name',
                    $table . '.notification_type',
                    $table . '.status',
                    $table . '.sent_at',
                    $table . '.created_at'
                )
                ->orderByDesc($table . '.created_at')
                ->paginate(15)
                ->withQueryString();
        }

        return view('admin-tu.riwayat-notifikasi.index', compact(
            'riwayatNotifikasi',
            'totalNotifikasi',
            'totalBerhasil',
            'totalGagal',
            'search',
            'status',
            'tanggalMulai',
            'tanggalSelesai',
            'tableReady'
        ));
    }
}