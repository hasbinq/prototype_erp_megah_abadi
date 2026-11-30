@extends('layouts.app')
@section('title', 'Document Flow')
@section('content')
    <x-page-header title="Document Flow" tcode="DOCFLOW" module="TOOLS" badge="Lintas modul" subtitle="Masukkan nomor dokumen apa pun (SO, PO, delivery, billing, production order, dokumen FI) untuk melihat seluruh rantainya."/>
    <form method="get" class="card-erp" style="max-width:640px"><div class="card-body d-flex gap-2">
        <input name="number" class="form-control mono scan-input" placeholder="mis. 1000001 atau 4500000001" autofocus>
        <button class="btn btn-navy">Tampilkan</button>
    </div></form>
    @php $last = \App\Models\SalesOrder::latest('id')->first(); @endphp
    @if ($last)<p class="mt-3 small">Contoh: <a href="{{ route('docflow.show', ['SO', $last->id]) }}" class="mono">SO {{ $last->number }}</a></p>@endif
@endsection
