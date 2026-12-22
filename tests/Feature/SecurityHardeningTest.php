<?php

namespace Tests\Feature;

use App\Models\AccessLog;
use App\Models\HandoverDocument;
use App\Models\HandoverItem;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::where('email', 'admin@logiscan.id')->firstOrFail();
        $user->update(['is_active' => false]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_profile_avatar_upload_ignores_client_supplied_php_extension(): void
    {
        $user = User::where('email', 'admin@logiscan.id')->firstOrFail();
        $user->update(['avatar' => null]);
        $this->actingAs($user);

        $fakePhp = $this->uploadNamedWithJpegContent('shell.pht');

        $this->put('/profile', [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'avatar' => $fakePhp,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertStringNotContainsString('.pht', $user->avatar);
        $this->assertMatchesRegularExpression('/\.(jpg|jpeg|png|webp)$/', $user->avatar);
    }

    public function test_item_photo_upload_ignores_client_supplied_php_extension(): void
    {
        $staff = User::where('email', 'rina@logiscan.id')->firstOrFail();
        $this->actingAs($staff);

        $fakePhp = $this->uploadNamedWithJpegContent('payload.pht');

        $this->post('/items', [
            'name' => 'Barang Upload Uji',
            'barcode' => '899202600001',
            'item_type' => 'asset',
            'unit' => 'Unit',
            'stock' => 1,
            'min_stock' => 0,
            'condition_status' => 'Baik',
            'photo' => $fakePhp,
        ])->assertSessionHasNoErrors();

        $item = Item::where('barcode', '899202600001')->firstOrFail();

        $this->assertNotNull($item->photo_path);
        $this->assertStringNotContainsString('.pht', $item->photo_path);
        $this->assertMatchesRegularExpression('/\.(jpg|jpeg|png|webp)$/', $item->photo_path);
    }

    public function test_bap_quantity_cannot_exceed_bast_quantity(): void
    {
        $admin = User::where('email', 'admin@logiscan.id')->firstOrFail();
        $item = Item::firstOrFail();
        $item->update(['stock' => 10]);

        $this->actingAs($admin);
        $bast = $this->createBast($item, 2);

        $this->post('/handovers', $this->bapPayload($bast, $item, 3))
            ->assertSessionHasErrors('items');

        $this->assertSame(
            0,
            HandoverDocument::where('document_type', 'bap')->where('related_bast_id', $bast->id)->count()
        );
        $this->assertSame(8, (int) $item->fresh()->stock);
        $this->assertSame('active', $bast->fresh()->status);
    }

    public function test_partial_bap_keeps_bast_active_until_remaining_quantity_is_returned(): void
    {
        $admin = User::where('email', 'admin@logiscan.id')->firstOrFail();
        $item = Item::firstOrFail();
        $item->update(['stock' => 10]);

        $this->actingAs($admin);
        $bast = $this->createBast($item, 3);

        // Pengembalian sebagian: BAST harus tetap aktif.
        $this->post('/handovers', $this->bapPayload($bast, $item, 2))->assertSessionHasNoErrors();
        $this->assertSame('active', $bast->fresh()->status);
        $this->assertSame(9, (int) $item->fresh()->stock);

        // Sisa hanya 1 unit: pengembalian 2 unit harus ditolak.
        $this->post('/handovers', $this->bapPayload($bast, $item, 2))->assertSessionHasErrors('items');
        $this->assertSame(
            1,
            HandoverDocument::where('document_type', 'bap')->where('related_bast_id', $bast->id)->count()
        );
        $this->assertSame(9, (int) $item->fresh()->stock);

        // Mengembalikan sisa 1 unit menutup BAST.
        $this->post('/handovers', $this->bapPayload($bast, $item, 1))->assertSessionHasNoErrors();
        $this->assertSame('returned', $bast->fresh()->status);
        $this->assertSame(10, (int) $item->fresh()->stock);
    }

    public function test_deleting_scan_movement_reverses_item_stock(): void
    {
        $admin = User::where('email', 'admin@logiscan.id')->firstOrFail();
        $item = Item::firstOrFail();
        $item->update(['stock' => 10]);

        $movement = StockMovement::create([
            'reference_no' => 'SCN-TEST-REV-001',
            'item_id' => $item->id,
            'user_id' => $admin->id,
            'movement_type' => 'out',
            'quantity' => 3,
            'stock_before' => 13,
            'stock_after' => 10,
            'source_destination' => 'Uji Reversal',
            'partner_name' => 'Penerima Uji',
            'scan_method' => 'manual',
            'scanned_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete('/reports/' . $movement->id)
            ->assertRedirect();

        $this->assertSame(13, (int) $item->fresh()->stock);
        $this->assertDatabaseMissing('stock_movements', ['id' => $movement->id]);
    }

    public function test_handover_movement_cannot_be_deleted_directly_from_reports(): void
    {
        $admin = User::where('email', 'admin@logiscan.id')->firstOrFail();
        $item = Item::firstOrFail();
        $item->update(['stock' => 10]);

        $this->actingAs($admin);
        $bast = $this->createBast($item, 1);

        $movement = StockMovement::where('handover_document_id', $bast->id)->firstOrFail();

        $this->delete('/reports/' . $movement->id)
            ->assertSessionHasErrors();

        $this->assertDatabaseHas('stock_movements', ['id' => $movement->id]);
        $this->assertSame(9, (int) $item->fresh()->stock);
    }

    public function test_forwarded_for_header_cannot_spoof_audit_log_ip(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '10.1.2.3'])
            ->withHeader('X-Forwarded-For', '203.0.113.9')
            ->post('/login', [
                'login' => 'admin@logiscan.id',
                'password' => 'definitely-wrong-password',
            ]);

        $log = AccessLog::where('event_type', 'failed_login')->latest('id')->firstOrFail();

        $this->assertSame('10.1.2.3', $log->ip_address);
    }

    public function test_upload_directories_deny_php_execution(): void
    {
        foreach (['public/uploads', 'public/uploads/items', 'public/uploads/avatars', 'public/uploads/handovers'] as $dir) {
            $htaccess = base_path($dir . '/.htaccess');

            $this->assertFileExists($htaccess, "Direktori {$dir} harus memiliki .htaccess penolak eksekusi PHP.");

            $contents = strtolower((string) file_get_contents($htaccess));

            $this->assertTrue(
                str_contains($contents, 'php') && (str_contains($contents, 'deny') || str_contains($contents, 'engine off')),
                "Aturan .htaccess di {$dir} harus memblokir eksekusi PHP."
            );
        }
    }

    public function test_security_headers_and_secure_cookies_are_applied_on_https(): void
    {
        $res = $this->withHeader('X-Forwarded-Proto', 'https')->get('/login');

        $res->assertStatus(200)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        $this->assertStringContainsString("frame-ancestors 'self'", (string) $res->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('camera=(self)', (string) $res->headers->get('Permissions-Policy'));

        foreach ($res->headers->getCookies() as $cookie) {
            $this->assertTrue($cookie->isSecure(), "Cookie {$cookie->getName()} harus memiliki flag Secure di HTTPS.");
        }

        // Redirect 301 otomatis dari HTTP publik (Cloudflare) ke HTTPS saat APP_URL memakai https://
        config(['app.url' => 'https://logistiktoc.com']);
        $httpRes = $this->withHeader('X-Forwarded-Proto', 'http')->get('http://logistiktoc.com/login');
        $httpRes->assertStatus(301)
            ->assertRedirect('https://logistiktoc.com/login');
    }

    private function uploadNamedWithJpegContent(string $clientName): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'logiscan_upload_');
        copy(public_path('images/logo-toc.jpg'), $path);

        // UploadedFile asli (bukan fake) agar MIME dibaca dari isi file,
        // meniru polyglot JPEG+PHP yang dinamai .php oleh penyerang.
        return new UploadedFile($path, $clientName, 'image/jpeg', null, true);
    }

    private function createBast(Item $item, int $quantity): HandoverDocument
    {
        $receiver = 'Penerima BAST Keamanan ' . uniqid();

        $this->post('/handovers', [
            'document_type' => 'bast',
            'loan_type' => 'pinjam_pakai',
            'item_status_target' => 'sedang_dipinjam',
            'document_date' => now()->toDateString(),
            'expected_return_date' => now()->addDays(7)->toDateString(),
            'reference_letter_no' => 'SPRIN/SEC-' . uniqid() . '/XII/2026',
            'first_party_name' => 'Admin Gudang',
            'second_party_name' => $receiver,
            'sync_stock' => 1,
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'condition_status' => 'Baik',
                    'availability_status' => 'sedang_dipinjam',
                ],
            ],
        ])->assertRedirect();

        return HandoverDocument::where('document_type', 'bast')
            ->where('second_party_name', $receiver)
            ->latest('id')
            ->firstOrFail();
    }

    private function bapPayload(HandoverDocument $bast, Item $item, int $quantity): array
    {
        return [
            'document_type' => 'bap',
            'related_bast_id' => $bast->id,
            'document_date' => now()->toDateString(),
            'first_party_name' => $bast->second_party_name,
            'second_party_name' => 'Admin Gudang',
            'sync_stock' => 1,
            'items' => [
                [
                    'item_id' => $item->id,
                    'quantity' => $quantity,
                    'condition_status' => 'Baik',
                    'availability_status' => 'sedia',
                ],
            ],
        ];
    }
}
