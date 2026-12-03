<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'creator', 'updater'])
            ->withCount('stockMovements');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('storage_location', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($itemType = $request->input('item_type')) {
            $query->where('item_type', $itemType);
        }

        if ($createdBy = $request->input('created_by')) {
            $query->where('created_by', $createdBy);
        }

        if ($availabilityStatus = $request->input('availability_status')) {
            if (array_key_exists($availabilityStatus, Item::availabilityOptions())) {
                $query->where('availability_status', $availabilityStatus);
            }
        }

        if ($request->input('stock_status') === 'low') {
            $query->whereColumn('stock', '<=', 'min_stock');
        }

        $items = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $nextItemCode = CodeGeneratorService::nextItemCode();
        $nextBarcode = CodeGeneratorService::nextBarcodeValue();

        return view('items.index', compact(
            'items',
            'categories',
            'users',
            'nextItemCode',
            'nextBarcode'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_code' => ['nullable', 'string', 'max:50', 'unique:items,item_code'],
            'barcode' => ['nullable', 'string', 'max:100', 'unique:items,barcode'],
            'name' => ['required', 'string', 'max:200'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'item_type' => ['required', 'in:consumable,asset'],
            'brand' => ['nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'storage_location' => ['nullable', 'string', 'max:120'],
            'condition_status' => ['required', 'string', 'max:50'],
            'availability_status' => ['nullable', 'in:sedia,sedang_keluar,sedang_dipakai,sedang_dipinjam'],
            'description' => ['nullable', 'string'],
        ], [
            'item_code.unique' => 'Kode Barang tersebut sudah digunakan di sistem (atau berada di Kotak Sampah).',
            'barcode.unique' => 'Kode Barcode tersebut sudah digunakan di sistem (atau berada di Kotak Sampah).',
            'name.required' => 'Nama barang wajib diisi.',
            'unit.required' => 'Satuan barang wajib diisi.',
            'stock.required' => 'Jumlah stok awal wajib diisi.',
            'min_stock.required' => 'Batas minimum stok aman wajib diisi.',
            'condition_status.required' => 'Kondisi barang wajib dipilih.',
        ]);

        $user = Auth::user();
        $photoPath = $this->handlePhotoUpload($request);

        $item = DB::transaction(function () use ($validated, $user, $photoPath) {
            $itemCode = !empty($validated['item_code'])
                ? strtoupper(trim($validated['item_code']))
                : CodeGeneratorService::nextItemCode();

            $barcode = !empty($validated['barcode'])
                ? trim($validated['barcode'])
                : CodeGeneratorService::nextBarcodeValue();

            $initialStock = (int) $validated['stock'];

            $newItem = Item::create([
                'item_code' => $itemCode,
                'barcode' => $barcode,
                'name' => $validated['name'],
                'photo_path' => $photoPath,
                'category_id' => $validated['category_id'] ?? null,
                'item_type' => $validated['item_type'],
                'brand' => $validated['brand'] ?? null,
                'unit' => $validated['unit'],
                'stock' => $initialStock,
                'min_stock' => (int) $validated['min_stock'],
                'storage_location' => $validated['storage_location'] ?? 'Gudang Utama',
                'condition_status' => $validated['condition_status'],
                'availability_status' => $validated['availability_status'] ?? Item::STATUS_SEDIA,
                'description' => $validated['description'] ?? null,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            if ($initialStock > 0) {
                StockMovement::create([
                    'reference_no' => CodeGeneratorService::nextScanReference('in'),
                    'item_id' => $newItem->id,
                    'user_id' => $user->id,
                    'movement_type' => 'in',
                    'quantity' => $initialStock,
                    'stock_before' => 0,
                    'stock_after' => $initialStock,
                    'source_destination' => 'Stok Awal Pendaftaran Barang Baru',
                    'partner_name' => $user->name,
                    'scan_method' => 'manual',
                    'notes' => "Stok awal ditambahkan oleh {$user->name} saat pembuatan barcode barang",
                    'scanned_at' => now(),
                ]);
            }

            AccessLog::record(
                'activity',
                "Menambahkan barang baru & membuat barcode: {$newItem->name} (Barcode: {$newItem->barcode}, Stok Awal: {$initialStock} {$newItem->unit})",
                $user
            );

            return $newItem;
        });

        return redirect()->route('items.index')
            ->with('success', "Barang \"{$item->name}\" berhasil ditambahkan dengan Barcode {$item->barcode} oleh {$user->name}.");
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'item_code' => ['required', 'string', 'max:50', Rule::unique('items', 'item_code')->ignore($item->id)],
            'barcode' => ['required', 'string', 'max:100', Rule::unique('items', 'barcode')->ignore($item->id)],
            'name' => ['required', 'string', 'max:200'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'item_type' => ['required', 'in:consumable,asset'],
            'brand' => ['nullable', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'min_stock' => ['required', 'integer', 'min:0'],
            'storage_location' => ['nullable', 'string', 'max:120'],
            'condition_status' => ['required', 'string', 'max:50'],
            'availability_status' => ['nullable', 'in:sedia,sedang_keluar,sedang_dipakai,sedang_dipinjam'],
            'description' => ['nullable', 'string'],
        ], [
            'item_code.unique' => 'Kode Barang tersebut sudah digunakan di sistem (atau berada di Kotak Sampah).',
            'barcode.unique' => 'Kode Barcode tersebut sudah digunakan di sistem (atau berada di Kotak Sampah).',
            'name.required' => 'Nama barang wajib diisi.',
            'unit.required' => 'Satuan barang wajib diisi.',
            'min_stock.required' => 'Batas minimum stok aman wajib diisi.',
            'condition_status.required' => 'Kondisi barang wajib dipilih.',
        ]);

        $user = Auth::user();
        $photoPath = $item->photo_path;

        if ($request->hasFile('photo')) {
            $this->deletePhotoFile($item->photo_path);
            $photoPath = $this->handlePhotoUpload($request);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhotoFile($item->photo_path);
            $photoPath = null;
        }

        $item->update([
            'item_code' => strtoupper(trim($validated['item_code'])),
            'barcode' => trim($validated['barcode']),
            'name' => $validated['name'],
            'photo_path' => $photoPath,
            'category_id' => $validated['category_id'] ?? null,
            'item_type' => $validated['item_type'],
            'brand' => $validated['brand'] ?? null,
            'unit' => $validated['unit'],
            'min_stock' => (int) $validated['min_stock'],
            'storage_location' => $validated['storage_location'] ?? 'Gudang Utama',
            'condition_status' => $validated['condition_status'],
            'availability_status' => $validated['availability_status'] ?? $item->availability_status ?? Item::STATUS_SEDIA,
            'description' => $validated['description'] ?? null,
            'updated_by' => $user->id,
        ]);

        AccessLog::record(
            'activity',
            "Memperbarui data barang & barcode: {$item->name} (Barcode: {$item->barcode})",
            $user,
            $request
        );

        return redirect()->route('items.index')
            ->with('success', "Data barang \"{$item->name}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, Item $item)
    {
        $user = Auth::user();
        abort_unless($user && $user->isAdmin(), 403, 'Hanya Admin yang dapat menghapus data barang.');
        $itemName = $item->name;
        $itemBarcode = $item->barcode;

        $item->delete();

        AccessLog::record(
            'activity',
            "Memindahkan barang ke Sampah: {$itemName} (Barcode: {$itemBarcode})",
            $user,
            $request
        );

        return redirect()->route('items.index')
            ->with('success', "Barang \"{$itemName}\" telah dipindahkan ke Sampah. Anda dapat memulihkannya kapan saja di Menu Sampah.");
    }

    public function generateCode()
    {
        return response()->json([
            'item_code' => CodeGeneratorService::nextItemCode(),
            'barcode' => CodeGeneratorService::nextBarcodeValue(),
        ]);
    }

    public function barcodeStudio(Request $request)
    {
        $items = Item::with(['category', 'creator'])
            ->orderByDesc('id')
            ->get();

        $categories = Category::orderBy('name')->get();
        $selectedId = $request->input('item_id');
        $nextItemCode = CodeGeneratorService::nextItemCode();
        $nextBarcode = CodeGeneratorService::nextBarcodeValue();

        return view('items.barcode-studio', compact(
            'items',
            'categories',
            'selectedId',
            'nextItemCode',
            'nextBarcode'
        ));
    }

    public function stockCard(Item $item)
    {
        $item->load(['category', 'creator']);

        $movements = $item->stockMovements()
            ->with(['user', 'handoverDocument'])
            ->orderBy('scanned_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $totalIn = (int) $item->stockMovements()->where('movement_type', 'in')->sum('quantity');
        $totalOut = (int) $item->stockMovements()->where('movement_type', 'out')->sum('quantity');

        return view('items.stock_card', compact('item', 'movements', 'totalIn', 'totalOut'));
    }

    /**
     * Halaman riwayat aktivitas lengkap per barang (timeline).
     * (Saran #8 ZettBOT Review)
     */
    public function activity(Item $item)
    {
        $item->load(['category', 'creator']);

        // Kumpulkan semua event terkait barang ini
        $events = collect();

        // 1. Stock Movements (scan masuk/keluar)
        $movements = $item->stockMovements()
            ->with(['user', 'handoverDocument'])
            ->orderBy('scanned_at', 'desc')
            ->get();

        foreach ($movements as $mv) {
            $events->push([
                'date' => $mv->scanned_at,
                'type' => $mv->movement_type === 'in' ? 'scan_masuk' : 'scan_keluar',
                'icon' => $mv->movement_type === 'in' ? '📥' : '📤',
                'color' => $mv->movement_type === 'in' ? 'emerald' : 'amber',
                'title' => $mv->movement_type === 'in' ? 'Scan Masuk Gudang' : 'Scan Keluar Gudang',
                'detail' => "Qty: {$mv->quantity} {$item->unit}" . ($mv->notes ? " — {$mv->notes}" : ''),
                'user' => $mv->user?->name ?? 'Sistem',
                'link' => null,
            ]);
        }

        // 2. Handover Documents (BAST/BAP) yang melibatkan barang ini
        $handoverItems = \App\Models\HandoverItem::where('item_id', $item->id)
            ->with(['handoverDocument.user'])
            ->get();

        foreach ($handoverItems as $hi) {
            $doc = $hi->handoverDocument;
            if (!$doc) continue;

            $isBast = $doc->document_type === 'bast';
            $events->push([
                'date' => $doc->document_date,
                'type' => $isBast ? 'bast' : 'bap',
                'icon' => $isBast ? '📋' : '✅',
                'color' => $isBast ? 'blue' : 'purple',
                'title' => $isBast
                    ? "BAST — Diserahkan ke {$doc->second_party_name}"
                    : "BAP — Dikembalikan oleh {$doc->second_party_name}",
                'detail' => "{$doc->document_no} • Qty: {$hi->quantity} {$hi->unit}" .
                    ($doc->expected_return_date ? " • Batas: {$doc->expected_return_date->format('d/m/Y')}" : ''),
                'user' => $doc->user?->name ?? 'Admin',
                'link' => route('handovers.show', $doc),
            ]);
        }

        // 3. WA Reminder events (dari handover_documents yang punya last_wa_reminder_at)
        $reminderDocs = \App\Models\HandoverDocument::where('document_type', 'bast')
            ->whereNotNull('last_wa_reminder_at')
            ->whereHas('items', fn($q) => $q->where('item_id', $item->id))
            ->get();

        foreach ($reminderDocs as $rDoc) {
            $events->push([
                'date' => $rDoc->last_wa_reminder_at,
                'type' => 'wa_reminder',
                'icon' => '🤖',
                'color' => 'cyan',
                'title' => "WA Reminder dikirim ke {$rDoc->second_party_name}",
                'detail' => "{$rDoc->document_no} • Status: {$rDoc->last_wa_reminder_status} • Kirim ke-{$rDoc->wa_reminder_count}",
                'user' => 'Bot WA',
                'link' => route('handovers.show', $rDoc),
            ]);
        }

        // 4. Item created event
        $events->push([
            'date' => $item->created_at,
            'type' => 'created',
            'icon' => '🆕',
            'color' => 'slate',
            'title' => 'Barang didaftarkan ke sistem',
            'detail' => "Kode: {$item->item_code} • Barcode: {$item->barcode} • Stok awal: {$item->stock} {$item->unit}",
            'user' => $item->creator?->name ?? 'Admin',
            'link' => null,
        ]);

        // Sort by date descending
        $events = $events->sortByDesc('date')->values();

        return view('items.activity', compact('item', 'events'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:categories,code'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
        ]);

        $category = Category::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    private function handlePhotoUpload(Request $request): ?string
    {
        if (!$request->hasFile('photo') || !$request->file('photo')->isValid()) {
            return null;
        }

        $uploadDir = public_path('uploads/items');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $file = $request->file('photo');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'item_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $filename);

        return 'uploads/items/' . $filename;
    }

    private function deletePhotoFile(?string $photoPath): void
    {
        if (empty($photoPath) || !str_starts_with($photoPath, 'uploads/items/')) {
            return;
        }

        $fullPath = public_path($photoPath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
