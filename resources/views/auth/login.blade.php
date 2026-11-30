<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log On · ERP PT Megah Abadi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/erp.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
    <section class="login-art">
        <div class="d-flex align-items-center gap-3">
            <div class="erp-logo"><i class="bi bi-gem"></i></div>
            <div><div class="fw-bold fs-5 text-white">Megah Abadi ERP</div><div class="small" style="color:#94a3b8">Manufaktur perhiasan emas & perak</div></div>
        </div>
        <div>
            <div class="eyebrow" style="color:var(--teal-2)"><i class="bi bi-diagram-3"></i> Prototype ERP terintegrasi</div>
            <h1 class="fw-bold text-white mt-2" style="font-size:2.4rem;letter-spacing:-.02em">Satu data dari pesanan<br>sampai laporan keuangan.</h1>
            <p style="color:#b6c3d6;max-width:520px">Modul MM, SD, PP, FI, dan CO berjalan di satu basis data. Sales order memicu produksi, produksi memicu pembelian, dan setiap pergerakan barang langsung menjadi jurnal.</p>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <span class="chip" style="background:#12305a;color:#99f6e4">I1 SD → PP</span>
                <span class="chip" style="background:#12305a;color:#99f6e4">I2 PP → MM / CO</span>
                <span class="chip" style="background:#12305a;color:#99f6e4">I3 MM → FI / CO</span>
                <span class="chip" style="background:#12305a;color:#99f6e4">I4 SD → FI</span>
            </div>
        </div>
        <div class="small" style="color:#7186a6">© {{ date('Y') }} PT Megah Abadi · Tugas mata kuliah ERP</div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <div class="eyebrow mb-1"><i class="bi bi-shield-lock"></i> SAP Log On</div>
            <h2 class="page-title mb-1">Masuk ke sistem</h2>
            <p class="text-muted small mb-4">Gunakan user sesuai peran Anda. Setiap user hanya melihat menu modulnya.</p>

            @include('partials.statusbar')

            <form method="post" action="{{ route('login.attempt') }}" class="card-erp p-4">
                @csrf
                <div class="sap-field"><label>Client</label><input name="client" class="form-control req mono" value="{{ old('client', '100') }}" maxlength="3" required></div>
                <div class="sap-field"><label>User</label><input name="username" class="form-control req mono text-uppercase" value="{{ old('username') }}" placeholder="mis. SALES-01" required autofocus></div>
                <div class="sap-field"><label>Password</label><input name="password" type="password" class="form-control req" required></div>
                <div class="sap-field"><label>Language</label>
                    <select name="language" class="form-select"><option value="ID">ID · Bahasa Indonesia</option><option value="EN">EN · English</option></select>
                </div>
                <button class="btn btn-navy w-100 mt-2 py-2"><i class="bi bi-box-arrow-in-right me-1"></i> Log On</button>
            </form>

            <div class="card-erp soft mt-3 p-3 small">
                <div class="fw-bold mb-1" style="color:var(--ink)">User demo (password sama, lihat README)</div>
                <div class="d-flex flex-wrap gap-1">
                    @foreach (['ADMIN' => 'semua modul', 'SALES-01' => 'SD', 'PPIC-01' => 'PP', 'PURCH-01' => 'MM', 'WH-01' => 'Gudang', 'FIN-01' => 'FI', 'CTRL-01' => 'CO'] as $u => $r)
                        <span class="chip navy mono">{{ $u }} <span class="fw-normal">· {{ $r }}</span></span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
</body>
</html>
