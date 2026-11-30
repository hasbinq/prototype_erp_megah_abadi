@extends('layouts.app')
@section('title', 'FB03 Dokumen FI')
@section('content')
    <x-page-header title="Display Document (Jurnal FI)" tcode="FB03" module="FI" badge="Selalu seimbang: debit = kredit" subtitle="Semua jurnal di bawah dibuat otomatis oleh transaksi MM, SD, PP, atau FI."/>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('fi.documents.index') }}" class="chip {{ $type ? 'gray' : '' }}">Semua</a>
        @foreach (\App\Models\FiDocument::TYPES as $k => $v)<a href="{{ route('fi.documents.index', ['type' => $k]) }}" class="chip {{ $type === $k ? '' : 'gray' }}">{{ $k }} · {{ $v }}</a>@endforeach
    </div>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Dokumen</th><th>Thn</th><th>Jenis</th><th>Posting date</th><th>Keterangan</th><th>Referensi</th><th class="num">Total</th><th>Baris</th><th>User</th></tr></thead>
        <tbody>@foreach ($docs as $d)
            <tr><td><a class="doc-no" href="{{ route('fi.documents.show', $d) }}">{{ $d->number }}</a></td><td>{{ $d->fiscal_year }}</td><td><span class="chip navy">{{ $d->doc_type }}</span></td><td>{{ tgl($d->posting_date) }}</td>
                <td>{{ $d->header_text }}</td><td class="mono small">{{ $d->reference }}</td><td class="num">{{ rupiah($d->total) }}</td><td>{{ $d->lines_count }}</td><td class="small text-muted">{{ $d->creator?->username ?? 'SYSTEM' }}</td></tr>
        @endforeach</tbody></table></div>
        <div class="card-body">{{ $docs->links() }}</div></div>
@endsection
