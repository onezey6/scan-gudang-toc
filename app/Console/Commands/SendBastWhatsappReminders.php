<?php

namespace App\Console\Commands;

use App\Models\HandoverDocument;
use App\Services\WhatsappReminderService;
use Illuminate\Console\Command;

class SendBastWhatsappReminders extends Command
{
    protected $signature = 'bast:remind-wa
                            {--force : Kirim ulang meskipun sudah diingatkan hari ini}
                            {--dry-run : Hanya tampilkan daftar BAST tanpa mengirim pesan}';

    protected $description = 'Kirim pengingat jatuh tempo pengembalian BAST secara otomatis via Bot WhatsApp 1-arah';

    public function handle(WhatsappReminderService $waBot): int
    {
        if ($this->option('dry-run')) {
            $includeH1 = (bool) config('services.whatsapp_bot.remind_h1', true);
            $cutoffDate = $includeH1 ? now()->addDay()->toDateString() : now()->toDateString();

            $docs = HandoverDocument::with('items.item')
                ->where('document_type', 'bast')
                ->where('status', 'active')
                ->whereNotNull('expected_return_date')
                ->whereDate('expected_return_date', '<=', $cutoffDate)
                ->get();

            $this->info("Mode Dry-Run: Ditemukan {$docs->count()} BAST kandidat pengingat.");
            foreach ($docs as $doc) {
                $this->line("- {$doc->document_no} | {$doc->second_party_name} | HP: " . ($doc->second_party_phone ?: '-') . " | Batas: {$doc->expected_return_date?->format('d/m/Y')}");
            }

            return self::SUCCESS;
        }

        $summary = $waBot->sendDueReminders(null, (bool) $this->option('force'));

        $this->info("Pengingat BAST via WA Bot selesai: {$summary['sent']} terkirim, {$summary['skipped']} dilewati, {$summary['failed']} gagal.");

        foreach ($summary['details'] as $detail) {
            $prefix = $detail['success'] ? '✓' : '•';
            $this->line("  {$prefix} {$detail['document_no']} ({$detail['recipient']}): {$detail['result']}");
        }

        return self::SUCCESS;
    }
}
