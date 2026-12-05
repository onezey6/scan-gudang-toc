<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal Pengingat Jatuh Tempo BAST Otomatis tiap 5 menit (anti-spam harian menjaga tetap maks 1x/hari per BAST)
Schedule::command('bast:remind-wa')
    ->everyFiveMinutes()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Jadwal Rekap Harian Scan & Radar BAST ke Telegram Admin pukul 17:00 WIB
Schedule::command('telegram:daily-recap')
    ->dailyAt('17:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
