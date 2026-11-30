@props(['value'])
@php
    $map = [
        'CONFIRMED' => ['Confirmed', ''], 'WAITING_PRODUCTION' => ['Menunggu Produksi', 'amber'],
        'PARTIALLY_DELIVERED' => ['Terkirim Sebagian', 'navy'], 'DELIVERED' => ['Terkirim (PGI)', 'navy'],
        'BILLED' => ['Sudah Ditagih', 'navy'], 'COMPLETED' => ['Completed', ''],
        'CRTD' => ['CRTD · Created', 'gray'], 'REL' => ['REL · Released', 'amber'], 'CNF' => ['CNF', ''], 'TECO' => ['CNF · TECO', ''],
        'OPEN' => ['Terbuka', 'amber'], 'ORDERED' => ['Sudah di-PO', ''], 'CONVERTED' => ['Dikonversi', ''],
        'PARTIAL' => ['GR Sebagian', 'amber'], 'RECEIVED' => ['Diterima', 'navy'], 'INVOICED' => ['Ditagih', 'navy'], 'PAID' => ['Lunas', ''],
        'CREATED' => ['Belum PGI', 'amber'], 'PGI' => ['Goods Issue', 'navy'],
    ];
    [$label, $tone] = $map[$value] ?? [$value, 'gray'];
@endphp
<span class="chip {{ $tone }}">@if($tone === '')<i class="bi bi-check2"></i>@endif {{ $label }}</span>
