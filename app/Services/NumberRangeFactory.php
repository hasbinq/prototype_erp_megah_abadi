<?php

namespace App\Services;

use App\Exceptions\ErpException;
use App\Models\Material;
use App\Models\NumberRange;

/**
 * Pola Factory: satu-satunya tempat yang menerbitkan nomor dokumen (number range ala SAP).
 * Dipanggil di dalam DB::transaction, baris number range dikunci (lockForUpdate)
 * supaya nomor tidak dobel.
 */
class NumberRangeFactory
{
    public const OBJECTS = [
        'PR' => 'Purchase Requisition',
        'PO' => 'Purchase Order',
        'MATDOC' => 'Material Document',
        'INV' => 'Invoice (MIRO/FB60)',
        'SO' => 'Sales Order',
        'DLV' => 'Outbound Delivery',
        'BIL' => 'Billing Document',
        'PLO' => 'Planned Order',
        'PRD' => 'Production Order',
        'CNF' => 'Confirmation',
        'FI' => 'Dokumen FI',
        'CO' => 'Dokumen CO',
    ];

    public static function next(string $object): string
    {
        $range = NumberRange::where('object', $object)->lockForUpdate()->first();
        if (! $range) {
            throw new ErpException("Number range {$object} belum dikonfigurasi.");
        }
        $range->current_number = $range->current_number + 1;
        $range->save();

        $num = $range->pad_length > 0
            ? str_pad((string) $range->current_number, $range->pad_length, '0', STR_PAD_LEFT)
            : (string) $range->current_number;

        return $range->prefix.$num;
    }

    /**
     * Nomor lot otomatis saat GR: <tipe>-<yymm>-<urut>, mis. RM-2611-0001, FG-2611-0001.
     */
    public static function lot(Material $material): string
    {
        $seq = self::next('LOT-'.$material->type);

        return $material->type.'-'.now()->format('ym').'-'.$seq;
    }
}
