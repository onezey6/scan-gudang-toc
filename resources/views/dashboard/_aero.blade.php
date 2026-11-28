@php
    $totalSku = max(1, (int) $stats['total_items']);
    $sediaPct = (int) round(($stats['status_sedia'] / $totalSku) * 100);
    $dipinjamPct = (int) round(($stats['status_sedang_dipinjam'] / $totalSku) * 100);
    $keluarPct = (int) round(($stats['status_sedang_keluar'] / $totalSku) * 100);
    $dipakaiPct = max(0, 100 - $sediaPct - $dipinjamPct - $keluarPct);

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
     AERO GLASS EXECUTIVE SUITE — ROMBAK TOTAL (PEARL AURORA FROSTED GLASS)
========================================================================= -->
<div class="aero-only space-y-6">
    <!-- HERO EXECUTIVE BANNER (DEEP SAPPHIRE-INDIGO CONTRAST ON PEARL CANVAS) -->
    <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#0F172A] via-[#1E3A8A] to-[#4338CA] text-white p-6 sm:p-8 shadow-[0_24px_55px_-18px_rgba(30,58,138,0.45)] border border-white/25">
        <div class="pointer-events-none absolute -right-16 -top-16 w-80 h-80 rounded-full bg-sky-400/25 blur-3xl"></div>
        <div class="pointer-events-none absolute left-1/3 -bottom-24 w-72 h-72 rounded-full bg-emerald-400/20 blur-3xl"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-8 space-y-4">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/15 backdrop-blur-md text-sky-100 border border-white/25">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>AERO GLASS EXECUTIVE • REAL-TIME TELEMETRY</span>
                    </span>
                    <span class="px-3 py-1 rounded-full text-[11px] font-mono-code font-bold bg-indigo-500/40 text-white border border-white/20">
                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin TOC' : (auth()->user()->isAdmin() ? 'Admin Logistik' : 'Petugas Gudang') }}
                    </span>
                </div>

                <div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight leading-tight text-white">
                        Dashboard Informasi &amp; Kendali Logistik
                    </h2>
                    <p class="text-xs sm:text-sm text-blue-100/90 mt-1.5 max-w-2xl leading-relaxed">
                        Selamat bertugas, <strong class="text-white">{{ auth()->user()->name }}</strong>. Pantau arus barang masuk/keluar, kesiapan aset, peringatan jatuh tempo, dan lokasi rak gudang dalam satu pandangan eksekutif.
                    </p>
                </div>

                <!-- Pencarian Global Instan (Ctrl+K) langsung di dalam Hero -->
                <div class="relative max-w-xl" id="aero-global-search-wrap">
                    <div class="relative flex items-center">
                        <svg class="w-4 h-4 text-sky-200 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" id="aero-global-search-input"
                               oninput="scheduleAeroGlobalSearch(this.value)"
                               onfocus="scheduleAeroGlobalSearch(this.value)"
                               placeholder="Cari cepat barang, kode barcode, lokasi rak, atau peminjam BAST..."
                               class="w-full pl-10 pr-16 py-3 rounded-2xl !bg-white/15 !text-white placeholder:!text-blue-100/70 border !border-white/30 backdrop-blur-md text-xs sm:text-sm focus:!bg-white/20 focus:!border-white outline-none">
                        <span class="hidden sm:inline-block absolute right-3 px-2 py-0.5 rounded-lg text-[10px] font-mono-code font-bold bg-white/20 text-white">Ctrl+K</span>
                    </div>
                    <div id="aero-global-search-results"
                         class="hidden absolute left-0 right-0 mt-2 rounded-2xl border border-slate-200 bg-white text-slate-900 shadow-2xl p-2 z-50 max-h-80 overflow-y-auto">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="{{ route('scan.index', ['mode' => 'in']) }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-indigo-950 hover:bg-sky-50 font-extrabold text-xs sm:text-sm shadow-lg transition-all">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V5a1 1 0 011-1h2m10 0h2a1 1 0 011 1v2m0 10v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M7 12h10"/>
                        </svg>
                        <span>Scan Barcode Sekarang</span>
                    </a>
                    <a href="{{ route('handovers.create', ['type' => 'bast']) }}"
                       class="px-4 py-2.5 rounded-2xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-bold text-xs sm:text-sm backdrop-blur-md transition-all">
                        + Terbitkan BAST / BAP
                    </a>
                    <a href="{{ route('reports.index') }}"
                       class="px-4 py-2.5 rounded-2xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-bold text-xs sm:text-sm backdrop-blur-md transition-all">
                        Cetak Laporan Audit
                    </a>
                </div>
            </div>

            <!-- Hero Right: Live Circular Readiness Showcase -->
            <div class="lg:col-span-4 flex flex-col items-center justify-center p-5 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20">
                <div class="relative w-36 h-36 flex items-center justify-center">
                    <svg class="w-36 h-36" viewBox="0 0 140 140">
                        <defs>
                            <linearGradient id="aeroHeroRing" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#38BDF8"/>
                                <stop offset="100%" stop-color="#34D399"/>
                            </linearGradient>
                        </defs>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="12"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="url(#aeroHeroRing)" stroke-width="12" stroke-linecap="round"
                                stroke-dasharray="{{ $segSedia }} {{ $circ }}" stroke-dashoffset="0" transform="rotate(-90 70 70)"/>
                    </svg>
                    <div class="absolute text-center">
                        <div class="text-3xl font-extrabold text-white leading-none">{{ $sediaPct }}%</div>
                        <div class="text-[10px] font-bold tracking-wider uppercase text-emerald-300 mt-1">SIAP PAKAI</div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <div class="text-sm font-bold text-white">{{ number_format($stats['total_stock']) }} Total Unit Fisik</div>
                    <div class="text-[11px] text-blue-100/80 mt-0.5">{{ $stats['status_sedia'] }} SKU Sedia • {{ $stats['active_bast_count'] }} BAST Aktif</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 1: 4 FLOATING FROSTED WHITE GLASS KPI CARDS -->
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="aero-glass-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-indigo-600">Total Stok Gudang</span>
                <span class="w-9 h-9 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 leading-none">
                {{ number_format($stats['total_stock']) }}
                <span class="text-sm font-semibold text-slate-500">Unit</span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-600">
                <span>{{ number_format($stats['total_items']) }} SKU Master</span>
                <strong class="text-indigo-700 font-bold">{{ $categoryStats->count() }} Kategori</strong>
            </div>
        </div>

        <div class="aero-glass-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Arus Masuk Hari Ini</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-mono-code font-bold bg-emerald-100 text-emerald-800">{{ $stats['today_in_count'] }}x Scan</span>
            </div>
            <div class="mt-3 flex items-end justify-between gap-2">
                <div class="text-3xl sm:text-4xl font-extrabold text-emerald-600 leading-none">+{{ number_format($stats['today_in_qty']) }}</div>
                <svg class="w-20 h-8 shrink-0" viewBox="0 0 84 30">
                    <path d="M2,25 L16,18 L30,20 L46,11 L62,14 L82,4" fill="none" stroke="#059669" stroke-width="2.8" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-600">
                <span>Kumulatif Masuk</span>
                <strong class="font-mono-code text-emerald-700">+{{ number_format($stats['total_in_all']) }} Unit</strong>
            </div>
        </div>

        <div class="aero-glass-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700">Arus Keluar Hari Ini</span>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-mono-code font-bold bg-amber-100 text-amber-800">{{ $stats['today_out_count'] }}x Scan</span>
            </div>
            <div class="mt-3 flex items-end justify-between gap-2">
                <div class="text-3xl sm:text-4xl font-extrabold text-amber-600 leading-none">-{{ number_format($stats['today_out_qty']) }}</div>
                <svg class="w-20 h-8 shrink-0" viewBox="0 0 84 30">
                    <path d="M2,9 L18,16 L34,12 L50,21 L66,18 L82,25" fill="none" stroke="#D97706" stroke-width="2.8" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-600">
                <span>Kumulatif Keluar</span>
                <strong class="font-mono-code text-amber-700">-{{ number_format($stats['total_out_all']) }} Unit</strong>
            </div>
        </div>

        <div class="aero-glass-card p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-sky-700">BAST Pinjam Aktif</span>
                @if ($stats['overdue_count'] > 0)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-600 text-white animate-pulse">
                        {{ $stats['overdue_count'] }} Telat
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Tertib</span>
                @endif
            </div>
            <div class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 leading-none">
                {{ number_format($stats['active_bast_count']) }}
                <span class="text-sm font-semibold text-slate-500">Surat</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-200/80">
                <div class="flex items-center justify-between text-[11px] text-slate-600 mb-1">
                    <span>Tingkat Kembali (BAP)</span>
                    <strong class="text-indigo-700 font-mono-code">{{ $stats['bast_return_rate'] }}%</strong>
                </div>
                <div class="h-2 rounded-full bg-slate-200 overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-emerald-500" style="width: {{ $stats['bast_return_rate'] }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 2: ANALYTICS CHARTS (DUAL BAR TREND + DONUT STATUS & PHYSICAL CONDITION) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <div class="xl:col-span-7 aero-glass-card p-6 flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Tren Arus Barang Masuk vs Keluar</h3>
                    <p class="text-xs text-slate-500">Perbandingan volume mutasi nyata dari hasil scan barcode &amp; BAST/BAP</p>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-xs font-bold text-emerald-700">● Masuk</span>
                    <span class="text-xs font-bold text-amber-600">● Keluar</span>
                    <div class="inline-flex p-1 rounded-full bg-slate-200/80">
                        <button type="button" id="aero-btn-7d" onclick="renderAeroTrendChart('7d')"
                                class="px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-600 text-white shadow-xs transition-all cursor-pointer">
                            7 Hari
                        </button>
                        <button type="button" id="aero-btn-30d" onclick="renderAeroTrendChart('30d')"
                                class="px-3 py-1 rounded-full text-[11px] font-bold text-slate-600 hover:text-slate-900 transition-all cursor-pointer">
                            30 Hari
                        </button>
                    </div>
                </div>
            </div>

            <div id="aero-trend-bars" class="grid grid-cols-7 gap-2 items-end h-44 pt-5 px-2 border-b border-slate-200"></div>

            <div class="mt-3 flex items-center justify-between flex-wrap gap-2 text-xs text-slate-600">
                <span>Arus Bersih Periode Ini: <strong id="aero-trend-net" class="text-emerald-700 font-mono-code">0 Unit</strong></span>
                <span class="font-mono-code text-[11px] text-slate-400">Tersinkron otomatis dengan database</span>
            </div>
        </div>

        <div class="xl:col-span-5 aero-glass-card p-6 flex flex-col justify-between gap-4">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Komposisi Status &amp; Kondisi Fisik Aset</h3>
                <p class="text-xs text-slate-500">Proporsi ketersediaan unit serta tingkat kelayakan operasional</p>
            </div>

            <div class="flex items-center justify-around gap-4 flex-wrap">
                <div class="relative w-36 h-36 flex items-center justify-center shrink-0">
                    <svg class="w-36 h-36" viewBox="0 0 140 140">
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#E2E8F0" stroke-width="14"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#10B981" stroke-width="14"
                                stroke-dasharray="{{ $segSedia }} {{ $circ }}" stroke-dashoffset="0" transform="rotate(-90 70 70)"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#4F46E5" stroke-width="14"
                                stroke-dasharray="{{ $segDipinjam }} {{ $circ }}" stroke-dashoffset="-{{ $segSedia }}" transform="rotate(-90 70 70)"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#F59E0B" stroke-width="14"
                                stroke-dasharray="{{ $segKeluar }} {{ $circ }}" stroke-dashoffset="-{{ $segSedia + $segDipinjam }}" transform="rotate(-90 70 70)"/>
                        <circle cx="70" cy="70" r="54" fill="none" stroke="#0EA5E9" stroke-width="14"
                                stroke-dasharray="{{ $segDipakai }} {{ $circ }}" stroke-dashoffset="-{{ $segSedia + $segDipinjam + $segKeluar }}" transform="rotate(-90 70 70)"/>
                    </svg>
                    <div class="absolute text-center">
                        <div class="text-2xl font-extrabold text-slate-900 leading-none">{{ $sediaPct }}%</div>
                        <div class="text-[10px] font-extrabold text-emerald-700 mt-1">SEDIA</div>
                    </div>
                </div>

                <div class="space-y-2 text-xs min-w-[165px] flex-1 max-w-[215px]">
                    <div class="flex items-center justify-between">
                        <span class="text-emerald-700 font-bold">● Sedia di Gudang</span>
                        <strong class="font-mono-code text-slate-900">{{ $stats['status_sedia'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-indigo-700 font-bold">● Sedang Dipinjam</span>
                        <strong class="font-mono-code text-slate-900">{{ $stats['status_sedang_dipinjam'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-amber-700 font-bold">● Sedang Keluar</span>
                        <strong class="font-mono-code text-slate-900">{{ $stats['status_sedang_keluar'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sky-700 font-bold">● Sedang Dipakai</span>
                        <strong class="font-mono-code text-slate-900">{{ $stats['status_sedang_dipakai'] }} SKU</strong>
                    </div>
                </div>
            </div>

            <!-- Kondisi Fisik Aset -->
            <div class="p-3.5 rounded-2xl bg-slate-100/80 border border-slate-200/80">
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="font-bold text-slate-800">Kondisi Fisik Aset ({{ $stats['total_items'] }} SKU)</span>
                    <strong class="text-emerald-700">{{ $baikPct }}% Layak Operasi</strong>
                </div>
                <div class="flex h-2.5 rounded-full overflow-hidden gap-0.5 bg-slate-200">
                    <div class="bg-emerald-500" style="width: {{ $baikPct }}%"></div>
                    @if ($rusakRinganPct > 0)
                        <div class="bg-amber-500" style="width: {{ $rusakRinganPct }}%"></div>
                    @endif
                    @if ($rusakBeratPct > 0)
                        <div class="bg-rose-500" style="width: {{ $rusakBeratPct }}%"></div>
                    @endif
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-600 mt-2">
                    <span><strong class="text-emerald-700">{{ $stats['condition_baik'] }}</strong> Baik</span>
                    <span><strong class="text-amber-700">{{ $stats['condition_rusak_ringan'] }}</strong> Rusak Ringan</span>
                    <span><strong class="text-rose-700">{{ $stats['condition_rusak_berat'] }}</strong> Rusak Berat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ROW 3: 3 ACTIONABLE INTELLIGENCE CARDS -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Radar Jatuh Tempo -->
        <div class="aero-glass-card p-5 flex flex-col justify-between {{ $overdueHandovers->count() > 0 ? '!border-rose-300 !bg-rose-50/75' : '' }}">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider {{ $overdueHandovers->count() > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                        Radar Jatuh Tempo BAST
                    </h4>
                    @if ($overdueHandovers->count() > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-600 text-white animate-pulse">
                            {{ $overdueHandovers->count() }} Kritis
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Nol Telat</span>
                    @endif
                </div>

                @forelse ($overdueHandovers->take(2) as $oDoc)
                    <div class="p-3.5 rounded-2xl bg-white/90 border border-rose-200 mb-2.5 shadow-2xs">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="font-mono-code text-rose-700">{{ $oDoc->document_no }}</span>
                            <span class="text-rose-600">+{{ $oDoc->days_overdue }} Hari</span>
                        </div>
                        <div class="text-sm font-extrabold text-slate-900 mt-0.5 truncate">{{ $oDoc->second_party_name }}</div>
                        <div class="text-[11px] text-slate-600 mt-0.5 truncate">
                            {{ $oDoc->items->map(fn($i) => ($i->item->name ?? 'Barang') . ' (' . $i->quantity . ')')->implode(', ') }}
                        </div>
                        <div class="mt-2.5 flex items-center gap-2">
                            @if ($oDoc->whatsapp_reminder_url)
                                <a href="{{ $oDoc->whatsapp_reminder_url }}" target="_blank"
                                   class="flex-1 text-center py-1.5 px-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">
                                    Ingatkan via WA
                                </a>
                            @endif
                            <a href="{{ route('handovers.create', ['type' => 'bap', 'bast_id' => $oDoc->id]) }}"
                               class="py-1.5 px-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 font-bold text-[11px]">
                                Buat BAP
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                        <div class="text-sm font-bold text-emerald-800">Seluruh Peminjaman Tertib!</div>
                        <p class="text-xs text-emerald-700/80 mt-1">Tidak ada dokumen BAST yang melewati batas waktu pengembalian.</p>
                    </div>
                @endforelse
            </div>

            <a href="{{ route('handovers.index') }}" class="mt-3 text-xs font-extrabold text-indigo-700 hover:underline">
                Kelola Semua BAST &amp; BAP &rarr;
            </a>
        </div>

        <!-- Peringatan Stok Menipis -->
        <div class="aero-glass-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-amber-700">Peringatan Stok Menipis</h4>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">{{ $stats['low_stock_count'] }} Barang</span>
                </div>

                <div class="space-y-3">
                    @forelse ($lowStockItems->take(4) as $low)
                        @php
                            $minTarget = max(1, (int) $low->min_stock * 2);
                            $pctLow = min(100, max(8, (int) round(($low->stock / $minTarget) * 100)));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-bold gap-2">
                                <span class="text-slate-900 truncate">{{ $low->name }}</span>
                                <span class="font-mono-code shrink-0 {{ $low->stock <= 0 ? 'text-rose-600' : 'text-amber-700' }}">
                                    {{ $low->stock }} / Min {{ $low->min_stock }}
                                </span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200 mt-1.5 overflow-hidden">
                                <div class="h-full rounded-full {{ $low->stock <= 0 ? 'bg-rose-500' : 'bg-amber-500' }}" style="width: {{ $pctLow }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center">
                            <div class="text-sm font-bold text-emerald-800">Seluruh Stok Aman!</div>
                            <p class="text-xs text-emerald-700/80 mt-1">Semua barang berada di atas batas minimum gudang.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('items.index') }}" class="mt-3 text-xs font-extrabold text-indigo-700 hover:underline">
                Buka Master Barang &rarr;
            </a>
        </div>

        <!-- Distribusi Kategori -->
        <div class="aero-glass-card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-sky-700">Distribusi Stok per Kategori</h4>
                    <span class="font-mono-code text-[11px] text-slate-500 font-bold">{{ number_format($stats['total_stock']) }} Unit</span>
                </div>

                <div class="space-y-3">
                    @forelse ($categoryStats->take(4) as $cat)
                        @php
                            $cStock = (int) ($cat->items_sum_stock ?? 0);
                            $cPct = min(100, max(6, (int) round(($cStock / $maxCatStock) * 100)));
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs gap-2">
                                <span class="font-bold text-slate-800 truncate">{{ $cat->name }}</span>
                                <strong class="font-mono-code text-indigo-700 shrink-0">{{ number_format($cStock) }} Unit</strong>
                            </div>
                            <div class="h-2 rounded-full bg-slate-200 mt-1.5 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-indigo-600 to-sky-500" style="width: {{ $cPct }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center py-4">Belum ada kategori barang.</p>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('items.barcode-studio') }}" class="mt-3 text-xs font-extrabold text-indigo-700 hover:underline">
                Buka Studio Cetak Barcode &rarr;
            </a>
        </div>
    </div>

    <!-- ROW 4: INTERACTIVE RACK MAP + LIVE ACTIVITY TIMELINE -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <div class="xl:col-span-7 aero-glass-card p-6">
            <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Peta Lokasi Rak &amp; Lemari Gudang Interaktif</h3>
                    <p class="text-xs text-slate-500">Klik kotak lokasi rak untuk inspeksi isi &amp; akses cepat scan / kartu stok</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-bold">
                    <span class="text-emerald-700">● Aman</span>
                    <span class="text-amber-700">● Dipinjam/Keluar</span>
                    <span class="text-rose-600">● Stok Tipis</span>
                </div>
            </div>

            @if ($rackGroups->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                    @foreach ($rackGroups as $idx => $rack)
                        @php
                            $levelCls = $rack['level'] === 'crit'
                                ? 'border-rose-300 bg-rose-50/90'
                                : ($rack['level'] === 'warn' ? 'border-amber-300 bg-amber-50/90' : 'border-slate-200 bg-white/90');
                            $locTextCls = $rack['level'] === 'crit' ? 'text-rose-700' : ($rack['level'] === 'warn' ? 'text-amber-700' : 'text-indigo-700');
                        @endphp
                        <button type="button"
                                onclick='selectAeroRack(@json($rack), this)'
                                class="aero-rack-tile text-left p-3.5 rounded-2xl border shadow-2xs transition-all cursor-pointer hover:-translate-y-0.5 hover:border-indigo-500 {{ $levelCls }} {{ $idx === 0 ? 'ring-2 ring-indigo-500' : '' }}">
                            <div class="font-mono-code text-[10.5px] font-bold truncate {{ $locTextCls }}">{{ $rack['location'] }}</div>
                            <div class="text-xs font-extrabold text-slate-900 mt-1 truncate">{{ $rack['primary_name'] }}</div>
                            <div class="font-mono-code text-[11px] text-slate-600 mt-0.5">{{ $rack['total_stock'] }} Unit ({{ $rack['items_count'] }} SKU)</div>
                        </button>
                    @endforeach
                </div>

                <div class="p-4 rounded-2xl bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span id="aero-insp-loc" class="px-2.5 py-0.5 rounded-lg text-[10.5px] font-mono-code font-bold bg-indigo-500/40 text-sky-200 border border-indigo-400/40">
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
                           class="px-3.5 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-sky-500 text-white font-bold text-xs shadow-sm">
                            Scan Barang
                        </a>
                        <a id="aero-insp-card" href="{{ $firstRack['stock_card_url'] }}" target="_blank"
                           class="px-3.5 py-2 rounded-xl border border-white/25 bg-white/10 hover:bg-white/20 text-white font-bold text-xs">
                            Kartu Stok
                        </a>
                    </div>
                </div>
            @else
                <div class="p-6 rounded-2xl bg-slate-100 border border-slate-200 text-center text-xs text-slate-600">
                    Belum ada data rak penyimpanan. Tambahkan barang di menu <strong>Data Barang &amp; Gudang</strong>.
                </div>
            @endif
        </div>

        <div class="xl:col-span-5 aero-glass-card p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">Aktivitas Mutasi &amp; Piket Terbaru</h3>
                    <p class="text-xs text-slate-500">Log <em>real-time</em> transaksi scan barcode &amp; petugas</p>
                </div>
                <a href="{{ route('reports.index') }}" class="text-xs font-extrabold text-indigo-700 hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-2.5">
                @forelse ($recentMovements->take(5) as $mov)
                    <div class="p-3.5 rounded-2xl bg-white/85 border border-slate-200/90 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                                {{ $mov->item?->name ?? 'Barang Terhapus' }}
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                                {{ $mov->user?->name ?? 'Sistem' }} • {{ $mov->scanned_at?->format('d/m H:i') }} WIB • {{ $mov->source_destination ?: strtoupper($mov->scan_method) }}
                            </div>
                        </div>
                        @if ($mov->movement_type === 'in')
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-mono-code font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">
                                +{{ $mov->quantity }}
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-mono-code font-extrabold bg-amber-100 text-amber-800 border border-amber-200 shrink-0">
                                -{{ $mov->quantity }}
                            </span>
                        @endif
                    </div>
                @empty
                    <div class="p-6 rounded-2xl bg-slate-100 border border-slate-200 text-center text-xs text-slate-500">
                        Belum ada aktivitas scan masuk/keluar yang tercatat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
