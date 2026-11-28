@extends('layouts.app')

@section('title', 'Riwayat Aktivitas — ' . $item->name)
@section('page_title', 'Riwayat Aktivitas: ' . $item->name)
@section('page_subtitle', 'Timeline lengkap mutasi, BAST, BAP, reminder, dan audit barang logistik')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('items.index') }}" class="text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Master Barang
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('items.stock-card', $item) }}" target="_blank"
               class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <span>Kartu Kendali Stok</span>
            </a>
        </div>
    </div>

    {{-- Profil Barang --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $item->item_code }}
                    </span>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold uppercase bg-slate-100 text-slate-600 border border-slate-200">
                        {{ $item->category?->name ?? 'Tanpa Kategori' }}
                    </span>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $item->availability_status === 'sedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $item->availability_label }}
                    </span>
                </div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">{{ $item->name }}</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Barcode: <strong class="font-mono">{{ $item->barcode }}</strong> •
                    Stok: <strong>{{ $item->stock }} {{ $item->unit }}</strong> •
                    Lokasi: {{ $item->storage_location ?: 'Gudang Utama' }}
                </p>
            </div>
            <div class="text-right shrink-0">
                <div class="text-3xl font-extrabold text-emerald-600">{{ $events->count() }}</div>
                <div class="text-xs text-slate-500 font-semibold">Total Aktivitas</div>
            </div>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 sm:p-6">
        <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-700 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Timeline Riwayat Aktivitas
        </h3>

        @if($events->isEmpty())
            <div class="text-center py-8">
                <div class="text-3xl mb-2">📭</div>
                <div class="text-sm font-semibold text-slate-600">Belum ada aktivitas tercatat</div>
                <div class="text-xs text-slate-400 mt-1">Scan barcode ini untuk memulai pencatatan</div>
            </div>
        @else
            <div class="relative">
                {{-- Vertical line --}}
                <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-slate-200"></div>

                <div class="space-y-0">
                    @foreach($events as $event)
                        @php
                            $colorMap = [
                                'emerald' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'ring' => 'ring-emerald-200', 'dot' => 'bg-emerald-500'],
                                'amber'   => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'ring' => 'ring-amber-200', 'dot' => 'bg-amber-500'],
                                'blue'    => ['bg' => 'bg-blue-100', 'text' => 'text-blue-700', 'ring' => 'ring-blue-200', 'dot' => 'bg-blue-500'],
                                'purple'  => ['bg' => 'bg-purple-100', 'text' => 'text-purple-700', 'ring' => 'ring-purple-200', 'dot' => 'bg-purple-500'],
                                'cyan'    => ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-700', 'ring' => 'ring-cyan-200', 'dot' => 'bg-cyan-500'],
                                'rose'    => ['bg' => 'bg-rose-100', 'text' => 'text-rose-700', 'ring' => 'ring-rose-200', 'dot' => 'bg-rose-500'],
                                'slate'   => ['bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'ring' => 'ring-slate-200', 'dot' => 'bg-slate-400'],
                            ];
                            $c = $colorMap[$event['color']] ?? $colorMap['slate'];
                        @endphp
                        <div class="relative flex gap-4 pb-6 pl-12 group">
                            {{-- Timeline dot --}}
                            <div class="absolute left-3 w-4 h-4 rounded-full {{ $c['dot'] }} ring-4 {{ $c['ring'] }} ring-opacity-50 z-10 mt-1.5"></div>

                            {{-- Content --}}
                            <div class="flex-1 p-3.5 rounded-xl {{ $c['bg'] }} border border-{{ $event['color'] }}-200/60 hover:shadow-sm transition-shadow">
                                <div class="flex items-start justify-between gap-2 flex-wrap">
                                    <div class="flex items-center gap-2">
                                        <span class="text-base">{{ $event['icon'] }}</span>
                                        <span class="text-xs font-extrabold {{ $c['text'] }}">{{ $event['title'] }}</span>
                                    </div>
                                    <span class="text-[10px] font-mono font-semibold text-slate-500 shrink-0">
                                        {{ \Carbon\Carbon::parse($event['date'])->format('d/m/Y H:i') }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-700 mt-1.5 font-medium">{{ $event['detail'] }}</div>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-[10px] text-slate-500">
                                        oleh <strong>{{ $event['user'] }}</strong>
                                    </span>
                                    @if($event['link'])
                                        <a href="{{ $event['link'] }}" class="text-[10px] font-bold {{ $c['text'] }} hover:underline">
                                            Lihat Detail →
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
