@extends('layouts.app')
@section('title', 'VF03 Billing')
@section('content')
    <x-page-header title="Daftar Billing Document" tcode="VF03" module="SD" badge="{{ $billings->count() }} dokumen" subtitle="Status open item mengikuti pembayaran F-28."/>
    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Billing</th><th>Customer</th><th>Ref. SO / Delivery</th><th class="num">Net</th><th class="num">PPN</th><th class="num">Gross</th><th>Dok. FI</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($billings as $b)
                <tr><td><a class="doc-no" href="{{ route('sd.billing.show', $b) }}">{{ $b->number }}</a><div class="small text-muted">{{ tgl($b->billing_date) }}</div></td>
                    <td>{{ $b->customer->code }}</td><td class="mono small">{{ $b->salesOrder->number }} / {{ $b->delivery->number }}</td>
                    <td class="num">{{ rupiah($b->net_amount) }}</td><td class="num">{{ rupiah($b->tax_amount) }}</td><td class="num fw-bold">{{ rupiah($b->gross_amount) }}</td>
                    <td class="doc-no">{{ $b->fiDocument?->number }}</td>
                    <td>@if($b->isPaid())<span class="chip">Cleared</span>@else<span class="chip amber">Open item</span>@endif</td></tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">Belum ada billing.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div></div>
@endsection
