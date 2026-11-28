<?php

namespace App\Http\Controllers;

use App\Models\AccessLog;
use App\Models\Category;
use App\Models\HandoverDocument;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $totalInAllTime = (int) StockMovement::where('movement_type', 'in')->sum('quantity');
        $totalOutAllTime = (int) StockMovement::where('movement_type', 'out')->sum('quantity');

        $overdueHandovers = HandoverDocument::where('document_type', 'bast')
            ->where('status', 'active')
            ->whereNotNull('expected_return_date')
            ->where('expected_return_date', '<', $today)
            ->with(['items.item', 'user'])
            ->orderBy('expected_return_date', 'asc')
            ->get();

        $totalItems = Item::count();
        $conditionRusakRingan = Item::where('condition_status', 'like', '%Rusak Ringan%')->count();
        $conditionRusakBerat = Item::where('condition_status', 'like', '%Rusak Berat%')->count();
        $conditionBaik = max(0, $totalItems - $conditionRusakRingan - $conditionRusakBerat);

        $totalBastCount = HandoverDocument::where('document_type', 'bast')->count();
        $returnedBastCount = HandoverDocument::where('document_type', 'bast')->where('status', 'returned')->count();
        $bastReturnRate = $totalBastCount > 0
            ? (int) round(($returnedBastCount / $totalBastCount) * 100)
            : 100;

        $stats = [
            'total_items' => $totalItems,
            'total_stock' => (int) Item::sum('stock'),
            'low_stock_count' => Item::whereColumn('stock', '<=', 'min_stock')->count(),
            'overdue_count' => $overdueHandovers->count(),
            'today_in_count' => StockMovement::whereDate('scanned_at', $today)->where('movement_type', 'in')->count(),
            'today_in_qty' => (int) StockMovement::whereDate('scanned_at', $today)->where('movement_type', 'in')->sum('quantity'),
            'today_out_count' => StockMovement::whereDate('scanned_at', $today)->where('movement_type', 'out')->count(),
            'today_out_qty' => (int) StockMovement::whereDate('scanned_at', $today)->where('movement_type', 'out')->sum('quantity'),
            'active_bast_count' => HandoverDocument::where('document_type', 'bast')->where('status', 'active')->count(),
            'returned_bast_count' => $returnedBastCount,
            'total_bast_count' => $totalBastCount,
            'bast_return_rate' => $bastReturnRate,
            'total_bap_count' => HandoverDocument::where('document_type', 'bap')->count(),
            'today_access_count' => AccessLog::whereDate('accessed_at', $today)->whereIn('event_type', ['login', 'logout'])->count(),
            'total_in_all' => $totalInAllTime,
            'total_out_all' => $totalOutAllTime,
            'status_sedia' => Item::where('availability_status', Item::STATUS_SEDIA)->count(),
            'status_sedang_keluar' => Item::where('availability_status', Item::STATUS_SEDANG_KELUAR)->count(),
            'status_sedang_dipakai' => Item::where('availability_status', Item::STATUS_SEDANG_DIPAKAI)->count(),
            'status_sedang_dipinjam' => Item::where('availability_status', Item::STATUS_SEDANG_DIPINJAM)->count(),
            'condition_baik' => $conditionBaik,
            'condition_rusak_ringan' => $conditionRusakRingan,
            'condition_rusak_berat' => $conditionRusakBerat,
        ];

        $categoryStats = Category::withCount('items')
            ->withSum('items', 'stock')
            ->orderByDesc('items_sum_stock')
            ->get();

        $recentMovements = StockMovement::with(['item.category', 'user'])
            ->latest('scanned_at')
            ->limit(8)
            ->get();

        $lowStockItems = Item::with(['category', 'creator'])
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(6)
            ->get();

        $recentItems = Item::with(['category', 'creator'])
            ->latest()
            ->limit(5)
            ->get();

        $recentAccessLogs = AccessLog::with('user')
            ->latest('accessed_at')
            ->limit(6)
            ->get();

        $statusItems = Item::with(['category', 'creator'])
            ->orderBy('name')
            ->get();

        // Tren 7 Hari Terakhir (untuk Aero Glass Dual Bar Chart)
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $trend7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();
            $trend7Days[] = [
                'lbl' => $i === 0 ? 'Hari Ini' : $dayNames[$date->dayOfWeek],
                'inVal' => (int) StockMovement::whereDate('scanned_at', $dateStr)->where('movement_type', 'in')->sum('quantity'),
                'outVal' => (int) StockMovement::whereDate('scanned_at', $dateStr)->where('movement_type', 'out')->sum('quantity'),
            ];
        }

        // Tren 30 Hari Terakhir (6 periode @ 5 hari)
        $trend30Days = [];
        for ($b = 5; $b >= 0; $b--) {
            $end = now()->subDays($b * 5)->endOfDay();
            $start = now()->subDays(($b * 5) + 4)->startOfDay();
            $trend30Days[] = [
                'lbl' => $b === 0 ? '5 Hr Akhir' : $start->format('d/m'),
                'inVal' => (int) StockMovement::whereBetween('scanned_at', [$start, $end])->where('movement_type', 'in')->sum('quantity'),
                'outVal' => (int) StockMovement::whereBetween('scanned_at', [$start, $end])->where('movement_type', 'out')->sum('quantity'),
            ];
        }

        // Denah Rak Gudang Interaktif (dikelompokkan berdasarkan storage_location asli)
        $rackGroups = $statusItems
            ->groupBy(fn ($item) => trim((string) ($item->storage_location ?: 'Gudang Utama')))
            ->map(function ($group, $locName) {
                $first = $group->first();
                $hasLow = $group->contains(fn ($it) => $it->isLowStock());
                $hasOut = $group->contains(fn ($it) => ($it->availability_status ?? Item::STATUS_SEDIA) !== Item::STATUS_SEDIA);

                return [
                    'location' => $locName,
                    'items_count' => $group->count(),
                    'total_stock' => (int) $group->sum('stock'),
                    'level' => $hasLow ? 'crit' : ($hasOut ? 'warn' : 'ok'),
                    'primary_id' => $first->id,
                    'primary_name' => $first->name,
                    'primary_barcode' => $first->barcode,
                    'primary_brand' => $first->brand ?: '-',
                    'primary_unit' => $first->unit ?: 'Unit',
                    'primary_status' => $first->availability_label,
                    'scan_url' => route('scan.index', ['barcode' => $first->barcode]),
                    'stock_card_url' => route('items.stock-card', $first),
                ];
            })
            ->values()
            ->take(8);

        return view('dashboard.index', compact(
            'stats',
            'categoryStats',
            'recentMovements',
            'lowStockItems',
            'recentItems',
            'recentAccessLogs',
            'statusItems',
            'overdueHandovers',
            'trend7Days',
            'trend30Days',
            'rackGroups'
        ));
    }

    public function globalSearch(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        if ($q === '') {
            return response()->json(['results' => []]);
        }

        $results = [];

        $items = Item::where(function ($query) use ($q) {
            $query->where('name', 'like', "%{$q}%")
                ->orWhere('barcode', 'like', "%{$q}%")
                ->orWhere('item_code', 'like', "%{$q}%")
                ->orWhere('brand', 'like', "%{$q}%")
                ->orWhere('storage_location', 'like', "%{$q}%");
        })->limit(6)->get();

        foreach ($items as $item) {
            $results[] = [
                'type' => 'BARANG',
                'title' => $item->name,
                'subtitle' => "Barcode: {$item->barcode} • Lokasi: " . ($item->storage_location ?: 'Gudang') . " • Stok: {$item->stock} {$item->unit}",
                'badge' => $item->availability_label,
                'url' => route('items.index', ['search' => $item->barcode]),
            ];
        }

        $handovers = HandoverDocument::where(function ($query) use ($q) {
            $query->where('document_no', 'like', "%{$q}%")
                ->orWhere('second_party_name', 'like', "%{$q}%")
                ->orWhere('first_party_name', 'like', "%{$q}%")
                ->orWhere('purpose', 'like', "%{$q}%");
        })->latest()->limit(4)->get();

        foreach ($handovers as $doc) {
            $badge = $doc->is_overdue
                ? "Telat {$doc->days_overdue} Hr"
                : ($doc->status === 'returned' ? 'Kembali' : strtoupper($doc->document_type));
            $results[] = [
                'type' => strtoupper($doc->document_type),
                'title' => "{$doc->document_no} — {$doc->second_party_name}",
                'subtitle' => ($doc->purpose ?: 'Berita Acara Logistik') . ' • ' . ($doc->document_date?->format('d/m/Y') ?? '-'),
                'badge' => $badge,
                'url' => route('handovers.show', $doc),
            ];
        }

        return response()->json(['results' => $results]);
    }
}
