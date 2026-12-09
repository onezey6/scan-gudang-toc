<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal Pengingat Jatuh Tempo BAST Otomatis via Bot WA:
// - BAST Terlambat (overdue): otomatis dikirim berulang setiap 5 menit hingga dikembalikan (BAP)
// - BAST H-1 / Hari-H: tetap dibatasi 1x sehari (anti-spam di WhatsappReminderService)
Schedule::command('bast:remind-wa')
    ->everyFiveMinutes()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Jadwal Rekap Harian Scan & Radar BAST ke Telegram Admin pukul 17:00 WIB
Schedule::command('telegram:daily-recap')
    ->dailyAt('17:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
