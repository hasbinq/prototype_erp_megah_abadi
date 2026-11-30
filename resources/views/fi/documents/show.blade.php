@extends('layouts.app')
@section('title', 'Dokumen FI '.$doc->number)
@section('content')
    <x-page-header title="Dokumen FI {{ $doc->number }} / {{ $doc->fiscal_year }}" tcode="FB03" module="FI" :crumbs="['Dokumen FI' => route('fi.documents.index')]"
                   badge="{{ $doc->doc_type }} · {{ \App\Models\FiDocument::TYPES[$doc->doc_type] ?? '' }}" subtitle="{{ $doc->header_text }} · posting {{ tgl($doc->posting_date) }} · {{ $doc->creator?->username ?? 'SYSTEM' }} {{ $doc->created_at->format('H:i') }} WIB">
        <a href="{{ route('docflow.show', ['FI', $doc->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
    </x-page-header>
    <div class="card-erp mb-3">@include('partials.fi-lines')</div>
    @foreach ($doc->coDocuments as $co)
        <div class="card-erp teal"><div class="card-head"><h6><i class="bi bi-pie-chart"></i> Diteruskan ke CO · dokumen {{ $co->number }}</h6><a class="small fw-bold" href="{{ route('co.documents.show', $co) }}">Buka →</a></div>
            <div class="table-responsive"><table class="table table-erp"><thead><tr><th>Cost element</th><th>Objek</th><th class="num">Nilai</th></tr></thead>
                <tbody>@foreach ($co->lines as $l)<tr><td class="mono">{{ $l->cost_element }}</td><td>{{ $l->cost_center }} {{ $l->production_order_id ? '· order '.$l->productionOrder?->number : '' }}</td><td class="num">{{ rupiah($l->amount) }}</td></tr>@endforeach</tbody></table></div></div>
    @endforeach
@endsection
