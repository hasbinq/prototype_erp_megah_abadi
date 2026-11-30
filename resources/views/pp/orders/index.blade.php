@extends('layouts.app')
@section('title', 'CO03 Production Order')
@section('content')
    <x-page-header title="Daftar Production Order (SPK)" tcode="CO03" module="PP" badge="{{ $orders->count() }} order" subtitle="Status CRTD → REL → CNF · TECO.">
        @if (auth()->user()->canTcode('CO01'))<a href="{{ route('pp.prodorder.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i> CO01</a>@endif
    </x-page-header>
    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Order</th><th>Material</th><th class="num">Qty</th><th>Start / finish</th><th>Ref. SO</th><th class="num">Biaya aktual</th><th>Lot FG</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($orders as $o)
                <tr><td><a class="doc-no" href="{{ route('pp.prodorder.show', $o) }}">{{ $o->number }}</a><div class="small text-muted">{{ $o->creator?->username }}</div></td>
                    <td><b>{{ $o->material->code }}</b><div class="small text-muted">{{ $o->material->name }}</div></td>
                    <td class="num">{{ qty($o->qty, 0) }} {{ $o->uom }}</td>
                    <td class="small">{{ tgl($o->start_date) }} – {{ tgl($o->finish_date) }}</td>
                    <td class="mono">{{ $o->salesOrderItem?->salesOrder->number ?? '-' }}</td>
                    <td class="num">{{ $o->totalCost() ? rupiah($o->totalCost()) : '-' }}</td>
                    <td class="mono small">{{ $o->lot_number ?? '-' }}</td>
                    <td><x-status :value="$o->status"/></td></tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">Belum ada production order.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
@endsection
