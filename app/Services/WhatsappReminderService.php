<?php

namespace App\Services;

use App\Models\HandoverDocument;
use Illuminate\Support\Facades\Http;

class WhatsappReminderService
{
    protected string $baseUrl;
    protected string $secret;
    protected bool $enabled;

    public function __construct(?string $baseUrl = null, ?string $secret = null, ?bool $enabled = null)
    {
        $this->baseUrl = rtrim($baseUrl ?? (string) config('services.whatsapp_bot.url', 'http://127.0.0.1:3001'), '/');
        $this->secret = (string) ($secret ?? config('services.whatsapp_bot.secret', ''));
        $this->enabled = $enabled ?? (bool) config('services.whatsapp_bot.enabled', true);
    }

    /**
     * Ambil status koneksi & QR Code dari service Bot WA 1-arah.
     */
    public function getBotStatus(): array
    {
        if (!$this->enabled || empty($this->baseUrl)) {
            return [
                'online' => false,
                'connected' => false,
                'status' => 'disabled',
                'qr_data_url' => null,
                'phone' => null,
                'name' => null,
                'message' => 'Bot WA Pengingat dinonaktifkan di konfigurasi.',
            ];
        }

        try {
            $req = Http::timeout(4)->acceptJson();
            if ($this->secret !== '') {
                $req = $req->withHeaders(['X-Bot-Secret' => $this->secret]);
            }

            $res = $req->get("{$this->baseUrl}/status");
            if (!$res->successful()) {
                return [
                    'online' => false,
                    'connected' => false,
                    'status' => 'error',
                    'qr_data_url' => null,
                    'phone' => null,
                    'name' => null,
                    'message' => "Service Bot WA merespons HTTP {$res->status()}.",
                ];
            }

            $data = $res->json() ?: [];

            return [
                'online' => true,
                'connected' => (bool) ($data['connected'] ?? false),
                'status' => $data['status'] ?? 'disconnected',
                'qr_data_url' => $data['qr_data_url'] ?? null,
                'phone' => $data['phone'] ?? null,
                'name' => $data['name'] ?? null,
                'last_error' => $data['last_error'] ?? null,
                'message' => ($data['connected'] ?? false)
                    ? 'Bot WA Pengingat terhubung dan siap mengirim pesan.'
                    : 'Menunggu pemindaian QR WhatsApp.',
            ];
        } catch (\Throwable $e) {
            return [
                'online' => false,
                'connected' => false,
                'status' => 'offline',
                'qr_data_url' => null,
                'phone' => null,
                'name' => null,
                'message' => 'Service Bot WA belum menyala. Jalankan wa-bot\\start-wa-bot.bat di server.',
            ];
        }
    }

    /**
     * Normalisasi nomor HP Indonesia ke format 628xxx.
     */
    public function normalizePhone(?string $rawPhone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $rawPhone);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Kirim pesan teks satu arah via Bot WA.
     */
    public function sendRawMessage(string $phone, string $message): array
    {
        if (!$this->enabled) {
            return ['success' => false, 'message' => 'Bot WhatsApp sedang dinonaktifkan.'];
        }

        $normalized = $this->normalizePhone($phone);
        if (strlen($normalized) < 9) {
            return ['success' => false, 'message' => 'Nomor WhatsApp peminjam tidak valid atau kosong.'];
        }

        try {
            $req = Http::timeout(10)->acceptJson();
            if ($this->secret !== '') {
                $req = $req->withHeaders(['X-Bot-Secret' => $this->secret]);
            }

            $res = $req->post("{$this->baseUrl}/send", [
                'phone' => $normalized,
                'message' => $message,
            ]);

            $payload = $res->json() ?: [];
            if ($res->successful() && ($payload['success'] ?? false)) {
                return [
                    'success' => true,
                    'phone' => $normalized,
                    'message_id' => $payload['message_id'] ?? null,
                    'message' => $payload['message'] ?? "Pengingat terkirim ke +{$normalized}.",
                ];
            }

            return [
                'success' => false,
                'message' => $payload['message'] ?? "Gagal mengirim via Bot WA (HTTP {$res->status()}).",
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Service Bot WA tidak terjangkau (pastikan wa-bot sedang berjalan).',
            ];
        }
    }

    /**
     * Cek apakah waktu saat ini berada dalam jam operasional aman pengiriman WA (07:00 - 21:00 WIB)
     * agar penerima tidak terganggu tengah malam dan menurunkan risiko blokir WhatsApp.
     */
    public function isWithinActiveHours(): bool
    {
        $tz = (string) config('services.whatsapp_bot.timezone', 'Asia/Jakarta');
        $startHour = (int) config('services.whatsapp_bot.active_start_hour', 7);
        $endHour = (int) config('services.whatsapp_bot.active_end_hour', 21);
        $currentHour = now()->timezone($tz)->hour;

        return $currentHour >= $startHour && $currentHour < $endHour;
    }

    /**
     * Kirim pengingat jatuh tempo untuk 1 dokumen BAST dengan mode aman Anti-Ban:
     * - Pengiriman otomatis hanya berjalan pada jam operasional (07:00–21:00 WIB).
     * - Terlambat 1–2 hari: tiap 4 jam | Terlambat >= 3 hari: tiap 2 jam.
     * - Belum terlambat (H-1 / Hari-H): maksimal 1x per hari.
     */
    public function sendBastReminder(HandoverDocument $handover, bool $force = false): array
    {
        if ($handover->document_type !== 'bast' || $handover->status !== 'active') {
            return ['success' => false, 'skipped' => true, 'message' => 'Dokumen ini bukan BAST pinjam pakai aktif.'];
        }

        if (empty($handover->second_party_phone)) {
            $handover->update(['last_wa_reminder_status' => 'Nomor HP peminjam kosong']);
            return ['success' => false, 'skipped' => true, 'message' => "Nomor HP penerima pada {$handover->document_no} belum diisi."];
        }

        if (!$force) {
            if (!$this->isWithinActiveHours()) {
                $start = str_pad((string) config('services.whatsapp_bot.active_start_hour', 7), 2, '0', STR_PAD_LEFT) . ':00';
                $end = str_pad((string) config('services.whatsapp_bot.active_end_hour', 21), 2, '0', STR_PAD_LEFT) . ':00';

                return [
                    'success' => false,
                    'skipped' => true,
                    'message' => "Diluar jam operasional WA ({$start}–{$end} WIB); ditunda untuk mencegah blokir.",
                ];
            }

            if ($handover->is_overdue) {
                $earlyHours = max(1, (int) config('services.whatsapp_bot.overdue_early_hours', 4));
                $lateHours = max(1, (int) config('services.whatsapp_bot.overdue_late_hours', 2));
                $requiredHours = $handover->days_overdue >= 3 ? $lateHours : $earlyHours;
                // Toleransi 30 detik agar eksekusi scheduler per-menit tetap jatuh tepat di menit ke-120 / ke-240
                $cooldownSeconds = max(60, ($requiredHours * 3600) - 30);

                if ($handover->last_wa_reminder_at !== null && $handover->last_wa_reminder_at->gt(now()->subSeconds($cooldownSeconds))) {
                    return [
                        'success' => false,
                        'skipped' => true,
                        'message' => "Pengingat {$handover->document_no} menunggu jeda aman anti-ban ({$requiredHours} jam).",
                    ];
                }
            } elseif ($handover->was_reminded_today) {
                return [
                    'success' => false,
                    'skipped' => true,
                    'message' => "Pengingat untuk {$handover->document_no} sudah dikirim hari ini (anti-spam aktif).",
                ];
            }
        }

        $result = $this->sendRawMessage($handover->second_party_phone, $handover->buildWhatsappReminderMessage());

        if ($result['success']) {
            $newCount = (int) $handover->wa_reminder_count + 1;
            $handover->update([
                'last_wa_reminder_at' => now(),
                'wa_reminder_count' => $newCount,
                'last_wa_reminder_status' => 'Terkirim ke +' . ($result['phone'] ?? ''),
            ]);

            // Eskalasi ke Telegram Admin pada pengingat ke-3 dan tiap kelipatan 4 setelahnya agar atasan ikut memantau tanpa spam berlebihan
            if ($handover->is_overdue && ($newCount === 3 || ($newCount > 3 && ($newCount - 3) % 4 === 0))) {
                try {
                    $tg = app(TelegramService::class);
                    if ($tg->isConfigured() && !empty($tg->getDefaultChatId())) {
                        $esc = "🚨 <b>ESKALASI BAST MENUNGGAK (Reminder WA ke-{$newCount})</b>\n"
                            . "━━━━━━━━━━━━━━━━━━━━\n"
                            . "📄 Dokumen: <code>" . e($handover->document_no) . "</code>\n"
                            . "👤 Peminjam: <b>" . e($handover->second_party_name) . "</b> (" . e($handover->second_party_phone) . ")\n"
                            . "⏰ Terlambat: <b>{$handover->days_overdue} hari</b>\n"
                            . "<i>Sudah diingatkan {$newCount}x via logistiktocbot namun belum ada pengembalian. Mohon tindak lanjut atasan/admin.</i>";
                        $tg->sendNotification($esc);
                    }
                } catch (\Throwable $e) {
                    // Jangan gagalkan proses WA bila Telegram belum siap
                }
            }
        } else {
            $handover->update([
                'last_wa_reminder_status' => mb_substr($result['message'] ?? 'Gagal kirim', 0, 145),
            ]);
        }

        return $result;
    }

    /**
     * Proses massal seluruh BAST aktif yang H-1, Hari-H, atau Telat.
     */
    public function sendDueReminders(?bool $includeTomorrow = null, bool $force = false): array
    {
        $includeH1 = $includeTomorrow ?? (bool) config('services.whatsapp_bot.remind_h1', true);
        $cutoffDate = $includeH1 ? now()->addDay()->toDateString() : now()->toDateString();

        $documents = HandoverDocument::with('items.item')
            ->where('document_type', 'bast')
            ->where('status', 'active')
            ->whereNotNull('expected_return_date')
            ->whereDate('expected_return_date', '<=', $cutoffDate)
            ->orderBy('expected_return_date', 'asc')
            ->get();

        $summary = [
            'total_candidates' => $documents->count(),
            'sent' => 0,
            'skipped' => 0,
            'failed' => 0,
            'details' => [],
        ];

        $sentLines = [];
        $totalCandidates = $documents->count();
        foreach ($documents as $idx => $doc) {
            $res = $this->sendBastReminder($doc, $force);
            if ($res['success']) {
                $summary['sent']++;
                $sentLines[] = "• *{$doc->document_no}* — {$doc->second_party_name} (" . ($doc->days_overdue > 0 ? "Telat {$doc->days_overdue} hari" : 'Jatuh tempo') . ')';

                // Beri jeda acak 8–16 detik sebelum penerima berikutnya agar pola trafik alami & aman dari deteksi spam WhatsApp
                if ($idx < ($totalCandidates - 1) && !app()->runningUnitTests()) {
                    sleep(random_int(8, 16));
                }
            } elseif (!empty($res['skipped'])) {
                $summary['skipped']++;
            } else {
                $summary['failed']++;
            }

            $summary['details'][] = [
                'document_no' => $doc->document_no,
                'recipient' => $doc->second_party_name,
                'result' => $res['message'],
                'success' => (bool) $res['success'],
            ];
        }

        $ccPhone = (string) config('services.whatsapp_bot.admin_cc_phone', '');
        if ($summary['sent'] > 0 && $ccPhone !== '') {
            $rekap = "📋 *Rekap Pengingat logistiktocbot (LOGISTIK.TOC)*\n"
                . "Berhasil mengirim *{$summary['sent']}* pengingat pengembalian BAST:\n"
                . implode("\n", $sentLines);
            $this->sendRawMessage($ccPhone, $rekap);
        }

        return $summary;
    }

    /**
     * Putuskan sesi WA saat ini supaya admin bisa scan QR nomor baru.
     */
    public function logoutBot(): array
    {
        try {
            $req = Http::timeout(6)->acceptJson();
            if ($this->secret !== '') {
                $req = $req->withHeaders(['X-Bot-Secret' => $this->secret]);
            }

            $res = $req->post("{$this->baseUrl}/logout");
            $data = $res->json() ?: [];

            return [
                'success' => $res->successful() && ($data['success'] ?? false),
                'message' => $data['message'] ?? 'Permintaan putus sesi diproses.',
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Service Bot WA tidak aktif atau tidak terjangkau.'];
        }
    }
}
