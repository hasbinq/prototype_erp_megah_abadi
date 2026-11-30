@extends('layouts.app')
@section('title', 'VL02N Post Goods Issue')
@section('content')
    <x-page-header title="Change Outbound Delivery · Post Goods Issue" tcode="VL02N" module="SD" badge="Movement 601"
                   subtitle="PGI mengurangi stok FG dan membuat jurnal HPP / Persediaan FG secara otomatis (integrasi I4)."/>
    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Delivery</th><th>Sales order</th><th>Customer</th><th class="num">Qty</th><th>Lot</th><th>Status</th><th>Dibuat oleh</th><th></th></tr></thead>
            <tbody>
            @forelse ($deliveries as $d)
                <tr>
                    <td><a class="doc-no" href="{{ route('sd.delivery.show', $d) }}">{{ $d->number }}</a><div class="small text-muted">{{ tgl($d->delivery_date) }}</div></td>
                    <td class="doc-no">{{ $d->salesOrder->number }}</td>
                    <td>{{ $d->salesOrder->customer->code }}</td>
                    <td class="num">{{ qty($d->items->sum('qty'), 0) }}</td>
                    <td class="mono small">{{ $d->items->pluck('lot_number')->implode(', ') }}</td>
                    <td><x-status :value="$d->status"/></td>
                    <td class="small text-muted">{{ $d->creator?->username }}</td>
                    <td class="text-end">
                        @if ($d->status === 'CREATED')
                            <form method="post" action="{{ route('sd.delivery.pgi', $d) }}">@csrf<button class="btn btn-teal btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Post Goods Issue</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">Belum ada delivery. Buat dulu lewat VL01N.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
@endsection
