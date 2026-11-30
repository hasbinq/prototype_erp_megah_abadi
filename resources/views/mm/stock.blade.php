@extends('layouts.app')
@section('title', 'MMBE Stock Overview')
@section('content')
    <x-page-header title="Stock Overview per Gudang & Lot" tcode="MMBE" module="MM" badge="Satu sumber stok untuk gudang & marketing"
                   subtitle="Setiap lot FG menyimpan nomor production order (SPK) asalnya."/>
    <form method="get" class="card-erp mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-end">
        <div><label class="form-label">Scan material / lot</label><input name="scan" value="{{ $scan }}" class="form-control mono scan-input" placeholder="RM-1001 atau FG-2611-0001" autofocus></div>
        <div><label class="form-label">Gudang</label><select name="sloc" class="form-select"><option value="">Semua gudang</option>@foreach ($slocs as $s)<option value="{{ $s->code }}" @selected($sloc === $s->code)>{{ $s->code }} {{ $s->name }}</option>@endforeach</select></div>
        <button class="btn btn-navy">Tampilkan</button>
    </div></form>
    @foreach ($materials->groupBy('storage_location') as $code => $items)
        <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-building"></i> {{ $code }} · {{ $slocs->firstWhere('code', $code)->name }}</h6><b>{{ rupiah($items->sum('valuated_value')) }}</b></div>
            <div class="table-responsive"><table class="table table-erp">
                <thead><tr><th>Material</th><th class="num">Unrestricted</th><th class="num">Nilai</th><th>Lot</th></tr></thead>
                <tbody>@foreach ($items as $m)
                    <tr><td><b>{{ $m->code }}</b><div class="small text-muted">{{ $m->name }}</div></td>
                        <td class="num">{{ qty($m->lots->sum('qty')) }} {{ $m->base_uom }}@if($ct = $m->uoms->firstWhere('uom', 'ct'))<div class="small text-muted">= {{ qty($m->lots->sum('qty') / $ct->to_base) }} ct</div>@endif</td>
                        <td class="num">{{ rupiah($m->valuated_value) }}</td>
                        <td>@forelse ($m->lots as $l)
                                <div class="d-flex flex-wrap gap-2 align-items-center small mb-1">
                                    <a href="{{ route('mm.lot.label', $l->lot_number) }}" target="_blank" class="mono fw-bold"><i class="bi bi-upc"></i> {{ $l->lot_number }}</a>
                                    <span>{{ qty($l->qty) }} {{ $m->base_uom }}</span>
                                    @if($l->productionOrder)<span class="chip">SPK {{ $l->productionOrder->number }}</span>@elseif($l->purchaseOrder)<span class="chip navy">PO {{ $l->purchaseOrder->number }}</span>@else<span class="chip gray">saldo awal</span>@endif
                                    @if($l->weight_gram)<span class="text-muted">{{ qty($l->weight_gram) }} g</span>@endif
                                </div>
                            @empty <span class="small text-muted">tidak ada stok</span> @endforelse</td></tr>
                @endforeach</tbody></table></div></div>
    @endforeach
@endsection
