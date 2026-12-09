<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\HandoverDocument;
use App\Models\HandoverItem;
use App\Models\Item;
use App\Models\User;
use App\Services\WhatsappReminderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsappBotTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_overdue_bast_repeats_every_five_minutes_while_non_overdue_remains_daily(): void
    {
        $overdueDoc = $this->createOverdueBast('081211112222', 2);

        $h1Doc = HandoverDocument::create([
            'document_no' => 'BAST-202612-H1',
            'document_type' => 'bast',
            'document_date' => now()->subDays(2),
            'expected_return_date' => now()->addDay(),
            'user_id' => $overdueDoc->user_id,
            'first_party_name' => $overdueDoc->first_party_name,
            'second_party_name' => 'Briptu Besok',
            'second_party_phone' => '081233334444',
            'status' => 'active',
        ]);

        Http::fake([
            'http://127.0.0.1:3001/send' => Http::response([
                'success' => true,
                'phone' => '6281211112222',
                'message_id' => 'WA-MSG-5M',
            ], 200),
        ]);

        $service = new WhatsappReminderService('http://127.0.0.1:3001', '', true);

        // Siklus 1 (0 menit): kedua dokumen terkirim
        $run1 = $service->sendDueReminders(true, false);
        $this->assertSame(2, $run1['sent']);

        // Siklus 2 (2 menit kemudian): keduanya masih dalam masa jeda (overdue < 5 menit, H-1 harian)
        $overdueDoc->update(['last_wa_reminder_at' => now()->subMinutes(2)]);
        $h1Doc->update(['last_wa_reminder_at' => now()->subMinutes(2)]);
        $run2 = $service->sendDueReminders(true, false);
        $this->assertSame(0, $run2['sent']);
        $this->assertSame(2, $run2['skipped']);

        // Siklus 3 (5 menit kemudian): BAST terlambat terkirim lagi otomatis, H-1 tetap dilewati
        $overdueDoc->update(['last_wa_reminder_at' => now()->subMinutes(5)]);
        $h1Doc->update(['last_wa_reminder_at' => now()->subMinutes(10)]);
        $run3 = $service->sendDueReminders(true, false);
        $this->assertSame(1, $run3['sent']);
        $this->assertSame(1, $run3['skipped']);

        $overdueDoc->refresh();
        $h1Doc->refresh();
        $this->assertSame(2, (int) $overdueDoc->wa_reminder_count);
        $this->assertSame(1, (int) $h1Doc->wa_reminder_count);
    }
}
