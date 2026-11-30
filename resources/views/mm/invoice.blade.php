@extends('layouts.app')
@section('title', 'Invoice '.$invoice->number)
@section('content')
    <x-page-header title="Invoice {{ $invoice->number }}" tcode="{{ $invoice->type === 'MIRO' ? 'MIRO' : 'FB60' }}" module="{{ $invoice->type === 'MIRO' ? 'MM' : 'FI' }}"
                   badge="{{ $invoice->isPaid() ? 'Cleared' : 'Open item' }}" subtitle="{{ $invoice->vendor->code }} {{ $invoice->vendor->name }} · ref. {{ $invoice->reference ?? '-' }}">
        <a href="{{ route('docflow.show', ['INV', $invoice->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if (! $invoice->isPaid() && auth()->user()->canTcode('F-53'))<a href="{{ route('fi.f53', ['partner' => $invoice->vendor_id]) }}" class="btn btn-navy"><i class="bi bi-cash-coin me-1"></i> Bayar (F-53)</a>@endif
    </x-page-header>
    <div class="row g-3 mb-3">
        <div class="col-md-3"><x-kpi label="Net" :value="rupiah($invoice->net_amount)" icon="bi-cash"/></div>
        <div class="col-md-3"><x-kpi label="PPN masukan" :value="rupiah($invoice->tax_amount)" icon="bi-percent" tone="amber"/></div>
        <div class="col-md-3"><x-kpi label="Gross (hutang)" :value="rupiah($invoice->gross_amount)" icon="bi-receipt" tone="red"/></div>
        <div class="col-md-3"><x-kpi label="Created by" :value="$invoice->creator?->username ?? '-'" icon="bi-person" :note="$invoice->created_at->format('d.m.Y H:i').' WIB'"/></div>
    </div>
    @if ($invoice->fiDocument)
        @php $doc = $invoice->fiDocument; @endphp
        <div class="card-erp teal"><div class="card-head"><h6><i class="bi bi-journal-text"></i> Jurnal otomatis · dokumen FI {{ $doc->number }}</h6></div>@include('partials.fi-lines')</div>
    @endif
@endsection
