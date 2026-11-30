@extends('layouts.app')
@section('title', 'VF01 Billing')
@section('content')
    <x-page-header title="Create Billing Document" tcode="VF01" module="SD" badge="Billing type F2"
                   subtitle="Billing dibuat dari delivery yang sudah di-PGI. Jurnal piutang, pendapatan, dan PPN keluaran terbentuk otomatis (I4)."/>
    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Delivery</th><th>Sales order</th><th>Customer</th><th>Item</th><th class="num">Perkiraan net</th><th></th></tr></thead>
            <tbody>
            @forelse ($candidates as $d)
                <tr class="{{ $selected == $d->number ? 'table-success' : '' }}">
                    <td class="doc-no">{{ $d->number }}</td><td class="doc-no">{{ $d->salesOrder->number }}</td><td>{{ $d->salesOrder->customer->code }} · {{ $d->salesOrder->customer->name }}</td>
                    <td class="small">@foreach($d->items as $i){{ $i->material->code }} × {{ qty($i->qty, 0) }}<br>@endforeach</td>
                    <td class="num">{{ rupiah($d->items->sum(fn ($i) => $i->qty * $i->salesOrderItem->price)) }}</td>
                    <td class="text-end"><form method="post" action="{{ route('sd.billing.store', $d) }}">@csrf<button class="btn btn-navy btn-sm"><i class="bi bi-receipt me-1"></i> Buat billing</button></form></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Tidak ada delivery yang siap ditagih. Lakukan PGI dulu di VL02N.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
@endsection
