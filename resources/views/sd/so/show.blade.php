@extends('layouts.app')
@section('title', 'Sales Order '.$so->number)
@section('content')
    @php
        $prd = $so->items->flatMap->productionOrders;
        $needsProd = $so->items->sum(fn($i) => $i->plannedOrders->count()) > 0;
        $dlv = $so->deliveries; $pgi = $dlv->where('status', '!=', 'CREATED'); $bil = $so->billings;
        $paid = $bil->isNotEmpty() && $bil->every(fn ($b) => $b->isPaid());
        $st = fn ($cond, $prev) => $cond ? 'done' : ($prev ? 'now' : 'todo');
        $steps = [
            ['label' => 'Sales Order', 'state' => 'done', 'doc' => $so->number],
            ['label' => 'Produksi', 'state' => $needsProd ? ($prd->isNotEmpty() && $prd->every(fn($o) => $o->status === 'TECO') ? 'done' : 'now') : 'done', 'doc' => $needsProd ? ($prd->first()->number ?? 'planned order') : 'stok cukup'],
            ['label' => 'Delivery', 'state' => $st($dlv->isNotEmpty(), $so->status === 'CONFIRMED'), 'doc' => $dlv->first()->number ?? null],
            ['label' => 'Goods Issue', 'state' => $st($pgi->isNotEmpty(), $dlv->isNotEmpty()), 'doc' => $pgi->first()?->goodsIssue?->number],
            ['label' => 'Billing', 'state' => $st($bil->isNotEmpty(), $pgi->isNotEmpty()), 'doc' => $bil->first()->number ?? null],
            ['label' => 'Payment', 'state' => $st($paid, $bil->isNotEmpty()), 'doc' => $paid ? 'Cleared' : null],
        ];
    @endphp
    <x-page-header title="Standard Order {{ $so->number }}" tcode="VA03" module="SD" :crumbs="['Sales Order' => route('sd.so.index')]"
                   badge="{{ $so->statusLabel() }}" subtitle="{{ $so->customer->code }} · {{ $so->customer->name }}">
        <a href="{{ route('docflow.show', ['SO', $so->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if (in_array($so->status, ['CONFIRMED', 'PARTIALLY_DELIVERED']) && auth()->user()->canTcode('VL01N'))
            <a href="{{ route('sd.delivery.create', ['so' => $so->number]) }}" class="btn btn-navy"><i class="bi bi-truck me-1"></i> Buat delivery (VL01N)</a>
        @endif
    </x-page-header>

    <div class="card-erp soft mb-3"><div class="card-body"><x-steps :steps="$steps" title="Progress Order-to-Cash"/></div></div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><x-kpi label="Net value" :value="rupiah($so->net_value)" icon="bi-cash-stack" :note="'PPN '.rupiah($so->tax_amount)"/></div>
        <div class="col-md-3"><x-kpi label="Total (gross)" :value="rupiah($so->grossValue())" icon="bi-receipt" tone="navy" note="Net + PPN"/></div>
        <div class="col-md-3"><x-kpi label="Req. delivery date" :value="tgl($so->req_delivery_date)" icon="bi-calendar-event" tone="amber" :note="'Dibuat '.tgl($so->doc_date)"/></div>
        <div class="col-md-3"><x-kpi label="Created by" :value="$so->creator?->username ?? '-'" icon="bi-person" :note="$so->created_at->format('d.m.Y H:i').' WIB'"/></div>
    </div>

    <div class="card-erp mb-3">
        <div class="card-head"><h6><i class="bi bi-list-ol"></i> Item & cek ketersediaan</h6><span class="small text-muted">Org 1000 · DC {{ $so->dist_channel }} · Div 00 · Cust ref {{ $so->cust_reference ?? '-' }}</span></div>
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Item</th><th style="min-width:200px">Material</th><th class="num">Order qty</th><th class="num">Confirmed</th><th class="num">Kebutuhan ke PP</th><th class="num">Delivered</th><th class="num">Billed</th><th class="num">Harga</th><th class="num">Net value</th><th>Production order</th></tr></thead>
                <tbody>
                @foreach ($so->items as $i)
                    <tr>
                        <td class="mono">{{ $i->item_no }}</td>
                        <td><span class="fw-bold">{{ $i->material->code }}</span><div class="small text-muted">{{ $i->material->name }}</div></td>
                        <td class="num">{{ qty($i->qty, 0) }} {{ $i->uom }}</td>
                        <td class="num">{{ qty($i->confirmed_qty, 0) }}</td>
                        <td class="num">@if($i->requirement_qty > 0)<span class="chip amber">{{ qty($i->requirement_qty, 0) }}</span>@else 0 @endif</td>
                        <td class="num">{{ qty($i->delivered_qty, 0) }}</td>
                        <td class="num">{{ qty($i->billed_qty, 0) }}</td>
                        <td class="num">{{ rupiah($i->price) }}</td>
                        <td class="num fw-bold">{{ rupiah($i->net_value) }}</td>
                        <td>
                            @foreach ($i->productionOrders as $o)<a class="doc-no small" href="{{ route('pp.prodorder.show', $o) }}">{{ $o->number }}</a> <x-status :value="$o->status"/><br>@endforeach
                            @foreach ($i->plannedOrders->where('status', 'OPEN') as $p)<span class="doc-no small">{{ $p->number }}</span> <span class="chip amber">Planned</span>@endforeach
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-truck"></i> Delivery</h6></div>
                <div class="card-body">
                    @forelse ($so->deliveries as $d)
                        <div class="d-flex justify-content-between mb-2"><a class="doc-no" href="{{ route('sd.delivery.show', $d) }}">{{ $d->number }}</a><x-status :value="$d->status"/></div>
                    @empty <div class="text-muted small">Belum ada delivery.</div> @endforelse
                </div></div>
        </div>
        <div class="col-md-6">
            <div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-receipt"></i> Billing</h6></div>
                <div class="card-body">
                    @forelse ($so->billings as $b)
                        <div class="d-flex justify-content-between mb-2"><a class="doc-no" href="{{ route('sd.billing.show', $b) }}">{{ $b->number }}</a>
                            <span>{{ rupiah($b->gross_amount) }} @if($b->isPaid())<span class="chip">Cleared</span>@else<span class="chip amber">Open item</span>@endif</span></div>
                    @empty <div class="text-muted small">Belum ada billing.</div> @endforelse
                </div></div>
        </div>
    </div>
@endsection
