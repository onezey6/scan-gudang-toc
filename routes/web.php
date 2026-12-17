<?php

use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\WhatsappBotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/manifest.json', function () {
    $manifest = json_decode(file_get_contents(public_path('manifest.json')), true);
    return response()->json($manifest, 200, [
        'Content-Type' => 'application/manifest+json; charset=utf-8',
    ]);
});

// Webhook Telegram (Publik / Tanpa Auth Middleware)
Route::post('/api/telegram/webhook', [TelegramWebhookController::class, 'handle'])->name('telegram.webhook');

// Guest / Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Lupa Password Routes (via Email / No HP)
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetCode'])->name('password.email');
    Route::post('/forgot-password/resend', [ForgotPasswordController::class, 'resendCode'])->name('password.resend');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Logistics Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Global Instant Search
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/global-search', [DashboardController::class, 'globalSearch'])->name('global.search');

    // 1 & 6. Master Barang & Mode Pembuat Barcode (beserta pencatatan user pembuat)
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    Route::get('/items/generate-code', [ItemController::class, 'generateCode'])->name('items.generate-code');
    Route::get('/barcode-studio', [ItemController::class, 'barcodeStudio'])->name('items.barcode-studio');
    Route::get('/items/barcode-studio', [ItemController::class, 'barcodeStudio']);
    Route::get('/items/{item}/stock-card', [ItemController::class, 'stockCard'])->name('items.stock-card');
    Route::get('/items/{item}/activity', [ItemController::class, 'activity'])->name('items.activity');
    Route::post('/categories', [ItemController::class, 'storeCategory'])->name('categories.store');

    // 2 & 6. Terminal Scan Barcode Masuk & Keluar ke Database Penyimpanan (beserta user petugas scan)
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::get('/scan/lookup', [ScanController::class, 'lookup'])->name('scan.lookup');
    Route::post('/scan/process', [ScanController::class, 'process'])->name('scan.process');

    // 3. Laporan Barang Keluar & Masuk melalui Scan Barcode
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
    Route::delete('/reports/{movement}', [ReportController::class, 'destroy'])->name('reports.destroy');

    // 8. Berita Acara Serah Terima (BAST) & Berita Acara Pengembalian (BAP)
    Route::get('/handovers', [HandoverController::class, 'index'])->name('handovers.index');
    Route::get('/handovers/create', [HandoverController::class, 'create'])->name('handovers.create');
    Route::post('/handovers', [HandoverController::class, 'store'])->name('handovers.store');
    Route::get('/handovers/{handover}', [HandoverController::class, 'show'])->name('handovers.show');
    Route::delete('/handovers/{handover}', [HandoverController::class, 'destroy'])->name('handovers.destroy');
    Route::get('/handovers/{handover}/print', [HandoverController::class, 'print'])->name('handovers.print');
    Route::get('/handovers/{handover}/print-labels', [HandoverController::class, 'printLabels'])->name('handovers.print-labels');
    Route::post('/handovers/{handover}/photos', [HandoverController::class, 'uploadPhotos'])->name('handovers.photos.store');
    Route::delete('/handovers/{handover}/photos/{photo}', [HandoverController::class, 'destroyPhoto'])
        ->scopeBindings()
        ->name('handovers.photos.destroy');

    // Menu Sampah (Recycle Bin / Kotak Sampah)
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/trash/handovers/{id}/restore', [TrashController::class, 'restoreHandover'])->name('trash.handovers.restore');
    Route::delete('/trash/handovers/{id}/force', [TrashController::class, 'forceDeleteHandover'])->name('trash.handovers.force-delete');
    Route::post('/trash/items/{id}/restore', [TrashController::class, 'restoreItem'])->name('trash.items.restore');
    Route::delete('/trash/items/{id}/force', [TrashController::class, 'forceDeleteItem'])->name('trash.items.force-delete');
    Route::post('/trash/restore-all', [TrashController::class, 'restoreAll'])->name('trash.restore-all');
    Route::delete('/trash/empty', [TrashController::class, 'emptyTrash'])->name('trash.empty');

    // 7. History Akses Keluar-Masuk Web (Audit Log)
    Route::get('/access-logs', [AccessLogController::class, 'index'])->name('access-logs.index');
    Route::post('/access-logs/location', [AccessLogController::class, 'recordLocation'])->name('access-logs.location');

    // 5. Pengaturan Profil & Manajemen Akun Petugas
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/users', [ProfileController::class, 'storeUser'])->name('profile.users.store');
    Route::put('/profile/users/{targetUser}', [ProfileController::class, 'updateUser'])->name('profile.users.update');
    Route::patch('/profile/users/{targetUser}/toggle', [ProfileController::class, 'toggleUser'])->name('profile.users.toggle');
    Route::delete('/profile/users/{targetUser}', [ProfileController::class, 'destroyUser'])->name('profile.users.destroy');

    // Pencadangan Database (Admin Only)
    Route::get('/settings/backup-database', [BackupController::class, 'download'])->name('settings.backup-db');

    // Pengujian Koneksi Telegram Bot
    Route::post('/telegram/test', [TelegramWebhookController::class, 'sendTest'])->name('telegram.test');

    // Bot WhatsApp Khusus Pengingat BAST (1-Arah)
    Route::get('/whatsapp-bot/status', [WhatsappBotController::class, 'status'])->name('wa-bot.status');
    Route::post('/whatsapp-bot/test', [WhatsappBotController::class, 'sendTest'])->name('wa-bot.test');
    Route::post('/whatsapp-bot/run-reminders', [WhatsappBotController::class, 'runDueReminders'])->name('wa-bot.run-reminders');
    Route::post('/whatsapp-bot/logout', [WhatsappBotController::class, 'logout'])->name('wa-bot.logout');
    Route::post('/handovers/{handover}/remind-wa', [WhatsappBotController::class, 'remindDocument'])->name('handovers.remind-wa');
});
