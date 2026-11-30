@extends('layouts.app')
@section('title', 'Biaya Production Order')
@section('content')
    <x-page-header title="Analisis Biaya Production Order" tcode="KKBC_ORD" module="CO" badge="Order = cost object" subtitle="Bahan (400000) + ongkos produksi (943000) dikreditkan oleh GR hasil produksi (895000). Saldo akhir 0."/>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Order</th><th>Material</th><th class="num">Qty</th><th class="num">400000 Bahan</th><th class="num">943000 Ongkos</th><th class="num">895000 Output</th><th class="num">Saldo</th><th class="num">Biaya / unit</th></tr></thead>
        <tbody>@forelse ($orders as $r)
            @php $o = $r['order']; @endphp
            <tr><td><a class="doc-no" href="{{ route('pp.prodorder.show', $o) }}">{{ $o->number }}</a> <x-status :value="$o->status"/></td><td>{{ $o->material->code }}</td><td class="num">{{ qty($o->qty, 0) }}</td>
                <td class="num">{{ rupiah($r['by']['400000'] ?? 0) }}</td><td class="num">{{ rupiah($r['by']['943000'] ?? 0) }}</td><td class="num text-danger">{{ rupiah($r['by']['895000'] ?? 0) }}</td>
                <td class="num fw-bold">{{ rupiah($r['balance']) }}</td><td class="num">{{ $o->confirmed_qty ? rupiah($o->totalCost() / $o->confirmed_qty) : '-' }}</td></tr>
        @empty <tr><td colspan="8" class="text-center text-muted py-5">Belum ada production order.</td></tr> @endforelse</tbody>
    </table></div></div>
@endsection
