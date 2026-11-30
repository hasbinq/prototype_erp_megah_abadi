@extends('layouts.app')
@section('title', 'PO '.$po->number)
@section('content')
    @php
        $hasPr = $po->items->whereNotNull('purchase_requisition_id')->isNotEmpty();
        $gr = $po->materialDocuments; $inv = $po->invoices; $paid = $po->status === 'PAID';
        $steps = [
            ['label' => 'Purchase Req.', 'state' => 'done', 'doc' => $po->items->first()?->requisition?->number ?? 'manual'],
            ['label' => 'Purchase Order', 'state' => 'done', 'doc' => $po->number],
            ['label' => 'Goods Receipt', 'state' => $gr->isNotEmpty() ? 'done' : 'now', 'doc' => $gr->first()?->number],
            ['label' => 'Invoice', 'state' => $inv->isNotEmpty() ? 'done' : ($gr->isNotEmpty() ? 'now' : 'todo'), 'doc' => $inv->first()?->number],
            ['label' => 'Payment', 'state' => $paid ? 'done' : ($inv->isNotEmpty() ? 'now' : 'todo'), 'doc' => $paid ? 'Cleared' : null],
        ];
    @endphp
    <x-page-header title="Standard PO {{ $po->number }}" tcode="ME23N" module="MM" :crumbs="['Purchase Order' => route('mm.po.index')]"
                   badge="{{ $po->vendor->code }}" subtitle="{{ $po->vendor->name }} · dibuat {{ $po->creator?->username }} {{ $po->created_at->format('d.m.Y H:i') }} WIB">
        <a href="{{ route('docflow.show', ['PO', $po->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if (in_array($po->status, ['OPEN', 'PARTIAL']) && auth()->user()->canTcode('MIGO'))<a href="{{ route('mm.migo', ['po' => $po->number]) }}" class="btn btn-navy"><i class="bi bi-box-arrow-in-down me-1"></i> GR (MIGO)</a>@endif
        @if ($po->items->contains(fn ($i) => $i->openInvoiceQty() > 0) && auth()->user()->canTcode('MIRO'))<a href="{{ route('mm.miro', ['po' => $po->number]) }}" class="btn btn-navy"><i class="bi bi-receipt me-1"></i> Invoice (MIRO)</a>@endif
    </x-page-header>
    <div class="card-erp soft mb-3"><div class="card-body"><x-steps :steps="$steps" title="Progress Procure-to-Pay"/></div></div>
    <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-list-ol"></i> Item</h6><b>{{ rupiah($po->net_value) }}</b></div>
        <div class="table-responsive"><table class="table table-erp">
            <thead><tr><th>Item</th><th>Material</th><th class="num">PO qty</th><th class="num">Base qty</th><th class="num">Net price</th><th class="num">Net value</th><th class="num">Diterima</th><th class="num">Ditagih</th><th>Deliv.</th><th>PR</th></tr></thead>
            <tbody>@foreach ($po->items as $i)
                <tr><td class="mono">{{ $i->item_no }}</td><td><b>{{ $i->material->code }}</b> {{ $i->material->name }}</td>
                    <td class="num">{{ qty($i->order_qty) }} {{ $i->order_uom }}</td><td class="num">{{ qty($i->qty) }} {{ $i->uom }}</td>
                    <td class="num">{{ rupiah($i->price) }}</td><td class="num">{{ rupiah($i->net_value) }}</td>
                    <td class="num">{{ qty($i->received_qty) }}</td><td class="num">{{ qty($i->invoiced_qty) }}</td><td>{{ tgl($i->delivery_date) }}</td>
                    <td class="mono small">{{ $i->requisition?->number ?? '-' }}</td></tr>
            @endforeach</tbody></table></div></div>
    <div class="row g-3">
        <div class="col-md-6"><div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-box-arrow-in-down"></i> Goods receipt</h6></div><div class="card-body">
            @forelse ($gr as $d)<div class="d-flex justify-content-between mb-1"><a class="doc-no" href="{{ route('mm.matdoc.show', $d) }}">{{ $d->number }}</a><span class="mono small">{{ $d->items->pluck('lot_number')->implode(', ') }}</span></div>@empty<div class="small text-muted">Belum ada GR.</div>@endforelse
        </div></div></div>
        <div class="col-md-6"><div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-receipt"></i> Invoice</h6></div><div class="card-body">
            @forelse ($inv as $v)<div class="d-flex justify-content-between mb-1"><a class="doc-no" href="{{ route('mm.invoice.show', $v) }}">{{ $v->number }}</a><span>{{ rupiah($v->gross_amount) }} @if($v->isPaid())<span class="chip">Cleared</span>@else<span class="chip amber">Open item</span>@endif</span></div>@empty<div class="small text-muted">Belum ada invoice.</div>@endforelse
        </div></div></div>
    </div>
@endsection
