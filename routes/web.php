<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaceAttendanceController;
use App\Http\Controllers\PengajuanIzinController;
use App\Http\Controllers\JadwalKerjaController;
use App\Http\Controllers\TelegramTestController;
use App\Http\Controllers\TelegramNotificationController;
use App\Http\Controllers\LaporanPresensiController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PengaturanAkunController;

use App\Http\Controllers\AdminTUDashboardController;
use App\Http\Controllers\AdminTUDataGuruController;
use App\Http\Controllers\AdminTUDataPresensiController;
use App\Http\Controllers\AdminTUJadwalKerjaController;
use App\Http\Controllers\AdminTUPengingatController;
use App\Http\Controllers\AdminTURiwayatNotifikasiController;
use App\Http\Controllers\AdminTULaporanController;
use App\Http\Controllers\AdminTUProfilController;
use App\Http\Controllers\AdminTUPengaturanAkunController;

use App\Http\Controllers\KepalaSekolahDashboardController;
use App\Http\Controllers\KepalaSekolahProfilController;
use App\Http\Controllers\KepalaSekolahPengaturanAkunController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTENTIKASI
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.authenticate');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| PENGUJIAN TELEGRAM
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {

    Route::middleware('auth')->group(function () {

        Route::get('/test-telegram', [TelegramTestController::class, 'index'])
            ->name('telegram.test');

        Route::get('/telegram-updates', [TelegramTestController::class, 'getUpdates'])
            ->name('telegram.updates');

    });

}


/*
|--------------------------------------------------------------------------
| ADMIN TU
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Kepala TU'])
    ->prefix('admin-tu')
    ->name('admin-tu.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN TU
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminTUDashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | DATA GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/data-guru', [AdminTUDataGuruController::class, 'index'])
            ->name('data-guru.index');

        Route::post('/data-guru/import', [AdminTUDataGuruController::class, 'import'])
            ->name('data-guru.import');

        Route::get('/data-guru/template', [AdminTUDataGuruController::class, 'template'])
            ->name('data-guru.template');

        Route::get('/data-guru/export', [AdminTUDataGuruController::class, 'export'])
            ->name('data-guru.export');


        /*
        |--------------------------------------------------------------------------
        | DATA PRESENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/data-presensi', [AdminTUDataPresensiController::class, 'index'])
            ->name('data-presensi.index');


        /*
        |--------------------------------------------------------------------------
        | JADWAL KERJA
        |--------------------------------------------------------------------------
        */

        Route::get('/jadwal-kerja', [AdminTUJadwalKerjaController::class, 'index'])
            ->name('jadwal-kerja.index');


        /*
        |--------------------------------------------------------------------------
        | PENGINGAT PRESENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/pengingat', [AdminTUPengingatController::class, 'index'])
            ->name('pengingat.index');

        Route::post('/kirim-pengingat', [AdminTUDashboardController::class, 'kirimPengingat'])
            ->name('kirim-pengingat');


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::get('/riwayat-notifikasi', [AdminTURiwayatNotifikasiController::class, 'index'])
            ->name('riwayat-notifikasi.index');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PRESENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan', [AdminTULaporanController::class, 'index'])
            ->name('laporan.index');


        /*
        |--------------------------------------------------------------------------
        | PENGAJUAN IZIN
        |--------------------------------------------------------------------------
        */

        Route::get('/pengajuan-izin', [PengajuanIzinController::class, 'tuQueue'])
            ->name('pengajuan-izin.index');

        Route::get('/pengajuan-izin/{leaveRequest}/lampiran', [
            PengajuanIzinController::class,
            'downloadAttachment'
        ])->name('pengajuan-izin.attachment');


        /*
        |--------------------------------------------------------------------------
        | PERSETUJUAN IZIN ADMIN TU
        |--------------------------------------------------------------------------
        */

        Route::post('/persetujuan-izin/{leaveRequest}/setujui', [
            PengajuanIzinController::class,
            'tuApprove'
        ])->name('persetujuan-izin.approve');

        Route::post('/persetujuan-izin/{leaveRequest}/tolak', [
            PengajuanIzinController::class,
            'tuReject'
        ])->name('persetujuan-izin.reject');


        /*
        |--------------------------------------------------------------------------
        | PROFIL ADMIN TU
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', [AdminTUProfilController::class, 'index'])
            ->name('profil');


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN AKUN ADMIN TU
        |--------------------------------------------------------------------------
        */

        Route::get('/pengaturan-akun', [AdminTUPengaturanAkunController::class, 'index'])
            ->name('pengaturan-akun');

        Route::put('/pengaturan-akun/password', [
            AdminTUPengaturanAkunController::class,
            'updatePassword'
        ])->name('pengaturan-akun.password');

    });


/*
|--------------------------------------------------------------------------
| KEPALA SEKOLAH
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Kepala Sekolah'])
    ->prefix('kepala-sekolah')
    ->name('kepala-sekolah.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            KepalaSekolahDashboardController::class,
            'index'
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | REKAPITULASI PRESENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/rekapitulasi-presensi', [
            KepalaSekolahDashboardController::class,
            'rekapitulasi'
        ])->name('rekapitulasi');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PRESENSI
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan-presensi', [
            KepalaSekolahDashboardController::class,
            'laporanPresensi'
        ])->name('laporan-presensi');


        /*
        |--------------------------------------------------------------------------
        | PROFIL KEPALA SEKOLAH
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', [
            KepalaSekolahProfilController::class,
            'index'
        ])->name('profil');


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN AKUN
        |--------------------------------------------------------------------------
        */

        Route::get('/pengaturan-akun', [
            KepalaSekolahPengaturanAkunController::class,
            'index'
        ])->name('pengaturan-akun');

        Route::put('/pengaturan-akun/password', [
            KepalaSekolahPengaturanAkunController::class,
            'updatePassword'
        ])->name('pengaturan-akun.password');

    });


/*
|--------------------------------------------------------------------------
| GURU DAN FITUR PERSETUJUAN
|--------------------------------------------------------------------------
*/

Route::prefix('guru')
    ->name('guru.')
    ->middleware('auth')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | JADWAL KERJA GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/jadwal-kerja', [JadwalKerjaController::class, 'index'])
            ->middleware('role:Guru')
            ->name('jadwal-kerja');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PRESENSI GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan-presensi', [LaporanPresensiController::class, 'index'])
            ->name('laporan-presensi');


        /*
        |--------------------------------------------------------------------------
        | PROFIL GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', [ProfilController::class, 'index'])
            ->middleware('role:Guru')
            ->name('profil');


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN AKUN GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/pengaturan-akun', [PengaturanAkunController::class, 'index'])
            ->middleware('role:Guru')
            ->name('pengaturan-akun');

        Route::put('/pengaturan-akun/password', [
            PengaturanAkunController::class,
            'updatePassword'
        ])
            ->middleware('role:Guru')
            ->name('pengaturan-akun.password');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI TELEGRAM GURU
        |--------------------------------------------------------------------------
        */

        Route::get('/notifikasi', [TelegramNotificationController::class, 'index'])
            ->name('notifikasi.index');

        Route::post('/notifikasi/chat-id', [TelegramNotificationController::class, 'saveChatId'])
            ->name('notifikasi.chat-id');

        Route::post('/notifikasi/pengaturan', [TelegramNotificationController::class, 'updatePreferences'])
            ->name('notifikasi.preferences');

        Route::post('/notifikasi/tes', [TelegramNotificationController::class, 'sendTest'])
            ->name('notifikasi.test');


        /*
        |--------------------------------------------------------------------------
        | FITUR KHUSUS GURU
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:Guru')->group(function () {

            Route::get('/presensi-wajah', [FaceAttendanceController::class, 'index'])
                ->name('presensi-wajah');

            Route::post('/presensi-wajah/daftar-wajah', [FaceAttendanceController::class, 'enroll'])
                ->name('presensi-wajah.enroll');

            Route::post('/presensi-wajah/masuk', [FaceAttendanceController::class, 'checkIn'])
                ->name('presensi-wajah.check-in');

            Route::post('/presensi-wajah/pulang', [FaceAttendanceController::class, 'checkOut'])
                ->name('presensi-wajah.check-out');

            Route::get('/riwayat-presensi', [FaceAttendanceController::class, 'history'])
                ->name('riwayat-presensi');

            Route::get('/pengajuan-izin', [PengajuanIzinController::class, 'index'])
                ->name('pengajuan-izin.index');

            Route::post('/pengajuan-izin', [PengajuanIzinController::class, 'store'])
                ->name('pengajuan-izin.store');

            Route::get('/pengajuan-izin/{leaveRequest}/lampiran', [
                PengajuanIzinController::class,
                'downloadAttachment'
            ])->name('pengajuan-izin.attachment');

        });


        /*
        |--------------------------------------------------------------------------
        | PERSETUJUAN KEPALA TU
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:Kepala TU')->group(function () {

            Route::get('/persetujuan-izin/kepala-tu', [
                PengajuanIzinController::class,
                'tuQueue'
            ])->name('persetujuan-izin.tu');

            Route::post('/persetujuan-izin/{leaveRequest}/kepala-tu/setujui', [
                PengajuanIzinController::class,
                'tuApprove'
            ])->name('persetujuan-izin.tu.approve');

            Route::post('/persetujuan-izin/{leaveRequest}/kepala-tu/tolak', [
                PengajuanIzinController::class,
                'tuReject'
            ])->name('persetujuan-izin.tu.reject');

        });


        /*
        |--------------------------------------------------------------------------
        | PERSETUJUAN KEPALA SEKOLAH
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:Kepala Sekolah')->group(function () {

            Route::get('/persetujuan-izin/kepala-sekolah', [
                PengajuanIzinController::class,
                'principalQueue'
            ])->name('persetujuan-izin.principal');

            Route::post('/persetujuan-izin/{leaveRequest}/kepala-sekolah/setujui', [
                PengajuanIzinController::class,
                'principalApprove'
            ])->name('persetujuan-izin.principal.approve');

            Route::post('/persetujuan-izin/{leaveRequest}/kepala-sekolah/tolak', [
                PengajuanIzinController::class,
                'principalReject'
            ])->name('persetujuan-izin.principal.reject');

        });

    });