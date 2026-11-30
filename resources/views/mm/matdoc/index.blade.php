@extends('layouts.app')
@section('title', 'MB51 Dokumen Material')
@section('content')
    <x-page-header title="Material Document List" tcode="MB51" module="MM" badge="{{ $docs->count() }} dokumen" subtitle="Semua pergerakan barang: 101 GR, 261 GI produksi, 601 GI delivery, 561 saldo awal."/>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Mat. doc</th><th>Mvt</th><th>Tanggal</th><th>Item</th><th class="num">Nilai</th><th>Dok. FI</th><th>Dibuat oleh</th></tr></thead>
        <tbody>@foreach ($docs as $d)
            <tr><td><a class="doc-no" href="{{ route('mm.matdoc.show', $d) }}">{{ $d->number }}</a></td><td><span class="chip navy mono">{{ $d->movement_type }}</span> <span class="small">{{ \App\Models\MaterialDocument::MOVEMENTS[$d->movement_type] ?? '' }}</span></td>
                <td>{{ tgl($d->posting_date) }}</td><td class="small">@foreach($d->items as $i){{ $i->material->code }} {{ qty($i->qty) }} {{ $i->uom }} <span class="mono text-muted">{{ $i->lot_number }}</span><br>@endforeach</td>
                <td class="num">{{ rupiah($d->items->sum('amount')) }}</td><td class="doc-no">{{ $d->fiDocument?->number }}</td><td class="small text-muted">{{ $d->creator?->username ?? 'SYSTEM' }}</td></tr>
        @endforeach</tbody></table></div></div>
@endsection
