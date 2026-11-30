@extends('layouts.app')
@section('title', 'ME53N Purchase Requisition')
@section('content')
    <x-page-header title="Purchase Requisition" tcode="ME53N" module="MM" badge="{{ $requisitions->where('status', 'OPEN')->count() }} terbuka"
                   subtitle="PR dibuat otomatis saat production order di-release dan komponennya kurang (integrasi I2)."/>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>PR</th><th>Material</th><th class="num">Qty</th><th>Tgl butuh</th><th>Sumber</th><th>Purch. group</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse ($requisitions as $pr)
            <tr><td class="doc-no">{{ $pr->number }}<div class="small text-muted fw-normal">{{ $pr->creator?->username }}</div></td>
                <td><b>{{ $pr->material->code }}</b><div class="small text-muted">{{ $pr->material->name }}</div></td>
                <td class="num">{{ qty($pr->qty) }} {{ $pr->uom }}</td><td>{{ tgl($pr->delivery_date) }}</td>
                <td>@if($pr->productionOrder)<a class="doc-no" href="{{ route('pp.prodorder.show', $pr->productionOrder) }}">{{ $pr->productionOrder->number }}</a>@else<span class="text-muted">MRP</span>@endif</td>
                <td class="mono">{{ $pr->purchasing_group }}</td>
                <td><x-status :value="$pr->status"/> @foreach($pr->poItems as $pi)<a class="mono small" href="{{ route('mm.po.show', $pi->purchase_order_id) }}">{{ $pi->purchaseOrder->number }}</a>@endforeach</td>
                <td class="text-end">@if($pr->status === 'OPEN' && auth()->user()->canTcode('ME21N'))<a href="{{ route('mm.po.create', ['pr' => $pr->id]) }}" class="btn btn-navy btn-sm"><i class="bi bi-cart-plus me-1"></i> Buat PO</a>@endif</td></tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted py-5">Belum ada purchase requisition.</td></tr>
        @endforelse
        </tbody></table></div></div>
@endsection
