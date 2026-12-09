<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\HandoverDocument;
use App\Models\HandoverItem;
use App\Models\Item;
use App\Models\User;
use App\Services\WhatsappReminderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsappBotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Kunci waktu simulasi pada jam operasional aktif (10:00 WIB) agar test konsisten kapan pun dijalankan
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0, 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createOverdueBast(?string $phone = '081234567890', int $daysAgo = 2): HandoverDocument
    {
        $user = User::factory()->create([
            'username' => 'adm_' . uniqid(),
            'role' => 'admin',
        ]);
        $cat = Category::create(['code' => 'KAT-TST', 'name' => 'Elektronik']);
        $item = Item::create([
            'item_code' => 'BRG-202611-901',
            'barcode' => '8992026119001',
            'name' => 'HT Motorola CP1660',
            'category_id' => $cat->id,
            'item_type' => 'asset',
            'unit' => 'Unit',
            'stock' => 5,
            'min_stock' => 1,
            'created_by' => $user->id,
        ]);

        $doc = HandoverDocument::create([
            'document_no' => 'BAST-202611-901',
            'document_type' => 'bast',
            'document_date' => now()->subDays(5),
            'expected_return_date' => now()->subDays($daysAgo),
            'user_id' => $user->id,
            'first_party_name' => $user->name,
            'second_party_name' => 'Bripka Andi',
            'second_party_phone' => $phone,
            'status' => 'active',
        ]);

        HandoverItem::create([
            'handover_document_id' => $doc->id,
            'item_id' => $item->id,
            'quantity' => 2,
            'condition_status' => 'Baik',
        ]);

        return $doc;
    }

    public function test_whatsapp_bot_sends_due_bast_reminders_and_respects_daily_cooldown(): void
    {
        $doc = $this->createOverdueBast('081299887766', 3);

        Http::fake([
            'http://127.0.0.1:3001/send' => Http::response([
                'success' => true,
                'phone' => '6281299887766',
                'message_id' => 'WA-MSG-001',
                'message' => 'Pesan pengingat terkirim',
            ], 200),
        ]);

        $service = new WhatsappReminderService('http://127.0.0.1:3001', '', true);
        $firstRun = $service->sendDueReminders(true, false);

        $this->assertSame(1, $firstRun['sent']);
        $this->assertSame(0, $firstRun['failed']);

        $doc->refresh();
        $this->assertNotNull($doc->last_wa_reminder_at);
        $this->assertSame(1, (int) $doc->wa_reminder_count);
        $this->assertTrue($doc->was_reminded_today);

        // Kirim ulang di hari yang sama tanpa --force harus dilewati (anti-spam)
        $secondRun = $service->sendDueReminders(true, false);
        $this->assertSame(0, $secondRun['sent']);
        $this->assertSame(1, $secondRun['skipped']);

        Http::assertSentCount(1);
    }

    public function test_admin_can_check_wa_bot_status_and_trigger_bast_reminder_endpoint(): void
    {
        $admin = User::factory()->create([
            'username' => 'adm_' . uniqid(),
            'role' => 'admin',
        ]);
        $staff = User::factory()->create([
            'username' => 'stf_' . uniqid(),
            'role' => 'staff',
        ]);
        $doc = $this->createOverdueBast('081311223344', 1);

        Http::fake([
            'http://127.0.0.1:3001/status' => Http::response([
                'success' => true,
                'connected' => true,
                'status' => 'ready',
                'phone' => '6281100001111',
                'name' => 'Bot Gudang TOC',
            ], 200),
            'http://127.0.0.1:3001/send' => Http::response([
                'success' => true,
                'phone' => '6281311223344',
                'message_id' => 'WA-MSG-002',
                'message' => 'Terkirim',
            ], 200),
        ]);

        // Staff dilarang mengakses status pengaturan admin Bot WA
        $this->actingAs($staff)->getJson(route('wa-bot.status'))->assertStatus(403);

        // Admin mendapat status terhubung
        $this->actingAs($admin)->getJson(route('wa-bot.status'))
            ->assertStatus(200)
            ->assertJsonFragment(['connected' => true, 'phone' => '6281100001111']);

        // Tombol 1-klik kirim pengingat BAST spesifik
        $this->actingAs($admin)->postJson(route('handovers.remind-wa', $doc))
            ->assertStatus(200)
            ->assertJsonFragment(['success' => true, 'phone' => '6281311223344']);

        $doc->refresh();
        $this->assertSame(1, (int) $doc->wa_reminder_count);
    }

    public function test_artisan_bast_remind_wa_command_works(): void
    {
        $this->createOverdueBast('081200009999', 2);

        Http::fake([
            'http://127.0.0.1:3001/send' => Http::response([
                'success' => true,
                'phone' => '6281200009999',
                'message_id' => 'WA-MSG-CMD',
            ], 200),
        ]);

        $this->artisan('bast:remind-wa')
            ->expectsOutputToContain('1 terkirim')
            ->assertSuccessful();
    }

    public function test_overdue_bast_uses_anti_ban_tiered_schedule_and_active_hours(): void
    {
        $earlyOverdue = $this->createOverdueBast('081211112222', 2); // telat 2 hari -> jeda 4 jam
        $lateOverdue = HandoverDocument::create([
            'document_no' => 'BAST-202612-LATE',
            'document_type' => 'bast',
            'document_date' => now()->subDays(7),
            'expected_return_date' => now()->subDays(4), // telat 4 hari -> jeda 2 jam
            'user_id' => $earlyOverdue->user_id,
            'first_party_name' => $earlyOverdue->first_party_name,
            'second_party_name' => 'Briptu Telat Lama',
            'second_party_phone' => '081255556666',
            'status' => 'active',
        ]);
        $h1Doc = HandoverDocument::create([
            'document_no' => 'BAST-202612-H1',
            'document_type' => 'bast',
            'document_date' => now()->subDays(2),
            'expected_return_date' => now()->addDay(), // H-1 -> 1x sehari
            'user_id' => $earlyOverdue->user_id,
            'first_party_name' => $earlyOverdue->first_party_name,
            'second_party_name' => 'Briptu Besok',
            'second_party_phone' => '081233334444',
            'status' => 'active',
        ]);

        Http::fake([
            'http://127.0.0.1:3001/send' => Http::response([
                'success' => true,
                'phone' => '6281211112222',
                'message_id' => 'WA-MSG-ANTIBAN',
            ], 200),
        ]);

        $service = new WhatsappReminderService('http://127.0.0.1:3001', '', true);

        // Siklus 1 (10:00 WIB): ketiga dokumen terkirim
        $run1 = $service->sendDueReminders(true, false);
        $this->assertSame(3, $run1['sent']);

        // Simpan teks pesan pertama untuk memastikan rotasi kalimat berbeda di pengiriman berikutnya
        $firstMessage = $lateOverdue->buildWhatsappReminderMessage();

        // Siklus 2 (12:00 WIB / 2 jam kemudian): telat >= 3 hari terkirim lagi, telat 2 hari (butuh 4 jam) & H-1 (harian) dilewati
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 12, 0, 0, 'Asia/Jakarta'));
        $run2 = $service->sendDueReminders(true, false);
        $this->assertSame(1, $run2['sent']);
        $this->assertSame(2, $run2['skipped']);

        $lateOverdue->refresh();
        $this->assertSame(2, (int) $lateOverdue->wa_reminder_count);
        $this->assertNotSame($firstMessage, $lateOverdue->buildWhatsappReminderMessage());

        // Siklus 3 (14:05 WIB / 4 jam dari 10:00): telat 2 hari & telat 4 hari terkirim lagi, H-1 tetap dilewati
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 14, 5, 0, 'Asia/Jakarta'));
        $run3 = $service->sendDueReminders(true, false);
        $this->assertSame(2, $run3['sent']);
        $this->assertSame(1, $run3['skipped']);

        // Siklus 4 (22:30 WIB / jam istirahat): pengiriman otomatis ditunda penuh untuk mencegah blokir
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 22, 30, 0, 'Asia/Jakarta'));
        $runNight = $service->sendDueReminders(true, false);
        $this->assertSame(0, $runNight['sent']);
        $this->assertSame(3, $runNight['skipped']);

        // Tombol manual (force = true) tetap bisa mengirim kapan saja bila admin perlu
        $manualForce = $service->sendBastReminder($earlyOverdue->fresh(), true);
        $this->assertTrue($manualForce['success']);

        $earlyOverdue->refresh();
        $h1Doc->refresh();
        $this->assertSame(3, (int) $earlyOverdue->wa_reminder_count);
        $this->assertSame(1, (int) $h1Doc->wa_reminder_count);
    }
}
