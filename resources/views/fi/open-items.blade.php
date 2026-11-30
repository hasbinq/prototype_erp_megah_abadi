@extends('layouts.app')
@php $isV = $type === 'VENDOR'; $tc = $isV ? 'FBL1N' : 'FBL5N'; @endphp
@section('title', $tc.' Open Item')
@section('content')
    <x-page-header :title="$isV ? 'Vendor Line Item Display' : 'Customer Line Item Display'" :tcode="$tc" module="FI" :badge="$isV ? 'Recon account 160000' : 'Recon account 140000'"
                   subtitle="Open item muncul otomatis dari {{ $isV ? 'MIRO / FB60' : 'billing VF01' }} dan tertutup (cleared) setelah {{ $isV ? 'F-53' : 'F-28' }}.">
        @if (auth()->user()->canTcode($isV ? 'F-53' : 'F-28'))<a href="{{ route($isV ? 'fi.f53' : 'fi.f28', ['partner' => $partner]) }}" class="btn btn-navy"><i class="bi bi-cash-coin me-1"></i> {{ $isV ? 'Bayar (F-53)' : 'Terima bayar (F-28)' }}</a>@endif
    </x-page-header>
    <form method="get" class="card-erp mb-3"><div class="card-body d-flex flex-wrap gap-2 align-items-end">
        <div><label class="form-label">{{ $isV ? 'Vendor' : 'Customer' }}</label><select name="partner" class="form-select"><option value="">Semua</option>@foreach ($partners as $p)<option value="{{ $p->id }}" @selected($partner == $p->id)>{{ $p->code }} · {{ $p->name }}</option>@endforeach</select></div>
        <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="all" @selected($status === 'all')>Semua item</option><option value="open" @selected($status === 'open')>Open item</option><option value="cleared" @selected($status === 'cleared')>Cleared item</option></select></div>
        <button class="btn btn-navy">Execute</button>
    </div></form>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Status</th><th>{{ $isV ? 'Vendor' : 'Customer' }}</th><th>Dokumen</th><th>Jenis</th><th>Posting</th><th>Jatuh tempo</th><th>Keterangan</th><th class="num">Nilai</th><th>Clearing</th></tr></thead>
        <tbody>
        @forelse ($lines as $l)
            @php $p = $isV ? $l->vendor : $l->customer; $signed = $isV ? ($l->dc === 'C' ? $l->amount : -$l->amount) : ($l->dc === 'D' ? $l->amount : -$l->amount); @endphp
            <tr><td>@if($l->clearing_document_id)<span class="chip"><i class="bi bi-check2"></i> Cleared</span>@else<span class="chip amber">Open</span>@endif</td>
                <td>{{ $p?->code }}</td><td><a class="doc-no" href="{{ route('fi.documents.show', $l->fi_document_id) }}">{{ $l->document->number }}</a></td><td><span class="chip navy">{{ $l->document->doc_type }}</span></td>
                <td>{{ tgl($l->document->posting_date) }}</td><td>{{ tgl($l->due_date) }}</td><td class="small">{{ $l->text }}</td>
                <td class="num fw-bold {{ $signed < 0 ? 'text-danger' : '' }}">{{ rupiah($signed) }}</td><td class="mono small">{{ $l->clearingDocument?->number }}</td></tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted py-5">Tidak ada item.</td></tr>
        @endforelse
        </tbody>
        <tfoot><tr><td colspan="7">Saldo open item</td><td class="num">{{ rupiah($lines->whereNull('clearing_document_id')->sum(fn ($l) => $isV ? ($l->dc === 'C' ? $l->amount : -$l->amount) : ($l->dc === 'D' ? $l->amount : -$l->amount))) }}</td><td></td></tr></tfoot>
    </table></div></div>
@endsection
