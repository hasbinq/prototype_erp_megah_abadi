@extends('layouts.app')
@php $isV = $type === 'VENDOR'; $tc = $isV ? 'F-53' : 'F-28'; @endphp
@section('title', $tc.' Pembayaran')
@section('content')
    <x-page-header :title="$isV ? 'Post Outgoing Payments' : 'Post Incoming Payments'" :tcode="$tc" module="FI" badge="Bank 113100"
                   :subtitle="$isV ? 'Pilih open item vendor lalu post. Jurnal Dr Hutang / Cr Bank dan clearing otomatis.' : 'Pilih open item customer lalu post. Jurnal Dr Bank / Cr Piutang dan status SO menjadi Completed.'"/>
    <form method="get" class="mb-3 d-flex gap-2"><select name="partner" class="form-select" style="max-width:380px" onchange="this.form.submit()"><option value="">Semua {{ $isV ? 'vendor' : 'customer' }}</option>@foreach ($partners as $p)<option value="{{ $p->id }}" @selected($partner == $p->id)>{{ $p->code }} · {{ $p->name }}</option>@endforeach</select></form>
    <form method="post" action="{{ route($isV ? 'fi.f53.store' : 'fi.f28.store') }}">
        @csrf
        <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
            <thead><tr><th style="width:40px"><input type="checkbox" class="form-check-input" onclick="document.querySelectorAll('.pick').forEach(c => { c.checked = this.checked; }); sum()"></th><th>{{ $isV ? 'Vendor' : 'Customer' }}</th><th>Dokumen</th><th>Keterangan</th><th>Jatuh tempo</th><th class="num">Nilai</th></tr></thead>
            <tbody>
            @forelse ($lines as $l)
                @php $p = $isV ? $l->vendor : $l->customer; @endphp
                <tr><td><input type="checkbox" class="form-check-input pick" name="lines[]" value="{{ $l->id }}" data-amt="{{ $l->amount }}" onchange="sum()"></td>
                    <td><b>{{ $p?->code }}</b> <span class="small text-muted">{{ $p?->name }}</span></td><td class="doc-no">{{ $l->document->number }}</td><td class="small">{{ $l->text }}</td><td>{{ tgl($l->due_date) }}</td><td class="num fw-bold">{{ rupiah($l->amount) }}</td></tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Tidak ada open item.</td></tr>
            @endforelse
            </tbody></table></div>
            <div class="card-body border-top d-flex flex-wrap gap-3 justify-content-between align-items-center">
                <div class="d-flex gap-2 align-items-center"><label class="form-label m-0">Posting date</label><input type="date" name="posting_date" class="form-control form-control-sm" value="{{ now()->toDateString() }}"></div>
                <div>Jumlah dipilih <b id="sel" style="color:var(--ink)">Rp 0</b></div>
                <button class="btn btn-navy"><i class="bi bi-check2-circle me-1"></i> Post</button>
            </div></div>
    </form>
@endsection
@push('scripts')
<script>function sum() { let t = 0; document.querySelectorAll('.pick:checked').forEach(c => t += +c.dataset.amt); document.getElementById('sel').textContent = 'Rp ' + Math.round(t).toLocaleString('id-ID'); }</script>
@endpush
