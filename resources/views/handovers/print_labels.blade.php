<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Barcode — {{ $handover->document_no }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        @media screen {
            body { background-color: #0B1120; padding: 1.5rem 1rem; }
            .a4-sheet { max-width: 210mm; margin: 0 auto; background: #fff; padding: 10mm; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.4); border-radius: 0.75rem; }
        }
        @media print {
            .no-print { display: none !important; }
            html, body { background: #fff !important; margin: 0 !important; padding: 0 !important; font-size: 10pt !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .a4-sheet { max-width: 100% !important; margin: 0 !important; padding: 0 !important; border: none !important; box-shadow: none !important; border-radius: 0 !important; }
        }
        .font-mono-code { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
        .label-card { page-break-inside: avoid; }
    </style>
</head>
<body>
    <!-- Floating Toolbar (Screen Only) -->
    <div class="no-print max-w-[210mm] mx-auto mb-4 flex items-center justify-between gap-3 bg-slate-900/90 backdrop-blur p-3 rounded-2xl border border-slate-800 text-white shadow-xl">
        <a href="{{ route('handovers.show', $handover) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-700 text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800">
            &larr; Kembali ke Detail {{ strtoupper($handover->document_type) }}
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Semua Label</span>
            </button>
        </div>
    </div>

    <div class="a4-sheet text-slate-900">
        <!-- Header -->
        <div class="text-center mb-4 pb-3 border-b-2 border-slate-800">
            <h1 class="text-sm font-extrabold uppercase tracking-widest">LABEL BARCODE BARANG — {{ strtoupper($handover->document_type) }}</h1>
            <p class="text-xs text-slate-500 font-mono-code mt-1">{{ $handover->document_no }} • {{ $handover->document_date?->format('d/m/Y') }} • Penerima: {{ $handover->second_party_name }}</p>
        </div>

        <!-- Label Grid (3 kolom) -->
        <div class="grid grid-cols-3 gap-3">
            @foreach($handover->items as $hItem)
                @if($hItem->item)
                    @for($i = 0; $i < $hItem->quantity; $i++)
                        <div class="label-card border-2 border-slate-300 rounded-lg p-2.5 text-center bg-white">
                            <div class="text-[8px] font-bold text-slate-400 uppercase tracking-widest font-mono-code">LOGISTIK.TOC</div>
                            <div class="text-[11px] font-extrabold text-slate-900 leading-tight mt-0.5 truncate" title="{{ $hItem->item->name }}">
                                {{ $hItem->item->name }}
                            </div>
                            <div class="flex justify-center my-1.5">
                                <svg class="barcode-label-svg" data-barcode="{{ $hItem->item->barcode }}"></svg>
                            </div>
                            <div class="text-[8px] text-slate-500 font-mono-code font-semibold">
                                {{ $hItem->item->item_code }} • {{ $hItem->item->category?->name ?? 'Umum' }}
                                @if($hItem->item->brand) • {{ $hItem->item->brand }} @endif
                            </div>
                        </div>
                    @endfor
                @endif
            @endforeach
        </div>

        <!-- Footer -->
        <div class="mt-4 pt-2 border-t border-slate-200 text-center">
            <div class="text-[9px] text-slate-400 font-mono-code">
                Total {{ $handover->items->sum('quantity') }} Label • Dicetak {{ date('d/m/Y H:i') }} WIB • {{ $handover->document_no }}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.barcode-label-svg').forEach(function(el) {
                var code = el.getAttribute('data-barcode');
                if (code) {
                    try {
                        JsBarcode(el, code, {
                            format: 'CODE128', width: 1.3, height: 32, fontSize: 10,
                            margin: 2, displayValue: true, textMargin: 1
                        });
                    } catch(e) {
                        el.textContent = code;
                    }
                }
            });
        });
    </script>
</body>
</html>
