<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal Pengingat Jatuh Tempo BAST Otomatis 1x sehari pukul 08:00 WIB
Schedule::command('bast:remind-wa')
    ->dailyAt('08:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Jadwal Rekap Harian Scan & Radar BAST ke Telegram Admin pukul 17:00 WIB
Schedule::command('telegram:daily-recap')
    ->dailyAt('17:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
