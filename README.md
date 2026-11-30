# Prototype ERP Terintegrasi PT Megah Abadi

Prototype web ERP untuk manufaktur perhiasan emas dan perak. Modul **MM, SD, PP, FI, CO** memakai satu basis data dan terhubung lewat **4 integrasi**:

| # | Integrasi | Pemicu → efek otomatis | Kode |
|---|---|---|---|
| I1 | SD → PP | VA01 cek stok FG; kekurangan menjadi planned order di MD04 | `SalesOrderCreated` → `PlanProductionForSalesOrder` |
| I2 | PP → MM / CO | Release production order memecah BOM; komponen kurang menjadi PR. CO15 mengeluarkan komponen (261), memasukkan FG dengan lot (101), dan mencatat biaya ke order dan CC-PROD | `ProductionOrderReleased`, `ProductionOrderConfirmed` |
| I3 | MM → FI / CO | MIGO: Dr Persediaan / Cr GR-IR. MIRO: Dr GR-IR + PPN / Cr Hutang. F-53 bayar. FB60 wajib cost center | `GoodsReceiptPosted`, `InvoiceReceiptPosted` |
| I4 | SD → FI | VL02N PGI: Dr HPP / Cr Persediaan FG. VF01: Dr Piutang / Cr Pendapatan + PPN Keluaran. F-28 terima bayar | `GoodsIssuePosted`, `BillingDocumentCreated` |

Stack: Laravel 11 (PHP 8.2+), MySQL/MariaDB (XAMPP), Blade + Bootstrap 5 dan Bootstrap Icons lewat CDN. **Tidak perlu npm.**

---

## 1. Yang perlu disiapkan

- **XAMPP** dengan PHP 8.2 atau lebih baru (cek: `php -v`). Nyalakan **Apache** (opsional) dan **MySQL** dari XAMPP Control Panel.
- **Composer** (https://getcomposer.org/download/).
- Koneksi internet saat membuka aplikasi (Bootstrap, ikon, font, dan JsBarcode diambil dari CDN).

Pastikan ekstensi berikut aktif di `C:\xampp\php\php.ini` (hapus tanda `;` di depannya kalau ada): `extension=pdo_mysql`, `extension=mbstring`, `extension=openssl`, `extension=fileinfo`, `extension=intl`, `extension=zip`.

## 2. Cara menjalankan

Buka terminal (CMD/PowerShell) di folder `prototype`:

```bash
composer install
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama **`erp_megah_abadi`** lewat phpMyAdmin (http://localhost/phpmyadmin), atau biarkan Laravel menanyakannya saat migrate. Setting bawaan `.env` sudah cocok dengan XAMPP (`root` tanpa password, port 3306). Lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Buka **http://127.0.0.1:8000**.

**Cadangan tanpa migrate:** impor `database/sql/erp_megah_abadi.sql` di phpMyAdmin (tab Import). File itu berisi tabel dan data awal yang sama dengan hasil `migrate --seed`.

## 3. Login

Layar login meniru SAP Log On: **Client `100`**, User, Password, Language. Semua user demo memakai password **`megah123`**.

| User | Peran | Menu yang terlihat |
|---|---|---|
| `ADMIN` | Semua modul | Semua T-code, pengaturan PPN, reset demo |
| `SALES-01` | SD | VA01, VA03, VL01N, VF01, VF03, XD03, FBL5N |
| `PPIC-01` | PP | CS03, MD04, CO01, CO03, CO15, ME53N |
| `PURCH-01` | MM pembelian | ME53N, ME21N, ME23N, MIRO, FBL1N, XK03 |
| `WH-01` | Gudang | MIGO, MMBE, MB51, VL01N, VL02N |
| `FIN-01` | FI | MIRO, FB60, FBL1N, F-53, FBL5N, F-28, FB03, F.01 |
| `CTRL-01` | CO | KS01, KS03, KP06, KSB1, S_ALR_87013611, KKBC_ORD, KE5Z |

Kolom T-code di header menerima `VA01`, `/nVA01` (layar yang sama), `/oVA01` (jendela baru), dan `/n` (kembali ke dashboard). Bintang di sebelah kolom T-code menambah atau menghapus Favorites. Header menampilkan user, tanggal, dan jam WIB.

## 4. Skenario demo (8 langkah)

Kondisi awal: emas RM-1001 10 g, paduan 10 g, zirkonia 50 pcs, kotak 100 pcs, stok FG-3001 = 0.

1. **SALES-01 · VA01**: SO untuk CUST-01, FG-3001 × 10. Stok FG kosong, jadi status SO *Menunggu Produksi* dan planned order 10 pcs terbentuk (I1).
2. **PPIC-01 · MD04** → tombol *Konversi ke production order* → **CO01** → *Release & simpan*. Kebutuhan emas 22,97 g sedangkan stok 10 g, jadi PR emas 12,97 g dibuat otomatis (I2).
3. **PURCH-01 · ME53N** → *Buat PO* → **ME21N** (13 g ke VEND-01). **WH-01 · MIGO**: masukkan nomor PO lalu *Post*. Lot RM dibuat dan jurnal persediaan terbentuk (I3).
4. **FIN-01 · MIRO**: masukkan nomor PO, klik *Isi amount sesuai GR + PPN*, *Post* (balance harus 0). Cek **FBL1N**, lalu **F-53** pilih open item dan *Post* (I3).
5. **PPIC-01 · CO15**: pilih production order, centang QC kadar, berat, visual, lalu *Simpan konfirmasi*. Komponen keluar, FG-3001 masuk 10 pcs dengan lot yang menyimpan nomor SPK, biaya tercatat di CO (I2).
6. **WH-01 · VL01N**: masukkan nomor SO, *Simpan delivery* (lot dipilih FIFO atau scan). **VL02N**: *Post Goods Issue*. Jurnal HPP terbentuk (I4).
7. **SALES-01 · VF01**: *Buat billing*. **FIN-01 · F-28**: pilih open item customer, *Post*. Status SO menjadi *Completed* (I4).
8. **FIN-01 · FB60**: invoice ATK VEND-04 ke CC-ADM. **CTRL-01 · S_ALR_87013611** dan **Dashboard** menampilkan semua efeknya.

Hasil yang bisa dicek: **F.01** menunjukkan jurnal seimbang dan selisih neraca Rp 0, stok emas tersisa 0,03 g di **MMBE**, open item AR = 0 di **FBL5N**, dan **Document Flow** SO 1000001 menampilkan seluruh rantai SO → planned order → production order → PR → PO → GR → invoice → pembayaran, serta delivery → PGI → billing → pembayaran, lengkap dengan dokumen FI dan CO.

**Reset demo:** login `ADMIN` → menu *Pengaturan & Reset* (T-code `SPRO`) → ketik `RESET`. Sama dengan `php artisan migrate:fresh --seed`.

## 5. Struktur kode

```
app/
  Events/            7 event integrasi (SalesOrderCreated, ProductionOrderReleased, ...)
  Listeners/         8 listener: jurnal FI/CO, PR otomatis, planned order, update SO
  Services/          Logika bisnis; setiap posting dibungkus DB::transaction
    NumberRangeFactory.php   pola Factory: nomor dokumen ala SAP dan nomor lot
    InventoryService.php     stok per gudang & lot, moving average price
    PostingService.php       jurnal FI (wajib seimbang) dan dokumen CO
    MrpService.php           cek ketersediaan, MD04, BOM explosion, PR otomatis
    SalesService.php         VA01, VL01N, VL02N, VF01
    PurchasingService.php    ME21N, MIGO, MIRO
    ProductionService.php    CO01, release, CO15 + QC
    FinanceService.php       FB60, F-53, F-28
    DocumentFlowService.php  document flow lintas modul
  Support/IntegrationLog.php pola Singleton: pesan integrasi di status bar
  Http/Controllers/{MM,SD,PP,FI,CO}/   controller tipis per modul
  Http/Requests/     Form Request dengan pesan galat berbahasa Indonesia
  Http/Middleware/CheckTcode.php       hak akses per T-code dan peran
  Models/            42 model Eloquent dengan relasi document flow
config/erp.php       peta T-code → route, modul, dan peran (menu Easy Access)
database/migrations  6 migrasi (organisasi, master, MM, SD, PP, FI/CO)
database/seeders     data PT Megah Abadi (struktur org, COA, material, BOM, partner, user, saldo awal)
database/sql         ekspor .sql cadangan
resources/views      Blade per modul, layout sidebar navy, komponen kartu/KPI/progress
tests/Feature/SkenarioDemoTest.php   uji otomatis 8 langkah skenario demo
```

Uji otomatis (opsional, memakai SQLite in-memory, tidak menyentuh database demo; butuh ekstensi `pdo_sqlite`):

```bash
php artisan test
```

## 6. Nomor dokumen

| Dokumen | Contoh | Dokumen | Contoh |
|---|---|---|---|
| Sales Order | 1000001 | Purchase Requisition | 10000001 |
| Planned Order | PLO-000001 | Purchase Order | 4500000001 |
| Production Order | PRD1000001 | Material Document | 5000000001 |
| Outbound Delivery | 80000001 | Invoice (MIRO/FB60) | 5100000001 |
| Billing | 90000001 | Dokumen FI | 100000001 |
| Konfirmasi | CNF000001 | Dokumen CO | 200000001 |
| Lot | RM-2611-0001, FG-2611-0002 | | |

## 7. Catatan dan batasan

- Akun **390000 Modal / Saldo Awal** ditambahkan sebagai lawan saldo awal persediaan dan bank (Rp 500 juta) supaya neraca seimbang sejak awal.
- Harga RM/SC memakai moving average; nilai FG = biaya aktual production order (bahan + ongkos produksi).
- PPN memakai tarif umum (default 11%, bisa diubah di `SPRO`). Aturan PPN khusus perhiasan emas tidak dihitung (dicatat di blueprint VI.3).
- Storno/pembatalan dokumen belum tersedia; untuk mengulang demo gunakan Reset.
- Semua harga adalah data demo, bukan harga pasar.
