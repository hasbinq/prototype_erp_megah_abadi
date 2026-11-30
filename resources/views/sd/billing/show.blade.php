@extends('layouts.app')
@section('title', 'Billing '.$billing->number)
@section('content')
    <x-page-header title="Billing Document {{ $billing->number }}" tcode="VF03" module="SD" :crumbs="['Billing' => route('sd.billing.index')]"
                   badge="{{ $billing->isPaid() ? 'Cleared' : 'Open item' }}" subtitle="{{ $billing->customer->code }} · {{ $billing->customer->name }} · ref. delivery {{ $billing->delivery->number }}">
        <a href="{{ route('docflow.show', ['BIL', $billing->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if (! $billing->isPaid() && auth()->user()->canTcode('F-28'))
            <a href="{{ route('fi.f28', ['partner' => $billing->customer_id]) }}" class="btn btn-navy"><i class="bi bi-cash-coin me-1"></i> Terima pembayaran (F-28)</a>
        @endif
    </x-page-header>
    <div class="row g-3 mb-3">
        <div class="col-md-3"><x-kpi label="Net" :value="rupiah($billing->net_amount)" icon="bi-cash"/></div>
        <div class="col-md-3"><x-kpi label="PPN keluaran" :value="rupiah($billing->tax_amount)" icon="bi-percent" tone="amber"/></div>
        <div class="col-md-3"><x-kpi label="Gross (piutang)" :value="rupiah($billing->gross_amount)" icon="bi-receipt" tone="navy"/></div>
        <div class="col-md-3"><x-kpi label="Created by" :value="$billing->creator?->username ?? '-'" icon="bi-person" :note="$billing->created_at->format('d.m.Y H:i').' WIB'"/></div>
    </div>
    <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-list-ol"></i> Item billing</h6></div>
        <div class="table-responsive"><table class="table table-erp">
            <thead><tr><th>Item</th><th>Material</th><th class="num">Qty</th><th class="num">Harga</th><th class="num">Net</th><th>Profit center</th></tr></thead>
            <tbody>@foreach ($billing->items as $i)
                <tr><td class="mono">{{ $i->item_no }}</td><td><b>{{ $i->material->code }}</b> {{ $i->material->name }}</td><td class="num">{{ qty($i->qty, 0) }}</td><td class="num">{{ rupiah($i->price) }}</td><td class="num">{{ rupiah($i->net_value) }}</td><td><span class="chip gray">{{ $i->profit_center }}</span></td></tr>
            @endforeach</tbody></table></div></div>
    @if ($billing->fiDocument)
        @php $doc = $billing->fiDocument; @endphp
        <div class="card-erp teal"><div class="card-head"><h6><i class="bi bi-journal-text"></i> Jurnal otomatis (I4 SD → FI) · dokumen {{ $doc->number }}</h6></div>@include('partials.fi-lines')</div>
    @endif
@endsection
