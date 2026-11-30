@extends('layouts.app')
@section('title', 'MM03 '.$material->code)
@section('content')
    <x-page-header title="{{ $material->code }} · {{ $material->name }}" tcode="MM03" module="MM" :crumbs="['Material' => route('mm.materials.index')]"
                   badge="{{ \App\Models\Material::TYPES[$material->type] }}" subtitle="Plant 1000 · gudang {{ $material->storage_location }} {{ $material->storageLocation->name }}">
        <a href="{{ route('mm.stock', ['scan' => $material->code]) }}" class="btn btn-ghost"><i class="bi bi-boxes me-1"></i> Stok per lot</a>
    </x-page-header>
    @php
        $views = [
            'Basic Data 1' => ['Base UoM' => $material->base_uom, 'Material group' => $material->material_group, 'Gross weight' => $material->gross_weight ? qty($material->gross_weight).' g' : '-',
                'Net weight' => $material->net_weight ? qty($material->net_weight).' g' : '-', 'Kadar' => $material->purity ? qty($material->purity * 100, 1).'%' : '-',
                'UoM alternatif' => $material->uoms->map(fn ($u) => '1 '.$u->uom.' = '.qty($u->to_base, 4).' '.$material->base_uom)->implode(', ') ?: '-'],
            'Sales' => ['Sales org / DC' => '1000 / 10, 20', 'Harga jual' => $material->sales_price ? rupiah($material->sales_price) : '-', 'Profit center' => $material->profit_center],
            'Purchasing' => ['Purchasing group' => $material->purchasing_group ?? '-', 'Procurement type' => $material->procurement_type === 'F' ? 'F · pengadaan eksternal' : 'E · produksi sendiri', 'Planned deliv. time' => $material->planned_delivery_days.' hari'],
            'MRP 1–3' => ['MRP type' => $material->mrp_type, 'Lot size' => $material->lot_size, 'In-house production' => $material->production_days.' hari', 'Safety stock' => qty($material->safety_stock)],
            'Accounting 1' => ['Valuation class / akun' => $material->stock_account, 'Price control' => $material->price_control.' · moving average', 'Moving price' => rupiah($material->moving_price),
                'Total stock' => qty($material->valuated_qty).' '.$material->base_uom, 'Total value' => rupiah($material->valuated_value)],
        ];
    @endphp
    <div class="row g-3">
        @foreach ($views as $view => $fields)
            <div class="col-md-6 col-xl-4"><div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-window"></i> {{ $view }}</h6></div>
                <div class="card-body">@foreach ($fields as $k => $v)<div class="d-flex justify-content-between border-bottom py-1 small"><span class="text-muted">{{ $k }}</span><b class="text-end">{{ $v }}</b></div>@endforeach</div></div></div>
        @endforeach
        @if ($material->bom)
            <div class="col-md-6 col-xl-4"><div class="card-erp teal h-100"><div class="card-head"><h6><i class="bi bi-diagram-2"></i> BOM (CS03)</h6><span class="chip">{{ qty($material->bom->computedWeight()) }} g</span></div>
                <div class="card-body">@foreach ($material->bom->items as $i)<div class="d-flex justify-content-between small py-1"><span>{{ $i->component->code }}</span><b>{{ qty($i->qty) }} {{ $i->uom }}</b></div>@endforeach
                    @if($material->activityRate)<div class="small text-muted mt-2">Ongkos produksi {{ rupiah($material->activityRate->rate) }} / {{ $material->base_uom }} ({{ $material->activityRate->cost_center }})</div>@endif</div></div></div>
        @endif
    </div>
@endsection
