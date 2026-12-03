<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\HandoverDocument;
use App\Services\WhatsappReminderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WhatsappBotController extends Controller
{
    public function status(WhatsappReminderService $waBot)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return response()->json($waBot->getBotStatus());
    }

    public function sendTest(Request $request, WhatsappReminderService $waBot)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $validated = $request->validate([
            'phone' => ['required', 'string', 'min:8', 'max:25'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $msg = trim((string) ($validated['message'] ?? '')) ?: "✅ *Tes Koneksi logistiktocbot (LOGISTIK.TOC)*\nBot WhatsApp 1-arah khusus pengingat jatuh tempo BAST telah aktif dan siap digunakan.";

        $res = $waBot->sendRawMessage($validated['phone'], $msg);

        return response()->json($res, $res['success'] ? 200 : 422);
    }

    public function runDueReminders(Request $request, WhatsappReminderService $waBot)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $force = $request->boolean('force', false);
        $summary = $waBot->sendDueReminders(null, $force);

        AccessLog::record(
            'activity',
            "Menjalankan pengiriman massal pengingat BAST via Bot WA (Terkirim: {$summary['sent']}, Dilewati: {$summary['skipped']}, Gagal: {$summary['failed']})",
            Auth::user(),
            $request
        );

        return response()->json([
            'success' => $summary['failed'] === 0 || $summary['sent'] > 0,
            'summary' => $summary,
            'message' => "Selesai: {$summary['sent']} terkirim, {$summary['skipped']} dilewati, {$summary['failed']} gagal.",
        ]);
    }

    public function remindDocument(Request $request, HandoverDocument $handover, WhatsappReminderService $waBot)
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang dapat mengirim pengingat WhatsApp.');

        $res = $waBot->sendBastReminder($handover, $request->boolean('force', true));

        if ($res['success']) {
            AccessLog::record(
                'activity',
                "Mengirim pengingat WA Bot untuk {$handover->document_no} ke {$handover->second_party_name} ({$handover->second_party_phone})",
                Auth::user(),
                $request
            );
        }

        if ($request->expectsJson()) {
            return response()->json($res, $res['success'] ? 200 : 422);
        }

        return $res['success']
            ? back()->with('success', "Pengingat Bot WA untuk {$handover->document_no} berhasil dikirim!")
            : back()->withErrors(['whatsapp_bot' => $res['message']]);
    }

    public function logout(WhatsappReminderService $waBot)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return response()->json($waBot->logoutBot());
    }
}
