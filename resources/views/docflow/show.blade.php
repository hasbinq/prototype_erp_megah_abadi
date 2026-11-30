@extends('layouts.app')
@section('title', 'Document Flow')
@section('content')
    <x-page-header title="Document Flow" tcode="DOCFLOW" module="TOOLS" badge="Akar: {{ $tree['label'] }} {{ $tree['number'] }}"
                   subtitle="Rantai dibangun dari referensi antar-dokumen yang dicatat otomatis oleh setiap integrasi. Dokumen yang dibuka ditandai bingkai teal.">
        <a href="{{ route('docflow.index') }}" class="btn btn-ghost"><i class="bi bi-search me-1"></i> Cari dokumen lain</a>
    </x-page-header>
    <div class="card-erp"><div class="card-body">
        <ul class="flow">@include('docflow.node', ['node' => $tree])</ul>
    </div></div>
    <div class="d-flex flex-wrap gap-2 mt-3 small">
        @foreach (['SD' => 'Sales & Distribution', 'PP' => 'Production Planning', 'MM' => 'Materials Management', 'FI' => 'Financial Accounting', 'CO' => 'Controlling'] as $k => $v)
            <span class="flow"><span class="mod {{ $k }}">{{ $k }}</span> {{ $v }}</span>
        @endforeach
    </div>
@endsection
