@php
    $totalSku = max(1, (int) $stats['total_items']);
    $sediaPct = (int) round(($stats['status_sedia'] / $totalSku) * 100);
    $dipinjamPct = (int) round(($stats['status_sedang_dipinjam'] / $totalSku) * 100);
    $keluarPct = (int) round(($stats['status_sedang_keluar'] / $totalSku) * 100);
    $dipakaiPct = max(0, 100 - $sediaPct - $dipinjamPct - $keluarPct);

    $dialCirc = 333.0;
    $dialReadyArc = round(($sediaPct / 100) * $dialCirc, 1);

    $baikPct = $stats['total_items'] > 0 ? (int) round(($stats['condition_baik'] / $totalSku) * 100) : 100;
    $rusakRinganPct = $stats['total_items'] > 0 ? (int) round(($stats['condition_rusak_ringan'] / $totalSku) * 100) : 0;
    $rusakBeratPct = $stats['total_items'] > 0 ? max(0, 100 - $baikPct - $rusakRinganPct) : 0;

    $firstRack = $rackGroups->first();
    $priorityCount = $overdueHandovers->count() + min(3, $lowStockItems->count());
@endphp

<!-- =========================================================================
     EXECUTIVE COMMAND SUITE (COMMAND GOLD / EXECUTIVE LIGHT / SPATIAL GLASS)
     100% REAL-TIME DATABASE TELEMETRY — ARSITEKTUR BERBEDA TOTAL DARI CYBER HUD
========================================================================= -->
<div class="aero-only space-y-5">
    <!-- ARCHITECTURAL COMMAND HEADER (BERSIH, TEGAS, TANPA KOTAK GRADIENT KLISE) -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5" style="border-bottom:1px solid var(--ae-border);">
        <div>
            <h2 class="ae-num text-2xl sm:text-3xl font-bold leading-tight" style="color:var(--ae-text);">
                Kendali Logistik &amp; Kesiapan Aset
            </h2>
            <p class="text-xs sm:text-sm mt-1.5 max-w-2xl" style="color:var(--ae-text-2);">
                Selamat bertugas, <strong style="color:var(--ae-text);">{{ auth()->user()->name }}</strong>. Pemantauan stok fisik, arus mutasi masuk/keluar, dan kepatuhan pengembalian BAST secara real-time.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Pencarian Global Instan (Ctrl+K) -->
            <div class="relative w-full sm:w-72" id="aero-global-search-wrap">
                <div class="flex items-center gap-2.5 px-3 py-2 rounded-[10px]" style="background:var(--ae-surface);border:1px solid var(--ae-border-strong);">
                    <svg class="w-4 h-4 shrink-0" style="color:var(--ae-muted);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" id="aero-global-search-input"
                           oninput="scheduleAeroGlobalSearch(this.value)"
                           onfocus="scheduleAeroGlobalSearch(this.value)"
                           placeholder="Cari barang, rak, BAST..."
                           class="min-w-0 flex-1 !bg-transparent !border-0 !p-0 !shadow-none text-xs sm:text-sm focus:!ring-0 outline-none"
                           style="color:var(--ae-text);">
                    <kbd class="shrink-0 whitespace-nowrap font-mono-code text-[10px] px-1.5 py-0.5 rounded-[5px]"
                         style="background:var(--ae-surface-2);border:1px solid var(--ae-border);color:var(--ae-muted);">Ctrl K</kbd>
                </div>
                <div id="aero-global-search-results"
                     class="hidden absolute left-0 right-0 mt-2 rounded-2xl shadow-2xl p-2 z-[60] max-h-80 overflow-y-auto"
                     style="background:var(--ae-popover);border:1px solid var(--ae-border-strong);backdrop-filter:blur(28px) saturate(180%);">
                </div>
            </div>

            <a href="{{ route('handovers.create', ['type' => 'bast']) }}"
               class="ae-btn-secondary inline-flex items-center justify-center px-4 py-2.5 rounded-[10px] text-xs sm:text-sm whitespace-nowrap">
                Terbitkan BAST
            </a>
            <a href="{{ route('scan.index', ['mode' => 'in']) }}"
               class="ae-btn-primary inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-[10px] text-xs sm:text-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2m10 0h2a2 2 0 012 2v2m0 10v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10"/>
                </svg>
                <span>Buka Scanner</span>
            </a>
        </div>
    </div>

    <!-- ROW 1: ASYMMETRIC HERO — UNIFIED 2x2 HAIRLINE METRIC RIBBON + PRECISION READINESS DIAL -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- Left (7.5 cols -> 8 cols): 2x2 Hairline Metric Strip -->
        <div class="xl:col-span-8 ae-panel overflow-hidden grid grid-cols-1 sm:grid-cols-2">
            <!-- Metric 1: Total Stok Fisik -->
            <div class="p-6 flex flex-col justify-between gap-3.5 transition-colors"
                 style="border-bottom:1px solid var(--ae-border);border-right:1px solid var(--ae-border);"
                 onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] font-semibold" style="color:var(--ae-text-2);">Total stok fisik gudang</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" style="background:var(--ae-accent-soft);color:var(--ae-accent);">
                        {{ number_format($stats['total_items']) }} jenis barang
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-3">
                    <div>
                        <span class="ae-num text-4xl font-bold" style="color:var(--ae-text);">{{ number_format($stats['total_stock']) }}</span>
                        <span class="text-sm font-medium ml-1" style="color:var(--ae-muted);">unit</span>
                    </div>
                    <svg class="w-20 h-7 shrink-0" viewBox="0 0 78 28" fill="none">
                        <polyline points="2,22 15,18 28,20 42,12 56,14 76,6" stroke="var(--ae-accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="flex items-center justify-between text-xs" style="color:var(--ae-muted);">
                    <span>{{ $rackGroups->count() }} zona rak penyimpanan</span>
                    <strong style="color:var(--ae-ok);">{{ $categoryStats->count() }} kategori</strong>
                </div>
            </div>

            <!-- Metric 2: Barang Masuk Hari Ini -->
            <div class="p-6 flex flex-col justify-between gap-3.5 transition-colors"
                 style="border-bottom:1px solid var(--ae-border);"
                 onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] font-semibold" style="color:var(--ae-text-2);">Barang masuk hari ini</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" style="background:var(--ae-ok-soft);color:var(--ae-ok);">
                        Inbound
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-3">
                    <div>
                        <span class="ae-num text-4xl font-bold" style="color:var(--ae-ok);">+{{ number_format($stats['today_in_qty']) }}</span>
                        <span class="text-sm font-medium ml-1" style="color:var(--ae-muted);">unit</span>
                    </div>
                    <svg class="w-20 h-7 shrink-0" viewBox="0 0 78 28" fill="none">
                        <polyline points="2,24 18,20 34,15 50,17 64,9 76,5" stroke="var(--ae-ok)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="flex items-center justify-between text-xs" style="color:var(--ae-muted);">
                    <span>{{ number_format($stats['today_in_count']) }} transaksi scan hari ini</span>
                    <span>Total: +{{ number_format($stats['total_in_all']) }}</span>
                </div>
            </div>

            <!-- Metric 3: Barang Keluar Hari Ini -->
            <div class="p-6 flex flex-col justify-between gap-3.5 transition-colors"
                 style="border-right:1px solid var(--ae-border);"
                 onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] font-semibold" style="color:var(--ae-text-2);">Barang keluar hari ini</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" style="background:var(--ae-warn-soft);color:var(--ae-warn);">
                        Outbound
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-3">
                    <div>
                        <span class="ae-num text-4xl font-bold" style="color:var(--ae-text);">-{{ number_format($stats['today_out_qty']) }}</span>
                        <span class="text-sm font-medium ml-1" style="color:var(--ae-muted);">unit</span>
                    </div>
                    <svg class="w-20 h-7 shrink-0" viewBox="0 0 78 28" fill="none">
                        <polyline points="2,10 18,14 34,12 50,19 64,16 76,22" stroke="var(--ae-warn)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="flex items-center justify-between text-xs" style="color:var(--ae-muted);">
                    <span>{{ number_format($stats['today_out_count']) }} pengeluaran tercatat</span>
                    <span>Total: -{{ number_format($stats['total_out_all']) }}</span>
                </div>
            </div>

            <!-- Metric 4: BAST Pinjam Pakai Aktif -->
            <div class="p-6 flex flex-col justify-between gap-3.5 transition-colors"
                 onmouseover="this.style.background='var(--ae-surface-hover)'" onmouseout="this.style.background='transparent'">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[13px] font-semibold" style="color:var(--ae-text-2);">BAST pinjam pakai aktif</span>
                    @if ($stats['overdue_count'] > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" style="background:var(--ae-danger-soft);color:var(--ae-danger);">
                            {{ $stats['overdue_count'] }} jatuh tempo
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" style="background:var(--ae-ok-soft);color:var(--ae-ok);">
                            Tertib
                        </span>
                    @endif
                </div>
                <div class="flex items-baseline justify-between gap-3 flex-wrap">
                    <div>
                        <span class="ae-num text-4xl font-bold" style="color:var(--ae-text);">{{ number_format($stats['active_bast_count']) }}</span>
                        <span class="text-sm font-medium ml-1" style="color:var(--ae-muted);">dokumen</span>
                    </div>
                    <span class="ae-num text-xs font-bold" style="color:var(--ae-ok);">{{ $stats['bast_return_rate'] }}% kembali (BAP)</span>
                </div>
                <div class="flex items-center justify-between text-xs" style="color:var(--ae-muted);">
                    <span>{{ $stats['status_sedang_dipinjam'] }} jenis barang di lapangan</span>
                    <a href="{{ route('handovers.index') }}" class="font-bold hover:underline" style="color:var(--ae-accent);">Tinjau dokumen</a>
                </div>
            </div>
        </div>

        <!-- Right (4 cols): Precision Chronometer Readiness Instrument -->
        <div class="xl:col-span-4 ae-panel p-6 flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h3 class="text-[15.5px] font-bold" style="color:var(--ae-text);">Indeks Kesiapan Aset</h3>
                    <p class="text-xs mt-0.5" style="color:var(--ae-muted);">Proporsi peralatan siap pakai di gudang</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold shrink-0" style="background:var(--ae-ok-soft);color:var(--ae-ok);">
                    {{ $sediaPct >= 70 ? 'Siaga Penuh' : 'Siaga Pantau' }}
                </span>
            </div>

            <div class="flex items-center gap-5 flex-wrap sm:flex-nowrap">
                <div class="relative w-36 h-36 shrink-0 flex items-center justify-center mx-auto sm:mx-0">
                    <svg viewBox="0 0 140 140" class="w-36 h-36">
                        <circle cx="70" cy="70" r="64" fill="none" stroke="var(--ae-border)" stroke-width="1" stroke-dasharray="2 6"/>
                        <circle cx="70" cy="70" r="53" fill="none" stroke="var(--ae-border)" stroke-width="10"/>
                        <circle cx="70" cy="70" r="53" fill="none" stroke="var(--ae-accent)" stroke-width="10"
                                stroke-linecap="round" stroke-dasharray="{{ $dialReadyArc }} {{ $dialCirc }}"
                                transform="rotate(-90 70 70)"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <div class="ae-num text-3xl font-bold leading-none" style="color:var(--ae-text);">{{ $sediaPct }}%</div>
                        <div class="text-[11px] font-semibold mt-1" style="color:var(--ae-muted);">Siap operasi</div>
                    </div>
                </div>

                <div class="flex-1 min-w-[140px] space-y-2.5 text-xs">
                    <div class="flex items-center justify-between pb-2" style="border-bottom:1px solid var(--ae-border);">
                        <span class="inline-flex items-center gap-2" style="color:var(--ae-text-2);"><span class="w-2 h-2 rounded-[2px]" style="background:var(--ae-accent);"></span>Sedia di rak</span>
                        <strong class="ae-num font-bold" style="color:var(--ae-text);">{{ $stats['status_sedia'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between pb-2" style="border-bottom:1px solid var(--ae-border);">
                        <span class="inline-flex items-center gap-2" style="color:var(--ae-text-2);"><span class="w-2 h-2 rounded-[2px]" style="background:var(--ae-info);"></span>Dipakai</span>
                        <strong class="ae-num font-bold" style="color:var(--ae-text);">{{ $stats['status_sedang_dipakai'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between pb-2" style="border-bottom:1px solid var(--ae-border);">
                        <span class="inline-flex items-center gap-2" style="color:var(--ae-text-2);"><span class="w-2 h-2 rounded-[2px]" style="background:var(--ae-warn);"></span>Dipinjam</span>
                        <strong class="ae-num font-bold" style="color:var(--ae-text);">{{ $stats['status_sedang_dipinjam'] }} SKU</strong>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2" style="color:var(--ae-text-2);"><span class="w-2 h-2 rounded-[2px]" style="background:var(--ae-danger);"></span>Keluar</span>
                        <strong class="ae-num font-bold" style="color:var(--ae-text);">{{ $stats['status_sedang_keluar'] }} SKU</strong>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-3" style="border-top:1px solid var(--ae-border);color:var(--ae-muted);">
                <span>Kondisi fisik layak pakai</span>
                <strong style="color:var(--ae-text);">{{ $baikPct }}% Baik ({{ $stats['condition_baik'] }}/{{ $stats['total_items'] }})</strong>
            </div>
        </div>
    </div>

    <!-- ROW 2: TREND MUTASI (7/30 HARI) + PERHATIAN PRIORITAS (JATUH TEMPO & STOK MENIPIS) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- Left (7 cols): Arus Mutasi Masuk & Keluar -->
        <div class="xl:col-span-7 ae-panel flex flex-col justify-between">
            <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-3" style="border-bottom:1px solid var(--ae-border);">
                <div>
                    <h3 class="text-[15.5px] font-bold" style="color:var(--ae-text);">Arus Mutasi Masuk &amp; Keluar</h3>
                    <p class="text-xs mt-0.5" style="color:var(--ae-muted);">Perbandingan harian volume scan barcode terverifikasi</p>
                </div>
                <div class="inline-flex p-[3px] rounded-[9px]" style="background:var(--ae-surface-2);border:1px solid var(--ae-border);">
                    <button type="button" id="aero-btn-7d" onclick="renderAeroTrendChart('7d')"
                            class="px-3 py-1 rounded-[6px] text-xs font-bold cursor-pointer transition-all">
                        7 Hari
                    </button>
                    <button type="button" id="aero-btn-30d" onclick="renderAeroTrendChart('30d')"
                            class="px-3 py-1 rounded-[6px] text-xs font-semibold cursor-pointer transition-all">
                        30 Hari
                    </button>
                </div>
            </div>

            <div class="p-6">
                <div id="aero-trend-bars" class="grid grid-cols-7 gap-2 items-end h-48 pt-6 pb-2" style="border-bottom:1px solid var(--ae-border);"></div>
                <div class="pt-3.5 flex flex-wrap items-center justify-between gap-3 text-xs" style="color:var(--ae-text-2);">
                    <div class="flex items-center gap-4">
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-[2px]" style="background:var(--ae-ok);"></span>Masuk (Inbound)</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-[2px]" style="background:var(--ae-accent);"></span>Keluar (Outbound)</span>
                    </div>
                    <strong id="aero-trend-net" class="ae-num text-xs font-bold" style="color:var(--ae-text);">0 Unit</strong>
                </div>
            </div>
        </div>

        <!-- Right (5 cols): Perhatian Prioritas -->
        <div class="xl:col-span-5 ae-panel flex flex-col justify-between">
            <div class="px-6 py-4 flex items-center justify-between gap-2" style="border-bottom:1px solid var(--ae-border);">
                <div>
                    <h3 class="text-[15.5px] font-bold" style="color:var(--ae-text);">Perhatian Prioritas</h3>
                    <p class="text-xs mt-0.5" style="color:var(--ae-muted);">Dokumen jatuh tempo &amp; stok mendekati batas minimum</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold shrink-0"
                      style="background:{{ $priorityCount > 0 ? 'var(--ae-danger-soft)' : 'var(--ae-ok-soft)' }};color:{{ $priorityCount > 0 ? 'var(--ae-danger)' : 'var(--ae-ok)' }};">
                    {{ $priorityCount > 0 ? $priorityCount . ' tindak lanjut' : 'Semua aman' }}
                </span>
            </div>

            <div class="p-5 space-y-2.5 flex-1">
                @foreach ($overdueHandovers->take(2) as $oDoc)
                    <div class="p-3.5 rounded-xl flex items-center justify-between gap-3"
                         style="background:var(--ae-danger-soft);border:1px solid rgba(240,106,106,0.34);">
                        <div class="min-w-0">
                            <div class="text-xs sm:text-sm font-bold truncate" style="color:var(--ae-text);">
                                {{ $oDoc->document_no }} melewati batas kembali
                            </div>
                            <div class="text-xs mt-0.5 truncate" style="color:var(--ae-text-2);">
                                {{ $oDoc->second_party_name }} • Terlambat {{ $oDoc->days_overdue }} hari
                            </div>
                            @if ($oDoc->last_wa_reminder_status)
                                <div class="text-[10.5px] font-mono mt-0.5 truncate" style="color:var(--ae-muted);">
                                    Bot WA: {{ $oDoc->last_wa_reminder_status }}
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0 flex-wrap">
                            @if ($oDoc->second_party_phone)
                                <form action="{{ route('handovers.remind-wa', $oDoc) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="ae-btn-primary px-3 py-1.5 rounded-lg text-[11.5px] whitespace-nowrap cursor-pointer">
                                        {{ $oDoc->was_reminded_today ? 'Kirim Lagi Bot WA' : 'Kirim Bot WA' }}
                                    </button>
                                </form>
                            @endif
                            @if ($oDoc->whatsapp_reminder_url)
                                <a href="{{ $oDoc->whatsapp_reminder_url }}" target="_blank"
                                   class="ae-btn-secondary px-2.5 py-1.5 rounded-lg text-[11px] whitespace-nowrap">
                                    WA Manual
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach

                @foreach ($lowStockItems->take(3) as $low)
                    @php
                        $minTarget = max(1, (int) $low->min_stock * 2);
                        $pctLow = min(100, max(10, (int) round(($low->stock / $minTarget) * 100)));
                    @endphp
                    <div class="p-3.5 rounded-xl flex items-center justify-between gap-3"
                         style="background:var(--ae-surface-2);border:1px solid var(--ae-border);">
                        <div class="min-w-0 flex-1">
                            <div class="text-xs sm:text-sm font-bold truncate" style="color:var(--ae-text);">{{ $low->name }}</div>
                            <div class="text-[11.5px] mt-0.5" style="color:var(--ae-text-2);">
                                {{ $low->storage_location ?: 'Gudang Utama' }} • Sisa {{ $low->stock }} {{ $low->unit }} (min. {{ $low->min_stock }})
                            </div>
                            <div class="w-28 h-1.5 rounded-full mt-1.5 overflow-hidden" style="background:var(--ae-border);">
                                <div class="h-full rounded-full" style="width:{{ $pctLow }}%;background:{{ $low->stock <= 0 ? 'var(--ae-danger)' : 'var(--ae-warn)' }};"></div>
                            </div>
                        </div>
                        <a href="{{ route('scan.index', ['barcode' => $low->barcode, 'mode' => 'in']) }}"
                           class="ae-btn-secondary px-3 py-1.5 rounded-lg text-[11.5px] shrink-0 whitespace-nowrap">
                            Tambah Stok
                        </a>
                    </div>
                @endforeach

                @if ($overdueHandovers->isEmpty() && $lowStockItems->isEmpty())
                    <div class="p-6 rounded-xl text-center" style="background:var(--ae-ok-soft);border:1px solid var(--ae-border);">
                        <div class="text-sm font-bold" style="color:var(--ae-ok);">Operasional Gudang Terkendali Penuh</div>
                        <p class="text-xs mt-1" style="color:var(--ae-text-2);">Tidak ada BAST terlambat dan seluruh stok berada di atas batas minimum.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ROW 3: DENAH ZONA RAK GUDANG INTERAKTIF + AKTIVITAS TERKINI LIVE SYNC -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
        <!-- Left (5 cols): Denah Zona Rak + Kesehatan Fisik -->
        <div class="xl:col-span-5 ae-panel flex flex-col justify-between">
            <div class="px-6 py-4 flex items-center justify-between gap-2" style="border-bottom:1px solid var(--ae-border);">
                <div>
                    <h3 class="text-[15.5px] font-bold" style="color:var(--ae-text);">Denah Zona Rak Gudang</h3>
                    <p class="text-xs mt-0.5" style="color:var(--ae-muted);">Klik zona rak untuk inspeksi barang &amp; akses cepat</p>
                </div>
                <a href="{{ route('items.index') }}" class="text-xs font-bold hover:underline" style="color:var(--ae-accent);">Semua Barang</a>
            </div>

            <div class="p-5 space-y-4">
                @if ($rackGroups->count() > 0)
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach ($rackGroups->take(6) as $idx => $rack)
                            <button type="button"
                                    onclick='selectAeroRack(@json($rack), this)'
                                    class="aero-rack-tile text-left p-3.5 rounded-xl cursor-pointer transition-all"
                                    style="background:{{ $idx === 0 ? 'var(--ae-accent-soft)' : 'var(--ae-surface-2)' }};border:1px solid {{ $idx === 0 ? 'var(--ae-accent)' : 'var(--ae-border)' }};">
                                <div class="font-mono-code text-[11px] font-bold truncate" style="color:var(--ae-accent);">{{ $rack['location'] }}</div>
                                <div class="text-xs sm:text-sm font-bold mt-0.5 truncate" style="color:var(--ae-text);">{{ $rack['primary_name'] }}</div>
                                <div class="flex items-center justify-between text-[11px] mt-2" style="color:var(--ae-muted);">
                                    <span>{{ $rack['items_count'] }} SKU</span>
                                    <strong style="color:var(--ae-text);">{{ $rack['total_stock'] }} {{ $rack['primary_unit'] }}</strong>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <!-- Panel Inspeksi Cepat Rak Terpilih -->
                    <div class="p-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                         style="background:var(--ae-surface-2);border:1px solid var(--ae-border-strong);">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span id="aero-insp-loc" class="font-mono-code text-[10.5px] font-bold px-2 py-0.5 rounded" style="background:var(--ae-accent-soft);color:var(--ae-accent);">{{ $firstRack['location'] }}</span>
                                <strong id="aero-insp-name" class="text-xs sm:text-sm font-bold truncate" style="color:var(--ae-text);">{{ $firstRack['primary_name'] }}</strong>
                            </div>
                            <div class="text-[11px] mt-1 truncate" style="color:var(--ae-text-2);">
                                <span id="aero-insp-bc" class="font-mono-code">{{ $firstRack['primary_barcode'] }}</span> •
                                <span id="aero-insp-brand">{{ $firstRack['primary_brand'] }}</span> •
                                <strong id="aero-insp-stock" style="color:var(--ae-ok);">{{ $firstRack['total_stock'] }} {{ $firstRack['primary_unit'] }}</strong>
                                (<span id="aero-insp-status">{{ $firstRack['primary_status'] }}</span>)
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a id="aero-insp-scan" href="{{ $firstRack['scan_url'] }}" class="ae-btn-primary px-3 py-1.5 rounded-lg text-[11.5px]">Scan</a>
                            <a id="aero-insp-card" href="{{ $firstRack['stock_card_url'] }}" target="_blank" class="ae-btn-secondary px-3 py-1.5 rounded-lg text-[11.5px]">Kartu Stok</a>
                        </div>
                    </div>
                @else
                    <div class="p-6 rounded-xl text-center text-xs" style="background:var(--ae-surface-2);color:var(--ae-muted);">
                        Belum ada data rak penyimpanan.
                    </div>
                @endif

                <!-- Bar Kesehatan Fisik Inventaris -->
                <div class="pt-3" style="border-top:1px solid var(--ae-border);">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="font-semibold" style="color:var(--ae-text-2);">Kesehatan fisik inventaris</span>
                        <span class="ae-num font-bold" style="color:var(--ae-text);">
                            {{ $stats['condition_baik'] }} Baik • {{ $stats['condition_rusak_ringan'] }} Ringan • {{ $stats['condition_rusak_berat'] }} Berat
                        </span>
                    </div>
                    <div class="flex h-2 rounded-full overflow-hidden gap-0.5" style="background:var(--ae-border);">
                        <div style="width:{{ $baikPct }}%;background:var(--ae-ok);"></div>
                        @if ($rusakRinganPct > 0)
                            <div style="width:{{ $rusakRinganPct }}%;background:var(--ae-warn);"></div>
                        @endif
                        @if ($rusakBeratPct > 0)
                            <div style="width:{{ $rusakBeratPct }}%;background:var(--ae-danger);"></div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right (7 cols): Aktivitas Mutasi & Piket Terbaru -->
        <div class="xl:col-span-7 ae-panel flex flex-col justify-between">
            <div class="px-6 py-4 flex items-center justify-between gap-2" style="border-bottom:1px solid var(--ae-border);">
                <div>
                    <h3 class="text-[15.5px] font-bold" style="color:var(--ae-text);">Aktivitas Terkini — Semua Zona</h3>
                    <p class="text-xs mt-0.5" style="color:var(--ae-muted);">Riwayat scan barcode &amp; serah terima terbaru</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-mono-code text-[11px] font-bold" style="color:var(--ae-ok);">● LIVE SYNC</span>
                    <a href="{{ route('reports.index') }}" class="text-xs font-bold hover:underline" style="color:var(--ae-accent);">Laporan</a>
                </div>
            </div>

            <div class="p-6 divide-y" style="border-color:var(--ae-border);">
                @forelse ($recentMovements->take(6) as $mov)
                    <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3.5" style="border-color:var(--ae-border);">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-9 h-9 rounded-[9px] flex items-center justify-center text-sm font-bold shrink-0"
                                 style="background:{{ $mov->movement_type === 'in' ? 'var(--ae-ok-soft)' : 'var(--ae-accent-soft)' }};color:{{ $mov->movement_type === 'in' ? 'var(--ae-ok)' : 'var(--ae-accent)' }};">
                                {{ $mov->movement_type === 'in' ? '↓' : '↑' }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs sm:text-sm font-bold truncate" style="color:var(--ae-text);">
                                    {{ $mov->item?->name ?? 'Barang Terhapus' }}
                                </div>
                                <div class="text-xs truncate mt-0.5" style="color:var(--ae-muted);">
                                    {{ $mov->item?->storage_location ?: 'Gudang Utama' }} • Petugas: {{ $mov->user?->name ?? 'Sistem' }}
                                </div>
                            </div>
                        </div>

                        <div class="text-right shrink-0">
                            <div class="ae-num text-sm font-bold" style="color:{{ $mov->movement_type === 'in' ? 'var(--ae-ok)' : 'var(--ae-text)' }};">
                                {{ $mov->movement_type === 'in' ? '+' : '-' }}{{ $mov->quantity }} {{ $mov->item?->unit ?? 'unit' }}
                            </div>
                            <div class="text-[11px]" style="color:var(--ae-muted);">
                                {{ $mov->scanned_at?->format('d/m H:i') }} WIB
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs" style="color:var(--ae-muted);">
                        Belum ada aktivitas mutasi barang yang tercatat hari ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
