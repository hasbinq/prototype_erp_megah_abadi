@extends('layouts.app')
@section('title', 'Dokumen CO '.$doc->number)
@section('content')
    <x-page-header title="Dokumen CO {{ $doc->number }}" tcode="KSB1" module="CO" badge="{{ ['COIN' => 'Posting dari FI', 'RKL' => 'Alokasi aktivitas', 'GR' => 'Output production order'][$doc->business_transaction] ?? $doc->business_transaction }}"
                   subtitle="{{ $doc->text }} · {{ tgl($doc->posting_date) }} · {{ $doc->creator?->username ?? 'SYSTEM' }}">
        <a href="{{ route('docflow.show', ['CO', $doc->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if($doc->fiDocument)<a href="{{ route('fi.documents.show', $doc->fiDocument) }}" class="btn btn-ghost">Dok. FI {{ $doc->fiDocument->number }}</a>@endif
    </x-page-header>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Cost element</th><th>Cost center</th><th>Production order</th><th>Profit center</th><th>Keterangan</th><th class="num">Nilai</th></tr></thead>
        <tbody>@foreach ($doc->lines as $l)<tr><td class="mono">{{ $l->cost_element }} <span class="small text-muted">{{ $names[$l->cost_element] ?? '' }}</span></td><td class="mono">{{ $l->cost_center }}</td><td class="mono">{{ $l->productionOrder?->number }}</td><td>{{ $l->profit_center }}</td><td class="small">{{ $l->text }}</td><td class="num {{ $l->amount < 0 ? 'text-danger' : '' }}">{{ rupiah($l->amount) }}</td></tr>@endforeach</tbody>
    </table></div></div>
@endsection
