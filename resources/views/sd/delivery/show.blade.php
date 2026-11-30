@extends('layouts.app')
@section('title', 'Delivery '.$delivery->number)
@section('content')
    <x-page-header title="Outbound Delivery {{ $delivery->number }}" tcode="VL02N" module="SD" :crumbs="['Delivery' => route('sd.delivery.index')]"
                   badge="Ref. SO {{ $delivery->salesOrder->number }}" subtitle="{{ $delivery->salesOrder->customer->name }} · shipping point {{ $delivery->shipping_point }}">
        <a href="{{ route('docflow.show', ['DLV', $delivery->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if ($delivery->status === 'CREATED' && auth()->user()->canTcode('VL02N'))
            <form method="post" action="{{ route('sd.delivery.pgi', $delivery) }}">@csrf<button class="btn btn-teal"><i class="bi bi-box-arrow-right me-1"></i> Post Goods Issue</button></form>
        @elseif ($delivery->status === 'PGI' && auth()->user()->canTcode('VF01'))
            <form method="post" action="{{ route('sd.billing.store', $delivery) }}">@csrf<button class="btn btn-navy"><i class="bi bi-receipt me-1"></i> Buat billing (VF01)</button></form>
        @endif
    </x-page-header>
    <div class="row g-3 mb-3">
        <div class="col-md-3"><x-kpi label="Status" :value="['CREATED' => 'Belum PGI', 'PGI' => 'Goods issue', 'BILLED' => 'Ditagih'][$delivery->status]" icon="bi-truck"/></div>
        <div class="col-md-3"><x-kpi label="Goods issue" :value="$delivery->goodsIssue?->number ?? '-'" icon="bi-box-arrow-right" tone="navy" :note="$delivery->pgi_at ? 'PGI '.$delivery->pgi_at->format('d.m.Y H:i') : 'Movement 601'"/></div>
        <div class="col-md-3"><x-kpi label="Jurnal HPP" :value="$delivery->goodsIssue?->fiDocument?->number ?? '-'" icon="bi-journal-text" tone="amber" :note="$delivery->goodsIssue?->fiDocument ? rupiah($delivery->goodsIssue->fiDocument->total) : 'Dibuat saat PGI'"/></div>
        <div class="col-md-3"><x-kpi label="Created by" :value="$delivery->creator?->username ?? '-'" icon="bi-person" :note="$delivery->created_at->format('d.m.Y H:i').' WIB'"/></div>
    </div>
    <div class="card-erp"><div class="card-head"><h6><i class="bi bi-upc-scan"></i> Item & lot yang dikirim</h6></div>
        <div class="table-responsive"><table class="table table-erp">
            <thead><tr><th>Item</th><th>Material</th><th class="num">Qty</th><th>Gudang</th><th>Lot</th><th>Asal (SPK)</th></tr></thead>
            <tbody>
            @foreach ($delivery->items as $i)
                @php $lot = \App\Models\StockLot::with('productionOrder')->where('lot_number', $i->lot_number)->first(); @endphp
                <tr><td class="mono">{{ $i->item_no }}</td><td><b>{{ $i->material->code }}</b> {{ $i->material->name }}</td><td class="num">{{ qty($i->qty, 0) }} {{ $i->uom }}</td>
                    <td class="mono">{{ $i->storage_location }}</td><td class="mono fw-bold">{{ $i->lot_number }}</td>
                    <td>@if($lot?->productionOrder)<a class="doc-no" href="{{ route('pp.prodorder.show', $lot->productionOrder) }}">{{ $lot->productionOrder->number }}</a>@else<span class="text-muted">saldo awal</span>@endif</td></tr>
            @endforeach
            </tbody></table></div></div>
@endsection
