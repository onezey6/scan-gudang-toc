<?php

namespace App\Services;

use App\Models\HandoverDocument;
use App\Models\Item;
use App\Models\StockMovement;

class CodeGeneratorService
{
    /**
     * Generate kode barang sekuensial (MAX + 1): BRG-YYYYMM-XXX
     */
    public static function nextItemCode(?string $period = null): string
    {
        $ym = $period ?: now()->format('Ym');
        $prefix = "BRG-{$ym}-";

        $lastCode = Item::withTrashed()
            ->where('item_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('item_code')
            ->value('item_code');

        $nextNum = 1;
        if ($lastCode && preg_match('/-(\d+)$/', $lastCode, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        while (Item::withTrashed()->where('item_code', $candidate)->exists()) {
            $nextNum++;
            $candidate = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    /**
     * Generate nilai Barcode unik (12 digit Code-128 / EAN-style): 899YYYYMMXXX
     */
    public static function nextBarcodeValue(?string $period = null): string
    {
        $ym = $period ?: now()->format('Ym');
        $prefix = "899{$ym}";

        $lastBarcode = Item::withTrashed()
            ->where('barcode', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('barcode')
            ->value('barcode');

        $nextNum = 1;
        if ($lastBarcode && str_starts_with($lastBarcode, $prefix)) {
            $suffix = substr($lastBarcode, strlen($prefix));
            if (is_numeric($suffix)) {
                $nextNum = ((int) $suffix) + 1;
            }
        }

        $candidate = $prefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        while (Item::withTrashed()->where('barcode', $candidate)->exists()) {
            $nextNum++;
            $candidate = $prefix . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    /**
     * Generate nomor referensi scan: SCN-IN-YYYYMMDD-XXX atau SCN-OUT-YYYYMMDD-XXX
     */
    public static function nextScanReference(string $movementType): string
    {
        $typeCode = strtoupper($movementType) === 'OUT' ? 'OUT' : 'IN';
        $ymd = now()->format('Ymd');
        $prefix = "SCN-{$typeCode}-{$ymd}-";

        $lastRef = StockMovement::where('reference_no', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('reference_no')
            ->value('reference_no');

        $nextNum = 1;
        if ($lastRef && preg_match('/-(\d+)$/', $lastRef, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        while (StockMovement::where('reference_no', $candidate)->exists()) {
            $nextNum++;
            $candidate = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    /**
     * Generate nomor dokumen Berita Acara: BAST-YYYYMM-XXX atau BAP-YYYYMM-XXX
     */
    public static function nextHandoverNumber(string $docType): string
    {
        $typeCode = strtolower($docType) === 'bap' ? 'BAP' : 'BAST';
        $ym = now()->format('Ym');
        $prefix = "{$typeCode}-{$ym}-";

        $lastDoc = HandoverDocument::withTrashed()
            ->where('document_no', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('document_no')
            ->value('document_no');

        $nextNum = 1;
        if ($lastDoc && preg_match('/-(\d+)$/', $lastDoc, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }

        $candidate = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        while (HandoverDocument::withTrashed()->where('document_no', $candidate)->exists()) {
            $nextNum++;
            $candidate = $prefix . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    /**
     * Generate nomor Dasar Surat Perintah / No. Sprin otomatis:
     * Format: Sprin/XXX/ROMAWI_BULAN/LOG.TOC/TAHUN (melanjutkan nomor bulan & tahun terkait, atau mulai 001 jika belum ada).
     */
    public static function nextReferenceLetterNumber(?\Carbon\CarbonInterface $date = null): string
    {
        $targetDate = $date ?? now();
        $romanMonths = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $romanMonth = $romanMonths[(int) $targetDate->format('n')] ?? 'I';
        $year = $targetDate->format('Y');
        $suffix = "/{$romanMonth}/LOG.TOC/{$year}";

        $existingNumbers = HandoverDocument::withTrashed()
            ->where('reference_letter_no', 'like', 'Sprin/%' . $suffix)
            ->lockForUpdate()
            ->pluck('reference_letter_no');

        $maxNum = 0;
        foreach ($existingNumbers as $val) {
            if (preg_match('/^Sprin\/(\d+)\//i', (string) $val, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $maxNum + 1;
        $candidate = 'Sprin/' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT) . $suffix;

        while (HandoverDocument::withTrashed()->where('reference_letter_no', $candidate)->exists()) {
            $nextNum++;
            $candidate = 'Sprin/' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT) . $suffix;
        }

        return $candidate;
    }
}
