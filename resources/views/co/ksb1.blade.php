@extends('layouts.app')
@section('title', 'KSB1 Line Item')
@section('content')
    <x-page-header title="Cost Centers: Actual Line Items" tcode="KSB1" module="CO" badge="{{ $lines->count() }} baris" subtitle="Setiap baris menunjuk dokumen CO dan dokumen FI asalnya."/>
    <form method="get" class="mb-3"><select name="cc" class="form-select" style="max-width:320px" onchange="this.form.submit()"><option value="">Semua cost center</option>@foreach ($costCenters as $c)<option value="{{ $c->code }}" @selected($cc === $c->code)>{{ $c->code }} · {{ $c->name }}</option>@endforeach</select></form>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Cost center</th><th>Cost element</th><th>Dok. CO</th><th>Dok. FI</th><th>Tanggal</th><th>Keterangan</th><th>Order</th><th class="num">Nilai</th></tr></thead>
        <tbody>@forelse ($lines as $l)
            <tr><td class="mono fw-bold">{{ $l->cost_center }}</td><td class="mono">{{ $l->cost_element }} <span class="small text-muted">{{ $names[$l->cost_element] ?? '' }}</span></td>
                <td><a class="doc-no" href="{{ route('co.documents.show', $l->co_document_id) }}">{{ $l->document->number }}</a></td>
                <td class="mono small">{{ $l->document->fiDocument?->number ?? '-' }}</td><td>{{ tgl($l->document->posting_date) }}</td><td class="small">{{ $l->text }}</td>
                <td class="mono small">{{ $l->productionOrder?->number }}</td><td class="num {{ $l->amount < 0 ? 'text-danger' : '' }}">{{ rupiah($l->amount) }}</td></tr>
        @empty <tr><td colspan="8" class="text-center text-muted py-5">Belum ada line item.</td></tr> @endforelse</tbody>
        <tfoot><tr><td colspan="7">Total</td><td class="num">{{ rupiah($lines->sum('amount')) }}</td></tr></tfoot>
    </table></div></div>
@endsection
