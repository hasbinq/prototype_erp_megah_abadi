@extends('layouts.app')
@section('title', 'CS03 BOM')
@section('content')
    <x-page-header title="Display Material BOM" tcode="CS03" module="PP" badge="Plant 1000 · usage 1"
                   subtitle="Kebutuhan logam murni = berat FG × kadar FG ÷ kadar bahan × (1 + % susut). Berat FG dihitung dari komposisi."/>
    <div class="row g-3">
        @foreach ($boms as $bom)
            <div class="col-xl-6">
                <div class="card-erp h-100">
                    <div class="card-head">
                        <h6><i class="bi bi-diagram-2"></i> {{ $bom->material->code }} · {{ $bom->material->name }}</h6>
                        <span class="chip">Berat hitung {{ qty($bom->computedWeight()) }} g</span>
                    </div>
                    <div class="card-body pb-0 small text-muted">{{ $bom->note }} · base qty {{ qty($bom->base_qty, 0) }} {{ $bom->material->base_uom }} · susut {{ qty($bom->loss_percent, 0) }}%
                        @if($bom->material->purity) · kadar {{ qty($bom->material->purity * 100, 1) }}%@endif</div>
                    <div class="table-responsive"><table class="table table-erp">
                        <thead><tr><th>Item</th><th>Komponen</th><th class="num">Qty</th><th>Rumus</th></tr></thead>
                        <tbody>@foreach ($bom->items as $i)
                            <tr><td class="mono">{{ $i->item_no }}</td><td><b>{{ $i->component->code }}</b> {{ $i->component->name }} @if($i->is_metal)<span class="chip amber">logam</span>@endif</td>
                                <td class="num">{{ qty($i->qty) }} {{ $i->uom }}
                                    @if ($ct = $i->component->uoms->firstWhere('uom', 'ct'))<div class="small text-muted">= {{ qty($i->qty / $ct->to_base) }} ct</div>@endif</td>
                                <td class="small mono">{{ $i->formula }}</td></tr>
                        @endforeach</tbody></table></div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
