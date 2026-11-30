@extends('layouts.app')
@section('title', 'KS03 Cost Center')
@section('content')
    <x-page-header title="Cost Center" tcode="KS03" module="CO" badge="Controlling area 1000" subtitle="Kategori F produksi, H servis, V penjualan, W administrasi.">
        @if (auth()->user()->canTcode('KS01'))<a href="{{ route('co.cc.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i> KS01</a>@endif
    </x-page-header>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Cost center</th><th>Nama</th><th>Kategori</th><th>Person responsible</th><th>Profit center</th><th>Valid</th></tr></thead>
        <tbody>@foreach ($costCenters as $c)<tr><td class="doc-no">{{ $c->code }}</td><td>{{ $c->name }}</td><td><span class="chip navy">{{ $c->category }}</span> {{ \App\Models\CostCenter::CATEGORIES[$c->category] ?? '' }}</td><td>{{ $c->person_responsible }}</td><td>{{ $c->profit_center }}</td><td class="small">{{ tgl($c->valid_from) }} – {{ tgl($c->valid_to) }}</td></tr>@endforeach</tbody>
    </table></div></div>
@endsection
