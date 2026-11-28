<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class SendTelegramDailyRecap extends Command
{
    protected $signature = 'telegram:daily-recap';
    protected $description = 'Kirim rekapitulasi harian scan gudang & radar BAST ke Telegram Admin';

    public function handle(TelegramService $telegram): int
    {
        if (!$telegram->isConfigured() || empty($telegram->getDefaultChatId())) {
            $this->warn('Telegram Bot Token atau Chat ID belum dikonfigurasi di .env.');
            return self::SUCCESS;
        }

        $recap = $telegram->getTodaySummary() . "\n\n" . $telegram->getOverdueHandovers();
        $ok = (bool) $telegram->sendNotification($recap);

        if ($ok) {
            $this->info('Rekap harian Telegram berhasil dikirim.');
            return self::SUCCESS;
        }

        $this->error('Gagal mengirim rekap harian Telegram.');
        return self::FAILURE;
    }
}
