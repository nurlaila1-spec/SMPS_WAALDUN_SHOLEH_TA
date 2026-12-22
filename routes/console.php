<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengingat presensi Guru dan laporan kepada Admin TU
Schedule::command('presensi:kirim-pengingat')
    ->dailyAt('11:30')
    ->timezone('Asia/Makassar')
    ->withoutOverlapping();