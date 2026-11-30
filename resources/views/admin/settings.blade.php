@extends('layouts.app')
@section('title', 'Pengaturan')
@section('content')
    <x-page-header title="Pengaturan & Reset Demo" tcode="SPRO" module="TOOLS" badge="Khusus ADMIN" subtitle="Tarif PPN disimpan di satu tempat. Reset menghapus semua transaksi dan mengisi ulang data contoh."/>
    <div class="row g-3">
        <div class="col-xl-5">
            <form method="post" action="{{ route('admin.settings.save') }}" class="card-erp mb-3">@csrf
                <div class="card-head"><h6><i class="bi bi-percent"></i> Pajak</h6></div>
                <div class="card-body d-flex gap-2 align-items-end"><div class="flex-grow-1"><label class="form-label">Tarif PPN (%)</label><input name="tax_rate" type="number" step="0.01" class="form-control req" value="{{ $settings->firstWhere('key', 'tax_rate')?->value }}"></div><button class="btn btn-navy">Simpan</button></div>
            </form>
            <form method="post" action="{{ route('admin.reset') }}" class="card-erp" onsubmit="return this.confirm.value === 'RESET'">@csrf
                <div class="card-head"><h6><i class="bi bi-arrow-counterclockwise"></i> Reset data demo</h6></div>
                <div class="card-body">
                    <p class="small text-muted">Menjalankan <span class="mono">migrate:fresh --seed</span>: semua dokumen dihapus, stok dan saldo kembali ke kondisi awal skenario demo. Anda akan diminta login lagi.</p>
                    <div class="d-flex gap-2"><input name="confirm" class="form-control mono" placeholder="Ketik RESET"><button class="btn btn-danger">Reset</button></div>
                </div>
            </form>
        </div>
        <div class="col-xl-7"><div class="card-erp"><div class="card-head"><h6><i class="bi bi-123"></i> Number range (dibuat oleh NumberRangeFactory)</h6></div>
            <div class="table-responsive"><table class="table table-erp"><thead><tr><th>Objek</th><th>Deskripsi</th><th>Prefix</th><th class="num">Nomor terakhir</th></tr></thead>
                <tbody>@foreach ($ranges as $r)<tr><td class="mono fw-bold">{{ $r->object }}</td><td>{{ $r->description }}</td><td class="mono">{{ $r->prefix }}</td><td class="num mono">{{ $r->pad_length ? str_pad($r->current_number, $r->pad_length, '0', STR_PAD_LEFT) : $r->current_number }}</td></tr>@endforeach</tbody></table></div></div></div>
    </div>
@endsection
