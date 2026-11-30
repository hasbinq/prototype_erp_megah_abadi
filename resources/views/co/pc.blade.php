@extends('layouts.app')
@section('title', 'KE5Z Profit Center')
@section('content')
    <x-page-header title="Laporan Profit Center" tcode="KE5Z" module="CO" badge="Pendapatan & HPP per lini produk" subtitle="Billing (VF01) dan PGI (VL02N) mencatat profit center dari material (integrasi I4)."/>
    <div class="row g-3 mb-3">@foreach ($rows as $r)
        <div class="col-md-6"><div class="card-erp kpi"><div class="d-flex justify-content-between"><div class="lbl">{{ $r['pc']->code }} · {{ $r['pc']->name }}</div><div class="ico"><i class="bi bi-gem"></i></div></div>
            <div class="val">{{ rupiah($r['margin']) }}</div><div class="note">Pendapatan {{ rupiah($r['revenue']) }} · HPP {{ rupiah($r['cogs']) }} · margin {{ $r['revenue'] ? qty($r['margin'] / $r['revenue'] * 100, 1) : 0 }}%</div></div></div>
    @endforeach</div>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>PC</th><th>Akun</th><th>Dok. FI</th><th>Tanggal</th><th>Material</th><th>Customer</th><th class="num">Debit</th><th class="num">Kredit</th></tr></thead>
        <tbody>@forelse ($lineItems as $l)
            <tr><td><span class="chip gray">{{ $l->profit_center }}</span></td><td class="mono">{{ $l->gl_account }}</td><td><a class="doc-no" href="{{ route('fi.documents.show', $l->fi_document_id) }}">{{ $l->document->number }}</a></td><td>{{ tgl($l->document->posting_date) }}</td>
                <td>{{ $l->material?->code }}</td><td>{{ $l->customer?->code }}</td><td class="num">{{ $l->dc === 'D' ? rupiah($l->amount) : '' }}</td><td class="num">{{ $l->dc === 'C' ? rupiah($l->amount) : '' }}</td></tr>
        @empty <tr><td colspan="8" class="text-center text-muted py-5">Belum ada pendapatan atau HPP.</td></tr> @endforelse</tbody>
    </table></div></div>
@endsection
