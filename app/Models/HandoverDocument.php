<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HandoverDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'document_no',
        'document_type',
        'loan_type',
        'item_status_target',
        'related_bast_id',
        'document_date',
        'purpose',
        'reference_letter_no',
        'operation_location',
        'expected_return_date',
        'user_id',
        'first_party_name',
        'first_party_nip',
        'first_party_title',
        'first_party_unit',
        'second_party_name',
        'second_party_nip',
        'second_party_title',
        'second_party_unit',
        'second_party_phone',
        'status',
        'last_wa_reminder_at',
        'wa_reminder_count',
        'last_wa_reminder_status',
        'sync_stock',
        'first_party_signature',
        'second_party_signature',
        'notes',
        'terms_conditions',
        'approver_name',
        'approver_nip',
        'approver_title',
    ];

    protected function casts(): array
    {
        return [
            'document_date' => 'date',
            'expected_return_date' => 'date',
            'last_wa_reminder_at' => 'datetime',
            'sync_stock' => 'boolean',
        ];
    }

    public static function loanTypeOptions(): array
    {
        return [
            'pinjam_pakai' => 'Pinjam Pakai Operasional',
            'operasional_khusus' => 'Penugasan / Operasi Khusus',
            'inventaris_unit' => 'Penyerahan Inventaris Unit',
            'perawatan' => 'Perawatan / Kalibrasi / Perbaikan',
        ];
    }

    public static function defaultBorrowingTerms(): string
    {
        return "1. KEPERLUAN KEDINASAN: Barang inventaris logistik yang diserahterimakan hanya dipergunakan untuk kepentingan dinas/operasional sesuai keperluan yang tercantum dalam Berita Acara ini.\n"
            . "2. TANGGUNG JAWAB PEMELIHARAAN: PIHAK KEDUA (Peminjam) bertanggung jawab penuh menjaga keamanan, kebersihan fisik, keutuhan stiker barcode, nomor seri, serta kelengkapan aksesoris barang selama masa peminjaman.\n"
            . "3. LARANGAN PEMINDAHTANGANAN: Dilarang keras memindahtangankan, meminjamkan ulang kepada pihak lain, atau mengubah spesifikasi teknis barang tanpa persetujuan tertulis dari Kepala Logistik / Komandan Unit.\n"
            . "4. KEWAJIBAN PENGAMANAN & PELAPORAN INSIDEN: Apabila terjadi kerusakan fungsi, cacat fisik, atau kehilangan barang, PIHAK KEDUA wajib melaporkan secara tertulis kepada Tim Logistik paling lambat 1x24 jam sejak kejadian.\n"
            . "5. GANTI RUGI & TANGGUNG JAWAB DISIPLIN: Kerusakan atau kehilangan akibat kelalaian operasional, kelalaian penyimpanan, atau penyalahgunaan menjadi tanggung jawab penuh PIHAK KEDUA untuk memperbaiki atau mengganti barang yang setara sesuai ketentuan kedinasan yang berlaku.\n"
            . "6. KETENTUAN PENGEMBALIAN TEPAT WAKTU: Barang wajib dikembalikan ke Gudang Logistik sesuai batas waktu pengembalian yang ditetapkan atau segera setelah giat/operasi selesai, disertai pemeriksaan fisik bersama dan penerbitan Berita Acara Pengembalian (BAP).";
    }

    public static function defaultReturnTerms(): string
    {
        return "1. PEMERIKSAAN & VERIFIKASI FISIK: Seluruh barang inventaris yang diserahkan kembali telah diperiksa secara fisik, fungsi kelistrikan/mekanikal, keutuhan label barcode, dan kelengkapan aksesoris oleh Petugas Gudang Logistik (PIHAK KEDUA).\n"
            . "2. KESESUAIAN KONDISI BARANG: Kondisi barang saat diterima kembali dinyatakan sesuai dengan catatan hasil pemeriksaan fisik (Baik/Lengkap, Rusak Ringan, atau Rusak Berat) sebagaimana tercantum dalam rincian Berita Acara Pengembalian ini.\n"
            . "3. PELEPASAN TANGGUNG JAWAB OPERASIONAL: Dengan ditandatanganinya Berita Acara Pengembalian (BAP) ini, tanggung jawab penguasaan operasional barang dari PIHAK PERTAMA (Pengembali) dinyatakan telah selesai dan beralih kembali sepenuhnya kepada Gudang Logistik TOC.\n"
            . "4. TINDAK LANJUT KERUSAKAN / KEKURANGAN: Apabila ditemukan catatan kerusakan atau kekurangan aksesoris pada dokumen ini, PIHAK PERTAMA tetap berkewajiban menyelesaikan berita acara tindak lanjut perbaikan/penggantian sesuai ketentuan disiplin kedinasan.\n"
            . "5. PENGARSIPAN & PEMUTAKHIRAN STOK: Dokumen Berita Acara Pengembalian (BAP) ini menjadi dasar sah mutasi pengembalian barang ke dalam stok penyimpanan aktif ('sedia') serta penutupan status dokumen BAST terkait.";
    }

    public static function defaultTermsAndConditions(?string $type = 'bast'): string
    {
        return $type === 'bap' ? self::defaultReturnTerms() : self::defaultBorrowingTerms();
    }

    public function getLoanTypeLabelAttribute(): string
    {
        return self::loanTypeOptions()[$this->loan_type ?? 'pinjam_pakai'] ?? 'Pinjam Pakai Operasional';
    }

    public function getIsOverdueAttribute(): bool
    {
        if ($this->document_type !== 'bast' || $this->status !== 'active' || empty($this->expected_return_date)) {
            return false;
        }

        return $this->expected_return_date->startOfDay()->lt(now()->startOfDay());
    }

    public function getDaysOverdueAttribute(): int
    {
        if (!$this->is_overdue) {
            return 0;
        }

        return max(1, (int) $this->expected_return_date->startOfDay()->diffInDays(now()->startOfDay()));
    }

    public function getWasRemindedTodayAttribute(): bool
    {
        return $this->last_wa_reminder_at !== null && $this->last_wa_reminder_at->isToday();
    }

    /**
     * Susun teks pesan pengingat WA kedinasan untuk BAST (H-1, Hari-H, atau Terlambat).
     */
    public function buildWhatsappReminderMessage(): string
    {
        $this->loadMissing('items.item');

        $itemNames = $this->items->map(function ($it) {
            return ($it->item->name ?? 'Barang') . ' (' . $it->quantity . ' ' . ($it->item->unit ?? 'Unit') . ')';
        })->implode(', ');

        $tglKembali = $this->expected_return_date ? $this->expected_return_date->format('d/m/Y') : '-';
        $daysOverdue = $this->days_overdue;
        $variant = ((int) $this->wa_reminder_count + (int) $this->id) % 5;

        $greetings = [
            "Yth. Bpk/Ibu *{$this->second_party_name}*,",
            "Selamat bertugas, Bpk/Ibu *{$this->second_party_name}*.",
            "Izin menginformasikan, Bpk/Ibu *{$this->second_party_name}*.",
            "Pemberitahuan resmi untuk Bpk/Ibu *{$this->second_party_name}*.",
            "Halo Bpk/Ibu *{$this->second_party_name}*, salam hormat.",
        ];

        $closings = [
            "Terima kasih atas perhatian dan kerja samanya.",
            "Mohon konfirmasinya setelah barang diserahkan ke petugas piket gudang.",
            "Atas perhatian dan tanggung jawabnya kami ucapkan terima kasih.",
            "Silakan koordinasikan pengembalian dengan petugas logistik TOC hari ini.",
            "Terima kasih atas ketertiban administrasi inventaris TOC.",
        ];

        if ($daysOverdue > 0) {
            $nextCount = (int) $this->wa_reminder_count + 1;
            $urgentTag = $nextCount > 1 ? " *(Pengingat ke-{$nextCount})*" : '';
            $statusLine = "- Status: *Terlambat {$daysOverdue} Hari*{$urgentTag}\n- Batas Kembali: {$tglKembali}";

            $overdueActions = [
                "Mohon untuk *segera* mengembalikan barang tersebut ke Gudang Logistik TOC agar dapat dilakukan pengecekan fisik dan penerbitan BAP pengembalian.",
                "Batas waktu pinjam pakai telah terlewati. Harap segera menyerahkan barang kembali ke Gudang Logistik TOC untuk pencatatan BAP.",
                "Barang inventaris di atas tercatat masih berada di luar gudang melewati jadwal kembali. Mohon segera dikembalikan ke piket Logistik TOC.",
                "Untuk kelancaran kesiapan operasional unit, dimohon segera mengembalikan perlengkapan tersebut ke Gudang TOC guna penerbitan BAP resmi.",
                "Tercatat keterlambatan {$daysOverdue} hari untuk dokumen ini. Mohon segera dibawa kembali ke Gudang Logistik TOC hari ini.",
            ];
            $actionLine = $overdueActions[$variant];
        } elseif ($this->expected_return_date && $this->expected_return_date->isToday()) {
            $statusLine = "- Batas Waktu: *Hari Ini ({$tglKembali})*";
            $actionLine = "Hari ini merupakan batas waktu pengembalian barang tersebut. Mohon untuk mengembalikan barang ke Gudang Logistik TOC guna penerbitan Berita Acara Pengembalian (BAP).";
        } else {
            $statusLine = "- Batas Waktu: *Besok / {$tglKembali}*";
            $actionLine = "Ini adalah pengingat awal agar barang dapat dipersiapkan untuk dikembalikan tepat waktu ke Gudang Logistik TOC sesuai jadwal.";
        }

        return "{$greetings[$variant]}\n\n"
            . "Tim *Logistik TOC* menyampaikan status peminjaman barang kedinasan dokumen *{$this->document_no}*:\n"
            . "- Barang: {$itemNames}\n"
            . "{$statusLine}\n\n"
            . "{$actionLine}\n\n"
            . "{$closings[$variant]}\n_logistiktocbot — Sistem Inventaris LOGISTIK.TOC_";
    }

    public function getWhatsappReminderUrlAttribute(): ?string
    {
        if (empty($this->second_party_phone)) {
            return null;
        }

        $phone = preg_replace('/[^0-9]/', '', $this->second_party_phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return "https://wa.me/{$phone}?text=" . rawurlencode($this->buildWhatsappReminderMessage());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function relatedBast(): BelongsTo
    {
        return $this->belongsTo(self::class, 'related_bast_id');
    }

    public function returnDocuments(): HasMany
    {
        return $this->hasMany(self::class, 'related_bast_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(HandoverItem::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(HandoverPhoto::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
