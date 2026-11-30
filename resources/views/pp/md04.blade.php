@extends('layouts.app')
@section('title', 'MD04 '.$material->code)
@section('content')
    <x-page-header title="Stock/Requirements List" tcode="MD04" module="PP" badge="{{ $material->code }} · MRP type {{ $material->mrp_type }} · lot size {{ $material->lot_size }}"
                   subtitle="{{ $material->name }} · {{ $material->procurement_type === 'E' ? 'produksi sendiri' : 'pengadaan eksternal' }}">
        <form method="post" action="{{ route('pp.mrp.run', $material) }}">@csrf<button class="btn btn-ghost"><i class="bi bi-arrow-repeat me-1"></i> Jalankan MRP (MD01)</button></form>
    </x-page-header>

    <form method="get" class="card-erp mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-end">
        <div><label class="form-label">Material</label>
            <select name="material" class="form-select" onchange="this.form.submit()">
                @foreach ($materials as $m)<option value="{{ $m->code }}" @selected($m->id === $material->id)>{{ $m->code }} · {{ $m->name }}</option>@endforeach
            </select></div>
        <div class="ms-auto d-flex gap-3">
            <x-kpi label="Stok plant" :value="qty($list['stock']).' '.$material->base_uom" icon="bi-boxes"/>
            <x-kpi label="Saldo proyeksi" :value="qty($list['final']).' '.$material->base_uom" icon="bi-graph-down" :tone="$list['final'] < $list['safety'] ? 'red' : ''" :note="'Safety stock '.qty($list['safety'])"/>
        </div>
    </div></form>

    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Tanggal</th><th>MRP element</th><th>Data MRP element</th><th class="num">Rec./reqd qty</th><th class="num">Available qty</th><th></th></tr></thead>
            <tbody>
                <tr><td>{{ now()->format('d.m.Y') }}</td><td><span class="chip navy">Stock</span></td><td>Stok unrestricted plant 1000</td><td class="num"></td><td class="num fw-bold">{{ qty($list['stock']) }}</td><td></td></tr>
                @forelse ($list['rows'] as $r)
                    <tr>
                        <td>{{ tgl($r['date']) }}</td>
                        <td><span class="chip {{ $r['qty'] < 0 ? 'amber' : '' }} mono">{{ $r['element'] }}</span></td>
                        <td>@if(!empty($r['url']))<a href="{{ $r['url'] }}" class="doc-no">{{ $r['data'] }}</a>@else<span class="doc-no">{{ $r['data'] }}</span>@endif</td>
                        <td class="num {{ $r['qty'] < 0 ? 'text-danger' : 'text-success' }}">{{ $r['qty'] > 0 ? '+' : '' }}{{ qty($r['qty']) }}</td>
                        <td class="num fw-bold {{ $r['balance'] < 0 ? 'text-danger' : '' }}">{{ qty($r['balance']) }}</td>
                        <td class="text-end">
                            @if (isset($r['plo']) && auth()->user()->canTcode('CO01'))
                                <a href="{{ route('pp.prodorder.create', ['plo' => $r['plo']->id]) }}" class="btn btn-navy btn-sm"><i class="bi bi-arrow-right-circle me-1"></i> Konversi ke production order</a>
                            @endif
                            @if ($r['element'] === 'PurRqs' && auth()->user()->canTcode('ME21N'))
                                <a href="{{ route('mm.pr.index') }}" class="btn btn-ghost btn-sm">ME53N</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada kebutuhan atau penerimaan terbuka.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div></div>
    <div class="small text-muted mt-2">CusOrd = kebutuhan sales order, OrdRes = reservasi komponen production order, PldOrd = planned order, PrdOrd = production order, PurRqs = purchase requisition, POitem = PO belum diterima.</div>
@endsection
