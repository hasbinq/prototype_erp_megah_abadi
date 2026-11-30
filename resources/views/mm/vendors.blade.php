@extends('layouts.app')
@section('title', 'XK03 Vendor')
@section('content')
    <x-page-header title="Vendor Master" tcode="XK03" module="MM" badge="Recon account 160000" subtitle="Pemasok emas, perak, batu, kemasan, dan non-stok."/>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Vendor</th><th>Nama</th><th>Kategori</th><th>Kota</th><th>Termin</th><th>Recon</th><th class="num">Jumlah PO</th></tr></thead>
        <tbody>@foreach ($vendors as $v)<tr><td class="doc-no">{{ $v->code }}</td><td>{{ $v->name }}</td><td>{{ $v->category }}</td><td>{{ $v->city }}</td><td>{{ $v->payment_terms_days ? $v->payment_terms_days.' hari' : 'tunai' }}</td><td class="mono">{{ $v->recon_account }}</td><td class="num">{{ $v->purchase_orders_count }}</td></tr>@endforeach</tbody>
    </table></div></div>
@endsection
