@extends('layouts.app')
@section('title', 'ME23N Purchase Order')
@section('content')
    <x-page-header title="Daftar Purchase Order" tcode="ME23N" module="MM" badge="{{ $orders->count() }} PO" subtitle="Status PO mengikuti GR, invoice, dan pembayaran.">
        @if (auth()->user()->canTcode('ME21N'))<a href="{{ route('mm.po.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i> ME21N</a>@endif
    </x-page-header>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>PO</th><th>Vendor</th><th>Tanggal</th><th class="num">Net value</th><th>Status</th><th>Dibuat oleh</th></tr></thead>
        <tbody>
        @forelse ($orders as $po)
            <tr><td><a class="doc-no" href="{{ route('mm.po.show', $po) }}">{{ $po->number }}</a></td><td>{{ $po->vendor->code }} · {{ $po->vendor->name }}</td><td>{{ tgl($po->doc_date) }}</td><td class="num">{{ rupiah($po->net_value) }}</td><td><x-status :value="$po->status"/></td><td class="small text-muted">{{ $po->creator?->username }}</td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-5">Belum ada purchase order.</td></tr>
        @endforelse
        </tbody></table></div></div>
@endsection
