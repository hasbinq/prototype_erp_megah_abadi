@extends('layouts.app')
@section('title', 'S_ALR_87013611')
@section('content')
    <x-page-header title="Cost Centers: Actual/Plan/Variance" tcode="S_ALR_87013611" module="CO" badge="Tahun {{ $year }} · periode 1–12"
                   subtitle="Actual berasal dari posting otomatis (FB60, konsumsi bahan produksi, alokasi ongkos produksi)."/>
    <form method="get" class="card-erp mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-end">
        <div><label class="form-label">Cost center</label><select name="cc" class="form-select"><option value="">Semua cost center</option>@foreach ($costCenters as $c)<option value="{{ $c->code }}" @selected($selected === $c->code)>{{ $c->code }} · {{ $c->name }}</option>@endforeach</select></div>
        <div><label class="form-label">Fiscal year</label><input name="year" type="number" class="form-control" value="{{ $year }}"></div>
        <button class="btn btn-navy">Execute</button>
    </div></form>
    @foreach ($report as $r)
        <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-pie-chart"></i> {{ $r['cc']->code }} · {{ $r['cc']->name }}</h6><span class="small text-muted">Person responsible: {{ $r['cc']->person_responsible }}</span></div>
            <div class="table-responsive"><table class="table table-erp">
                <thead><tr><th>Cost element</th><th>Nama</th><th class="num">Actual</th><th class="num">Plan</th><th class="num">Abs. var.</th><th class="num">Var. (%)</th></tr></thead>
                <tbody>@forelse ($r['rows'] as $row)
                    <tr><td class="mono">{{ $row['ce'] }}</td><td>{{ $row['name'] }}</td><td class="num">{{ rupiah($row['actual']) }}</td><td class="num">{{ rupiah($row['plan']) }}</td>
                        <td class="num {{ $row['var'] > 0 ? 'text-danger' : 'text-success' }}">{{ rupiah($row['var']) }}</td><td class="num">{{ $row['pct'] === null ? '-' : qty($row['pct'], 1).'%' }}</td></tr>
                @empty <tr><td colspan="6" class="text-muted text-center py-3">Belum ada posting atau rencana.</td></tr> @endforelse</tbody>
                <tfoot><tr><td colspan="2">Total {{ $r['cc']->code }}</td><td class="num">{{ rupiah($r['actual']) }}</td><td class="num">{{ rupiah($r['plan']) }}</td><td class="num">{{ rupiah($r['actual'] - $r['plan']) }}</td><td></td></tr></tfoot>
            </table></div></div>
    @endforeach
    <div class="small text-muted">Catatan: baris 943000 di CC-PROD bernilai negatif karena ongkos produksi dialokasikan (dikreditkan) dari cost center ke production order.</div>
@endsection
