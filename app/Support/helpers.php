<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    /** Format nilai IDR: Rp 1.950.000 */
    function rupiah($value, bool $withSymbol = true): string
    {
        $v = (float) $value;
        $s = number_format(abs($v), 0, ',', '.');

        return ($v < 0 ? '-' : '').($withSymbol ? 'Rp '.$s : $s);
    }
}

if (! function_exists('qty')) {
    /** Format kuantitas: 22,970 */
    function qty($value, int $decimals = 3): string
    {
        return number_format((float) $value, $decimals, ',', '.');
    }
}

if (! function_exists('tgl')) {
    function tgl($date, string $format = 'd.m.Y'): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->format($format);
    }
}
