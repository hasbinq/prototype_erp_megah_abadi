@extends('layouts.app')
@section('title', 'F.01 Neraca & Laba Rugi')
@section('content')
    <x-page-header title="Neraca & Laba Rugi" tcode="F.01" module="FI" badge="{{ abs($totalDebit - $totalCredit) < 0.01 ? 'Jurnal seimbang' : 'TIDAK seimbang' }}"
                   subtitle="Total debit {{ rupiah($totalDebit) }} · total kredit {{ rupiah($totalCredit) }}"/>
    @php $ta = array_sum(array_column($assets, 1)); $tl = array_sum(array_column($liabilities, 1)); @endphp
    <div class="row g-3">
        <div class="col-xl-6"><div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-bank"></i> Neraca</h6></div>
            <div class="table-responsive"><table class="table table-erp">
                <thead><tr><th colspan="2">Aset</th><th class="num">Saldo</th></tr></thead>
                <tbody>@foreach ($assets as [$a, $v])<tr><td class="mono">{{ $a->number }}</td><td>{{ $a->name }}</td><td class="num">{{ rupiah($v) }}</td></tr>@endforeach
                <tr><td colspan="2" class="fw-bold">Total aset</td><td class="num fw-bold">{{ rupiah($ta) }}</td></tr></tbody>
                <thead><tr><th colspan="2">Kewajiban & modal</th><th class="num">Saldo</th></tr></thead>
                <tbody>@foreach ($liabilities as [$a, $v])<tr><td class="mono">{{ $a->number }}</td><td>{{ $a->name }}</td><td class="num">{{ rupiah($v) }}</td></tr>@endforeach
                <tr><td></td><td>Laba (rugi) tahun berjalan</td><td class="num">{{ rupiah($profit) }}</td></tr>
                <tr><td colspan="2" class="fw-bold">Total kewajiban & modal</td><td class="num fw-bold">{{ rupiah($tl + $profit) }}</td></tr></tbody>
            </table></div>
            <div class="card-body"><span class="chip {{ abs($ta - $tl - $profit) < 0.01 ? '' : 'red' }}">Selisih neraca {{ rupiah($ta - $tl - $profit) }}</span></div></div></div>
        <div class="col-xl-6"><div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-graph-up"></i> Laba rugi</h6></div>
            <div class="table-responsive"><table class="table table-erp">
                <thead><tr><th colspan="2">Pendapatan</th><th class="num">Nilai</th></tr></thead>
                <tbody>@foreach ($income as [$a, $v])<tr><td class="mono">{{ $a->number }}</td><td>{{ $a->name }}</td><td class="num">{{ rupiah($v) }}</td></tr>@endforeach</tbody>
                <thead><tr><th colspan="2">Beban</th><th class="num">Nilai</th></tr></thead>
                <tbody>@foreach ($expenses as [$a, $v])<tr><td class="mono">{{ $a->number }}</td><td>{{ $a->name }}</td><td class="num">{{ rupiah($v) }}</td></tr>@endforeach
                <tr><td colspan="2" class="fw-bold">Laba (rugi) bersih</td><td class="num fw-bold">{{ rupiah($profit) }}</td></tr></tbody>
            </table></div>
            <div class="card-body small text-muted">Akun 895000 Output Produksi menampung nilai FG/SC yang dikapitalisasi ke persediaan, sebagai lawan biaya bahan 400000.</div></div></div>
    </div>
@endsection
