@extends('layouts.app')
@section('title', 'XD03 Customer')
@section('content')
    <x-page-header title="Customer Master" tcode="XD03" module="SD" badge="Recon account 140000" subtitle="Data pelanggan untuk sales order dan open item piutang."/>
    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Customer</th><th>Nama</th><th>Distr. channel</th><th>Kota</th><th>Termin</th><th>Recon account</th><th class="num">Jumlah SO</th></tr></thead>
            <tbody>
            @foreach ($customers as $c)
                <tr><td class="doc-no">{{ $c->code }}</td><td>{{ $c->name }}</td><td>{{ $c->dist_channel }} {{ $c->dist_channel === '10' ? 'Toko Pusat' : 'Cabang' }}</td><td>{{ $c->city }}</td><td>{{ $c->payment_terms_days }} hari</td><td class="mono">{{ $c->recon_account }}</td><td class="num">{{ $c->sales_orders_count }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div></div>
@endsection
