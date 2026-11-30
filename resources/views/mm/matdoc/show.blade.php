@extends('layouts.app')
@section('title', 'Material Document '.$doc->number)
@section('content')
    <x-page-header title="Material Document {{ $doc->number }}" tcode="MB51" module="MM" :crumbs="['Dokumen material' => route('mm.matdoc.index')]"
                   badge="Mvt {{ $doc->movement_type }} · {{ \App\Models\MaterialDocument::MOVEMENTS[$doc->movement_type] ?? '' }}" subtitle="{{ $doc->header_text }} · {{ $doc->creator?->username ?? 'SYSTEM' }} · {{ $doc->created_at->format('d.m.Y H:i') }} WIB">
        <a href="{{ route('docflow.show', ['MAT', $doc->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
    </x-page-header>
    <div class="card-erp mb-3"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Item</th><th>Material</th><th class="num">Qty</th><th>SLoc</th><th>Lot</th><th class="num">Nilai</th><th></th></tr></thead>
        <tbody>@foreach ($doc->items as $i)
            <tr><td class="mono">{{ $i->item_no }}</td><td><b>{{ $i->material->code }}</b> {{ $i->material->name }}</td><td class="num">{{ qty($i->qty) }} {{ $i->uom }}</td><td class="mono">{{ $i->storage_location }}</td>
                <td class="mono fw-bold">{{ $i->lot_number }}</td><td class="num">{{ rupiah($i->amount) }}</td>
                <td class="text-end">@if(in_array($doc->movement_type, ['101', '561']))<a href="{{ route('mm.lot.label', $i->lot_number) }}" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-upc me-1"></i> Label</a>@endif</td></tr>
        @endforeach</tbody></table></div></div>
    @if ($doc->fiDocument && auth()->user()->canTcode('FB03'))
        @php $fi = $doc->fiDocument->load('lines.account', 'lines.vendor', 'lines.customer'); @endphp
        <div class="card-erp teal"><div class="card-head"><h6><i class="bi bi-journal-text"></i> Dokumen akuntansi {{ $fi->number }}</h6><a href="{{ route('fi.documents.show', $fi) }}" class="small fw-bold">FB03 →</a></div>
            @include('partials.fi-lines', ['doc' => $fi])</div>
    @endif
@endsection
