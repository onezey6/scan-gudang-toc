<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Jadwal Pengingat Jatuh Tempo BAST Otomatis via Bot WA (Mode Aman Anti-Ban):
// - Scheduler mengecek tiap 1 menit agar pengiriman jatuh tepat di jam/menit jadwal (pas 2 jam / 4 jam)
// - Cooldown & jam aktif tetap dikontrol ketat di WhatsappReminderService:
//   Aktif 07:00–21:00 WIB | Telat 1–2 hari: tiap 4 jam | Telat >= 3 hari: tiap 2 jam | H-1/Hari-H: 1x sehari
Schedule::command('bast:remind-wa')
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Jadwal Rekap Harian Scan & Radar BAST ke Telegram Admin pukul 17:00 WIB
Schedule::command('telegram:daily-recap')
    ->dailyAt('17:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
