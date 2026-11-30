<?php

/*
|--------------------------------------------------------------------------
| Peta T-code -> route (menu Easy Access + kolom T-code ala SAP GUI)
|--------------------------------------------------------------------------
| roles: peran yang boleh membuka T-code ('*' = semua user login). ADMIN selalu boleh.
| module & group: dipakai untuk menyusun menu sidebar.
*/

return [
    'modules' => [
        'MM' => ['label' => 'Materials Management', 'icon' => 'bi-box-seam'],
        'SD' => ['label' => 'Sales & Distribution', 'icon' => 'bi-bag-check'],
        'PP' => ['label' => 'Production Planning', 'icon' => 'bi-gear-wide-connected'],
        'FI' => ['label' => 'Financial Accounting', 'icon' => 'bi-journal-text'],
        'CO' => ['label' => 'Controlling', 'icon' => 'bi-pie-chart'],
        'TOOLS' => ['label' => 'Alat Bantu', 'icon' => 'bi-tools'],
    ],

    'tcodes' => [
        // ---------------- MM
        'MM03' => ['label' => 'Tampilkan Material', 'route' => 'mm.materials.index', 'module' => 'MM', 'group' => 'Master Data', 'roles' => ['*']],
        'XK03' => ['label' => 'Tampilkan Vendor', 'route' => 'mm.vendors.index', 'module' => 'MM', 'group' => 'Master Data', 'roles' => ['PURCH', 'FIN', 'WH']],
        'ME53N' => ['label' => 'Purchase Requisition', 'route' => 'mm.pr.index', 'module' => 'MM', 'group' => 'Pembelian', 'roles' => ['PURCH', 'PPIC']],
        'ME21N' => ['label' => 'Buat Purchase Order', 'route' => 'mm.po.create', 'module' => 'MM', 'group' => 'Pembelian', 'roles' => ['PURCH']],
        'ME23N' => ['label' => 'Tampilkan Purchase Order', 'route' => 'mm.po.index', 'module' => 'MM', 'group' => 'Pembelian', 'roles' => ['PURCH', 'WH', 'FIN']],
        'MIGO' => ['label' => 'Goods Receipt (GR)', 'route' => 'mm.migo', 'module' => 'MM', 'group' => 'Gudang', 'roles' => ['WH']],
        'MMBE' => ['label' => 'Stock Overview per Lot', 'route' => 'mm.stock', 'module' => 'MM', 'group' => 'Gudang', 'roles' => ['*']],
        'MB51' => ['label' => 'Daftar Dokumen Material', 'route' => 'mm.matdoc.index', 'module' => 'MM', 'group' => 'Gudang', 'roles' => ['WH', 'PURCH', 'PPIC', 'FIN', 'CTRL']],
        'MIRO' => ['label' => 'Invoice Logistik', 'route' => 'mm.miro', 'module' => 'MM', 'group' => 'Verifikasi Invoice', 'roles' => ['FIN', 'PURCH']],

        // ---------------- SD
        'XD03' => ['label' => 'Tampilkan Customer', 'route' => 'sd.customers.index', 'module' => 'SD', 'group' => 'Master Data', 'roles' => ['SALES', 'FIN']],
        'VA01' => ['label' => 'Buat Sales Order', 'route' => 'sd.so.create', 'module' => 'SD', 'group' => 'Penjualan', 'roles' => ['SALES']],
        'VA03' => ['label' => 'Tampilkan Sales Order', 'route' => 'sd.so.index', 'module' => 'SD', 'group' => 'Penjualan', 'roles' => ['SALES', 'WH', 'FIN', 'PPIC']],
        'VL01N' => ['label' => 'Buat Outbound Delivery', 'route' => 'sd.delivery.create', 'module' => 'SD', 'group' => 'Pengiriman', 'roles' => ['WH', 'SALES']],
        'VL02N' => ['label' => 'Post Goods Issue', 'route' => 'sd.delivery.index', 'module' => 'SD', 'group' => 'Pengiriman', 'roles' => ['WH']],
        'VF01' => ['label' => 'Buat Billing', 'route' => 'sd.billing.create', 'module' => 'SD', 'group' => 'Billing', 'roles' => ['SALES', 'FIN']],
        'VF03' => ['label' => 'Tampilkan Billing', 'route' => 'sd.billing.index', 'module' => 'SD', 'group' => 'Billing', 'roles' => ['SALES', 'FIN']],

        // ---------------- PP
        'CS03' => ['label' => 'Tampilkan BOM', 'route' => 'pp.bom.index', 'module' => 'PP', 'group' => 'Master Data', 'roles' => ['PPIC', 'PURCH', 'CTRL', 'WH']],
        'MD04' => ['label' => 'Stock/Requirements List', 'route' => 'pp.md04', 'module' => 'PP', 'group' => 'MRP', 'roles' => ['PPIC', 'PURCH']],
        'CO01' => ['label' => 'Buat Production Order', 'route' => 'pp.prodorder.create', 'module' => 'PP', 'group' => 'Production Order', 'roles' => ['PPIC']],
        'CO03' => ['label' => 'Tampilkan Production Order', 'route' => 'pp.prodorder.index', 'module' => 'PP', 'group' => 'Production Order', 'roles' => ['PPIC', 'WH', 'CTRL']],
        'CO15' => ['label' => 'QC & Final Confirmation', 'route' => 'pp.co15', 'module' => 'PP', 'group' => 'Production Order', 'roles' => ['PPIC']],

        // ---------------- FI
        'FS00' => ['label' => 'Chart of Accounts', 'route' => 'fi.coa', 'module' => 'FI', 'group' => 'Master Data', 'roles' => ['FIN', 'CTRL']],
        'FB03' => ['label' => 'Tampilkan Dokumen FI', 'route' => 'fi.documents.index', 'module' => 'FI', 'group' => 'Buku Besar', 'roles' => ['FIN', 'CTRL']],
        'F.01' => ['label' => 'Neraca & Laba Rugi', 'route' => 'fi.f01', 'module' => 'FI', 'group' => 'Buku Besar', 'roles' => ['FIN', 'CTRL']],
        'FB60' => ['label' => 'Invoice Vendor Non-Stok', 'route' => 'fi.fb60', 'module' => 'FI', 'group' => 'Hutang (AP)', 'roles' => ['FIN']],
        'FBL1N' => ['label' => 'Open Item Vendor', 'route' => 'fi.fbl1n', 'module' => 'FI', 'group' => 'Hutang (AP)', 'roles' => ['FIN', 'PURCH']],
        'F-53' => ['label' => 'Bayar Vendor', 'route' => 'fi.f53', 'module' => 'FI', 'group' => 'Hutang (AP)', 'roles' => ['FIN']],
        'FBL5N' => ['label' => 'Open Item Customer', 'route' => 'fi.fbl5n', 'module' => 'FI', 'group' => 'Piutang (AR)', 'roles' => ['FIN', 'SALES']],
        'F-28' => ['label' => 'Terima Pembayaran', 'route' => 'fi.f28', 'module' => 'FI', 'group' => 'Piutang (AR)', 'roles' => ['FIN']],

        // ---------------- CO
        'KS03' => ['label' => 'Daftar Cost Center', 'route' => 'co.cc.index', 'module' => 'CO', 'group' => 'Master Data', 'roles' => ['CTRL', 'FIN']],
        'KS01' => ['label' => 'Buat Cost Center', 'route' => 'co.cc.create', 'module' => 'CO', 'group' => 'Master Data', 'roles' => ['CTRL']],
        'KP06' => ['label' => 'Rencana Biaya Cost Center', 'route' => 'co.kp06', 'module' => 'CO', 'group' => 'Perencanaan', 'roles' => ['CTRL']],
        'KSB1' => ['label' => 'Line Item Aktual Cost Center', 'route' => 'co.ksb1', 'module' => 'CO', 'group' => 'Laporan', 'roles' => ['CTRL', 'FIN']],
        'S_ALR_87013611' => ['label' => 'Cost Center: Actual/Plan/Variance', 'route' => 'co.report', 'module' => 'CO', 'group' => 'Laporan', 'roles' => ['CTRL', 'FIN']],
        'KKBC_ORD' => ['label' => 'Analisis Biaya Production Order', 'route' => 'co.orders', 'module' => 'CO', 'group' => 'Laporan', 'roles' => ['CTRL', 'PPIC']],
        'KE5Z' => ['label' => 'Laporan Profit Center', 'route' => 'co.pc', 'module' => 'CO', 'group' => 'Laporan', 'roles' => ['CTRL', 'FIN']],

        // ---------------- Alat bantu
        'DOCFLOW' => ['label' => 'Document Flow', 'route' => 'docflow.index', 'module' => 'TOOLS', 'group' => 'Umum', 'roles' => ['*']],
        'SPRO' => ['label' => 'Pengaturan & Reset Demo', 'route' => 'admin.settings', 'module' => 'TOOLS', 'group' => 'Umum', 'roles' => ['ADMIN']],
    ],
];
