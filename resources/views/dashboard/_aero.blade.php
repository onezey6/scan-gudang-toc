@php
    $totalSku = max(1, (int) $stats['total_items']);
    $sediaPct = (int) round(($stats['status_sedia'] / $totalSku) * 100);
    $dipinjamPct = (int) round(($stats['status_sedang_dipinjam'] / $totalSku) * 100);
    $keluarPct = (int) round(($stats['status_sedang_keluar'] / $totalSku) * 100);
    $dipakaiPct = max(0, 100 - $sediaPct - $dipinjamPct - $keluarPct);

    // SVG Donut circumference (r=54 => C = 339.29)
    $circ = 339.29;
    $segSedia = round(($sediaPct / 100) * $circ, 1);
    $segDipinjam = round(($dipinjamPct / 100) * $circ, 1);
    $segKeluar = round(($keluarPct / 100) * $circ, 1);
    $segDipakai = round(($dipakaiPct / 100) * $circ, 1);

    $baikPct = $stats['total_items'] > 0 ? (int) round(($stats['condition_baik'] / $totalSku) * 100) : 100;
    $rusakRinganPct = $stats['total_items'] > 0 ? (int) round(($stats['condition_rusak_ringan'] / $totalSku) * 100) : 0;
    $rusakBeratPct = $stats['total_items'] > 0 ? max(0, 100 - $baikPct - $rusakRinganPct) : 0;

    $maxCatStock = max(1, (int) ($categoryStats->max('items_sum_stock') ?? 1));
    $firstRack = $rackGroups->first();
@endphp

<!-- =========================================================================
     AERO GLASS COCKPIT PRO — EXECUTIVE INFORMATION DASHBOARD (REAL DB DATA)
========================================================================= -->
<div class="aero-only space-y-5">
    <!-- Executive Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 flex-wrap mb-1.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/40">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                    <span>LIVE TELEMETRY • LOGISTIK.TOC</span>
                </span>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-mono-code font-bold bg-sky-500/20 text-sky-300 border border-sky-400/35">
                    {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : (auth()->user()->isAdmin() ? 'Admin Logistik' : 'Petugas / Staff') }}
                </span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Dashboard Informasi &amp; Kendali Logistik
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 mt-0.5">
                Selamat bertugas, <strong class="text-white">{{ auth()->user()->name }}</strong> — pantauan kondisi gudang, arus barang, peringatan kritis, dan aktivitas piket secara <em>real-time</em>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('reports.index') }}"
               class="px-3.5 py-2.5 rounded-2xl border border-white/20 bg-white/10 hover:bg-white/15 text-xs font-bold text-white transition-all">
                Laporan &amp; Export
            </a>
            <a href="{{ route('handovers.create', ['type' => 'bast']) }}"
               class="px-3.5 py-2.5 rounded-2xl border border-white/20 bg-white/10 hover:bg-white/15 text-xs font-bold text-white transition-all">
                + Buat BAST / BAP
            </a>
            <a href="{{ route('scan.index', ['mode' => 'in']) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-gradient-to-r from-sky-400 to-emerald-400 text-[#031521] font-extrabold text-xs sm:text-sm shadow-lg shadow-sky-500/30 hover:brightness-110 transition-all">
                <svg class="w-4 h-4 text-[#031521]" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2m10 0h2a1 1 0 011 1v2m0 10v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M7 12h10"/>
                </svg>
                <span>Scan Barcode</span>
            </a>
        </div>
    </div>

    <!-- ROW 1: 4 HIGH-SIGNAL EXECUTIVE KPI CARDS -->
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border p-4 sm:p-5 card-elevated">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Total Stok Gudang</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/35">
                    {{ number_format($categoryStats->count()) }} Kategori
                </span>
            </div>
            <div class="mt-2.5 text-2xl sm:text-4xl font-extrabold text-white leading-none">
                {{ number_format($stats['total_stock']) }}
                <span class="text-xs sm:text-sm font-medium text-slate-300">Unit</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-xs text-slate-300">
                <span>Master SKU</span>
                <strong class="font-mono-code text-white">{{ number_format($stats['total_items']) }} SKU</strong>
            </div>
        </div>

        <div class="bg-white rounded-2xl border p-4 sm:p-5 card-elevated">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">Arus Masuk Hari Ini</span>
                <span class="font-mono-code text-[11px] font-bold text-emerald-300">{{ $stats['today_in_count'] }}x Scan</span>
            </div>
            <div class="mt-2.5 flex items-end justify-between gap-2">
                <div class="text-2xl sm:text-4xl font-extrabold text-emerald-300 leading-none">+{{ number_format($stats['today_in_qty']) }}</div>
                <svg class="w-16 sm:w-20 h-7 shrink-0" viewBox="0 0 84 30">
                    <path d="M2,25 L16,18 L30,20 L46,11 L62,14 L82,4" fill="none" stroke="#34D399" stroke-width="2.6" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-xs text-slate-300">
                <span>Kumulatif Masuk</span>
                <strong class="font-mono-code text-emerald-300">+{{ number_format($stats['total_in_all']) }}</strong>
            </div>
        </div>

        <div class="bg-white rounded-2xl border p-4 sm:p-5 card-elevated">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Arus Keluar Hari Ini</span>
                <span class="font-mono-code text-[11px] font-bold text-amber-300">{{ $stats['today_out_count'] }}x Scan</span>
            </div>
            <div class="mt-2.5 flex items-end justify-between gap-2">
                <div class="text-2xl sm:text-4xl font-extrabold text-amber-300 leading-none">-{{ number_format($stats['today_out_qty']) }}</div>
                <svg class="w-16 sm:w-20 h-7 shrink-0" viewBox="0 0 84 30">
                    <path d="M2,9 L18,16 L34,12 L50,21 L66,18 L82,25" fill="none" stroke="#FBBF24" stroke-width="2.6" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-xs text-slate-300">
                <span>Kumulatif Keluar</span>
                <strong class="font-mono-code text-amber-300">-{{ number_format($stats['total_out_all']) }}</strong>
            </div>
        </div>

        <div class="bg-white rounded-2xl border p-4 sm:p-5 card-elevated">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-300">BAST Pinjam Aktif</span>
                @if ($stats['overdue_count'] > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white animate-pulse">
                        {{ $stats['overdue_count'] }} Telat
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/35">
                        Tertib
                    </span>
                @endif
            </div>
            <div class="mt-2.5 text-2xl sm:text-4xl font-extrabold text-white leading-none">
                {{ number_format($stats['active_bast_count']) }}
                <span class="text-xs sm:text-sm font-medium text-slate-300">Surat</span>
            </div>
            <div class="mt-3 pt-2 border-t border-white/10">
                <div class="flex items-center justify-between text-[11px] text-slate-300 mb-1">
                    <span>Tingkat Kembali (BAP)</span>
                    <strong class="text-emerald-300 font-mono-code">{{ $stats['bast_return_rate'] }}%</strong>
                </div>
                <div class="h-1.5 rounded-full bg-white/10 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-emerald-400" style="width: {{ $stats['bast_return_rate'] }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: ANALYTICS CHARTS (TREND MASUK vs KELUAR + DONUT STATUS & KONDISI FISIK) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- Dual Bar Chart (7 Cols) -->
        <div class="xl:col-span-7 bg-white rounded-2xl border p-5 flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-white">Tren Arus Barang Masuk vs Keluar</h3>
                    <p class="text-xs text-slate-300">Volume mutasi nyata dari hasil scan barcode &amp; dokumen BAST/BAP</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-xs font-bold text-emerald-300">● Masuk</span>
                    <span class="text-xs font-bold text-amber-300">● Keluar</span>
                    <div class="inline-flex p-1 rounded-full bg-slate-950/60 border border-white/15">
                        <button type="button" id="aero-btn-7d" onclick="renderAeroTrendChart('7d')"
                                class="px-3 py-1 rounded-full text-[11px] font-bold bg-white text-slate-950 transition-all cursor-pointer">
                            7 Hari
                        </button>
                        <button type="button" id="aero-btn-30d" onclick="renderAeroTrendChart('30d')"
                                class="px-3 py-1 rounded-full text-[11px] font-bold text-slate-300 hover:text-white transition-all cursor-pointer">
                            30 Hari
                        </button>
                    </div>
                </div>
            </div>

            <div id="aero-trend-bars" class="grid grid-cols-7 gap-2 items-end h-44 pt-5 px-1 border-b border-white/15"></div>

            <div class="mt-3 flex items-center justify-between flex-wrap gap-2 text-xs text-slate-300">
                <span>Arus Bersih Periode Ini: <strong id="aero-trend-net" class="text-emerald-300 font-mono-code">0 Unit</strong></span>
                <span class="font-mono-code text-[11px] text-slate-400">Tersinkron otomatis dengan database</span>
            </div>
        </div>

        <!-- Multi-Segment Donut Chart + Kondisi Fisik Aset (5 Cols) -->
        <div class="xl:col-span-5 bg-white rounded-2xl border p-5 flex flex-col justify-between gap-4">
            <div>
                <h3 class="text-base font-extrabold text-white">Komposisi Status &amp; Kondisi Fisik Aset</h3>
                <p class="text-xs text-slate-300">Proporsi ketersediaan unit serta tingkat kelayakan operasional</p>
            </div>

            <div class="flex items-center justify-around gap-4 flex-wrap">
                <div class="relative w-36 h-36 flex items-center justify-center shrink-0">
                    <svg class="w-36 h-36" viewBox="0 0 140 140">
                        <circle cx="70" cy="70" r="54" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="14"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#10B981" stroke-width="14"
                                stroke-dasharray="{{ $segSedia }} {{ $circ }}" stroke-dashoffset="0" transform="rotate(-90 70 70)"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#818CF8" stroke-width="14"
                                stroke-dasharray="{{ $segDipinjam }} {{ $circ }}" stroke-dashoffset="-{{ $segSedia }}" transform="rotate(-90 70 70)"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#F59E0B" stroke-width="14"
                                stroke-dasharray="{{ $segKeluar }} {{ $circ }}" stroke-dashoffset="-{{ $segSedia + $segDipinjam }}" transform="rotate(-90 70 70)"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#38BDF8" stroke-width="14"
                                stroke-dasharray="{{ $segDipakai }} {{ $circ }}" stroke-dashoffset="-{{ $segSedia + $segDipinjam + $segKeluar }}" transform="rotate(-90 70 70)"/>
                    </svg>
                    <div class="absolute text-center">
                        <div class="text-2xl font-extrabold text-white leading-none">{{ $sediaPct }}%</div>
                        <div class="text-[10px] font-bold text-emerald-300 mt-1">SEDIA</div>
                    </div>
                </div>

                <div class="space-y-2 text-xs min-w-[160px] flex-1 max-w-[210px]">
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-300 font-bold">● Sedia di Gudang</span>
                        <strong class="font-mono-code text-white">{{ $stats['status_sedia'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-indigo-300 font-bold">● Sedang Dipinjam</span>
                        <strong class="font-mono-code text-white">{{ $stats['status_sedang_dipinjam'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-amber-300 font-bold">● Sedang Keluar</span>
                        <strong class="font-mono-code text-white">{{ $stats['status_sedang_keluar'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sky-300 font-bold">● Sedang Dipakai</span>
                        <strong class="font-mono-code text-white">{{ $stats['status_sedang_dipakai'] }} SKU</strong>
                    </div>
                </div>
            </div>

            <!-- Saran #4: Indikator Kondisi Fisik Aset -->
            <div class="p-3.5 rounded-2xl bg-slate-950/55 border border-white/15">
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="font-bold text-slate-200">Kondisi Fisik Aset ({{ $stats['total_items'] }} SKU)</span>
                    <strong class="text-emerald-300">{{ $baikPct }}% Layak Operasi</strong>
                </div>
                <div class="flex h-2 rounded-full overflow-hidden gap-0.5 bg-white/10">
                    <div class="bg-emerald-400" style="width: {{ $baikPct }}%" title="Baik: {{ $stats['condition_baik'] }}"></div>
                    @if ($rusakRinganPct > 0)
                        <div class="bg-amber-400" style="width: {{ $rusakRinganPct }}%" title="Rusak Ringan: {{ $stats['condition_rusak_ringan'] }}"></div>
                    @endif
                    @if ($rusakBeratPct > 0)
                        <div class="bg-rose-500" style="width: {{ $rusakBeratPct }}%" title="Rusak Berat: {{ $stats['condition_rusak_berat'] }}"></div>
                    @endif
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-300 mt-2">
                    <span><strong class="text-emerald-300">{{ $stats['condition_baik'] }}</strong> Baik</span>
                    <span><strong class="text-amber-300">{{ $stats['condition_rusak_ringan'] }}</strong> Rusak Ringan</span>
                    <span><strong class="text-rose-300">{{ $stats['condition_rusak_berat'] }}</strong> Rusak Berat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3: 3 ACTIONABLE INTELLIGENCE CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Card 1: Radar Jatuh Tempo BAST -->
        <div class="bg-white rounded-2xl border p-5 flex flex-col justify-between {{ $overdueHandovers->count() > 0 ? '!border-rose-400/50' : '' }}">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider {{ $overdueHandovers->count() > 0 ? 'text-rose-300' : 'text-emerald-300' }}">
                        Radar Jatuh Tempo BAST
                    </h4>
                    @if ($overdueHandovers->count() > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white animate-pulse">
                            {{ $overdueHandovers->count() }} Kritis
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/35">
                            Nol Telat
                        </span>
                    @endif
                </div>

                @forelse ($overdueHandovers->take(2) as $oDoc)
                    <div class="p-3 rounded-xl bg-rose-950/40 border border-rose-400/35 mb-2.5">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="font-mono-code text-rose-300">{{ $oDoc->document_no }}</span>
                            <span class="text-rose-300">+{{ $oDoc->days_overdue }} Hari</span>
                        </div>
                        <div class="text-sm font-bold text-white mt-0.5 truncate">{{ $oDoc->second_party_name }}</div>
                        <div class="text-[11px] text-slate-300 mt-0.5 truncate">
                            {{ $oDoc->items->map(fn($i) => ($i->item->name ?? 'Barang') . ' (' . $i->quantity . ')')->implode(', ') }}
                        </div>
                        <div class="mt-2.5 flex items-center gap-2">
                            @if ($oDoc->whatsapp_reminder_url)
                                <a href="{{ $oDoc->whatsapp_reminder_url }}" target="_blank"
                                   class="flex-1 text-center py-1.5 px-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-[#03150E] font-extrabold text-[11px]">
                                    Ingatkan via WA
                                </a>
                            @endif
                            <a href="{{ route('handovers.create', ['type' => 'bap', 'bast_id' => $oDoc->id]) }}"
                               class="py-1.5 px-2.5 rounded-xl border border-white/20 bg-white/10 hover:bg-white/20 text-white font-bold text-[11px]">
                                Buat BAP
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-400/30 text-center">
                        <div class="text-sm font-bold text-emerald-300">Seluruh Peminjaman Tertib!</div>
                        <p class="text-xs text-slate-300 mt-1">Tidak ada dokumen BAST yang melewati batas waktu pengembalian saat ini.</p>
                    </div>
                @endforelse
            </div>

            <a href="{{ route('handovers.index') }}" class="mt-3 text-xs font-bold text-sky-300 hover:text-white inline-flex items-center gap-1">
                Kelola Semua BAST &amp; BAP &rarr;
            </a>
        </div>

        <!-- Card 2: Peringatan Stok Menipis -->
        <div class="bg-white rounded-2xl border p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-300">Peringatan Stok Menipis</h4>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-300 border border-amber-400/35">
                        {{ $stats['low_stock_count'] }} Barang
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse ($lowStockItems->take(4) as $low)
                        @php
                            $minTarget = max(1, (int) $low->min_stock * 2);
                            $pctLow = min(100, max(8, (int) round(($low->stock / $minTarget) * 100)));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-bold gap-2">
                                <span class="text-white truncate">{{ $low->name }}</span>
                                <span class="font-mono-code shrink-0 {{ $low->stock <= 0 ? 'text-rose-300' : 'text-amber-300' }}">
                                    {{ $low->stock }} / Min {{ $low->min_stock }}
                                </span>
                            </div>
                            <div class="h-1.5 rounded-full bg-white/10 mt-1.5 overflow-hidden">
                                <div class="h-full rounded-full {{ $low->stock <= 0 ? 'bg-rose-500' : 'bg-amber-400' }}" style="width: {{ $pctLow }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-400/30 text-center">
                            <div class="text-sm font-bold text-emerald-300">Seluruh Stok Aman!</div>
                            <p class="text-xs text-slate-300 mt-1">Semua barang berada di atas batas stok minimum gudang.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('items.index') }}" class="mt-3 text-xs font-bold text-sky-300 hover:text-white inline-flex items-center gap-1">
                Buka Master Barang &rarr;
            </a>
        </div>

        <!-- Card 3: Distribusi Stok per Kategori -->
        <div class="bg-white rounded-2xl border p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-sky-300">Distribusi Stok per Kategori</h4>
                    <span class="font-mono-code text-[11px] text-slate-300">{{ number_format($stats['total_stock']) }} Unit</span>
                </div>

                <div class="space-y-3">
                    @forelse ($categoryStats->take(4) as $cat)
                        @php
                            $cStock = (int) ($cat->items_sum_stock ?? 0);
                            $cPct = min(100, max(6, (int) round(($cStock / $maxCatStock) * 100)));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs gap-2">
                                <span class="font-semibold text-white truncate">{{ $cat->name }}</span>
                                <strong class="font-mono-code text-sky-300 shrink-0">{{ number_format($cStock) }} Unit</strong>
                            </div>
                            <div class="h-1.5 rounded-full bg-white/10 mt-1.5 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-sky-400 to-emerald-400" style="width: {{ $cPct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-300 text-center py-4">Belum ada kategori barang.</p>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('items.barcode-studio') }}" class="mt-3 text-xs font-bold text-sky-300 hover:text-white inline-flex items-center gap-1">
                Buka Studio Cetak Barcode &rarr;
            </a>
        </div>
    </div>

    <!-- ROW 4: INTERACTIVE RACK MAP + LIVE ACTIVITY TIMELINE -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- Peta Lokasi Rak Gudang Interaktif (7 Cols) -->
        <div class="xl:col-span-7 bg-white rounded-2xl border p-5">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-3.5">
                <div>
                    <h3 class="text-base font-extrabold text-white">Peta Lokasi Rak &amp; Lemari Gudang Interaktif</h3>
                    <p class="text-xs text-slate-300">Klik kotak lokasi rak untuk melihat barang &amp; akses cepat scan / kartu stok</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-bold">
                    <span class="text-emerald-300">● Aman</span>
                    <span class="text-amber-300">● Dipinjam/Keluar</span>
                    <span class="text-rose-300">● Stok Tipis</span>
                </div>
            </div>

            @if ($rackGroups->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 mb-4">
                    @foreach ($rackGroups as $idx => $rack)
                        @php
                            $levelCls = $rack['level'] === 'crit'
                                ? 'border-rose-400/55 bg-rose-500/15'
                                : ($rack['level'] === 'warn' ? 'border-amber-400/50 bg-amber-500/15' : 'border-white/15 bg-white/5');
                            $locTextCls = $rack['level'] === 'crit' ? 'text-rose-300' : ($rack['level'] === 'warn' ? 'text-amber-300' : 'text-sky-300');
                        @endphp
                        <button type="button"
                                onclick='selectAeroRack(@json($rack), this)'
                                class="aero-rack-tile text-left p-3 rounded-2xl border transition-all cursor-pointer hover:border-sky-400 {{ $levelCls }} {{ $idx === 0 ? 'ring-2 ring-sky-400' : '' }}">
                            <div class="font-mono-code text-[10.5px] font-bold truncate {{ $locTextCls }}">{{ $rack['location'] }}</div>
                            <div class="text-xs font-bold text-white mt-1 truncate">{{ $rack['primary_name'] }}</div>
                            <div class="font-mono-code text-[11px] text-slate-300 mt-0.5">{{ $rack['total_stock'] }} Unit ({{ $rack['items_count'] }} SKU)</div>
                        </button>
                    @endforeach
                </div>

                <!-- Inline Inspector Bar -->
                <div class="p-4 rounded-2xl bg-slate-950/60 border border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span id="aero-insp-loc" class="px-2 py-0.5 rounded-lg text-[10.5px] font-mono-code font-bold bg-sky-500/20 text-sky-300 border border-sky-400/35">
                                {{ $firstRack['location'] }}
                            </span>
                            <strong id="aero-insp-name" class="text-sm sm:text-base font-extrabold text-white truncate">{{ $firstRack['primary_name'] }}</strong>
                            <span id="aero-insp-bc" class="font-mono-code text-[11px] text-sky-300">{{ $firstRack['primary_barcode'] }}</span>
                        </div>
                        <div class="text-xs text-slate-300 mt-1">
                            Merek: <span id="aero-insp-brand">{{ $firstRack['primary_brand'] }}</span> •
                            Total Rak: <strong id="aero-insp-stock" class="text-emerald-300">{{ $firstRack['total_stock'] }} {{ $firstRack['primary_unit'] }}</strong> •
                            Status: <strong id="aero-insp-status" class="text-white">{{ $firstRack['primary_status'] }}</strong>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a id="aero-insp-scan" href="{{ $firstRack['scan_url'] }}"
                           class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-sky-400 to-emerald-400 text-[#031521] font-extrabold text-xs">
                            Scan Barang
                        </a>
                        <a id="aero-insp-card" href="{{ $firstRack['stock_card_url'] }}" target="_blank"
                           class="px-3.5 py-2 rounded-xl border border-white/20 bg-white/10 hover:bg-white/20 text-white font-bold text-xs">
                            Kartu Stok
                        </a>
                    </div>
                </div>
            @else
                <div class="p-6 rounded-2xl bg-slate-950/40 border border-white/10 text-center text-xs text-slate-300">
                    Belum ada data rak penyimpanan. Tambahkan barang di menu <strong>Data Barang &amp; Gudang</strong>.
                </div>
            @endif
        </div>

        <!-- Live Activity Timeline (5 Cols) -->
        <div class="xl:col-span-5 bg-white rounded-2xl border p-5">
            <div class="flex items-center justify-between mb-3.5">
                <div>
                    <h3 class="text-base font-extrabold text-white">Aktivitas Mutasi &amp; Piket Terbaru</h3>
                    <p class="text-xs text-slate-300">Log <em>real-time</em> transaksi scan barcode &amp; petugas</p>
                </div>
                <a href="{{ route('reports.index') }}" class="text-xs font-bold text-sky-300 hover:text-white">Lihat Semua</a>
            </div>

            <div class="space-y-2.5">
                @forelse ($recentMovements->take(5) as $mov)
                    <div class="p-3 rounded-xl bg-slate-950/50 border border-white/10 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-white truncate">
                                {{ $mov->item?->name ?? 'Barang Terhapus' }}
                            </div>
                            <div class="text-[11px] text-slate-300 mt-0.5 truncate">
                                {{ $mov->user?->name ?? 'Sistem' }} • {{ $mov->scanned_at?->format('d/m H:i') }} WIB • {{ $mov->source_destination ?: strtoupper($mov->scan_method) }}
                            </div>
                        </div>
                        @if ($mov->movement_type === 'in')
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-mono-code font-extrabold bg-emerald-500/20 text-emerald-300 border border-emerald-400/35 shrink-0">
                                +{{ $mov->quantity }}
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-mono-code font-extrabold bg-amber-500/20 text-amber-300 border border-amber-400/35 shrink-0">
                                -{{ $mov->quantity }}
                            </span>
                        @endif
                    </div>
                @empty
                    <div class="p-6 rounded-xl bg-slate-950/40 border border-white/10 text-center text-xs text-slate-300">
                        Belum ada aktivitas scan masuk/keluar yang tercatat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
