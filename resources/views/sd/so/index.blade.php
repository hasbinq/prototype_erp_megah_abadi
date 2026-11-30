@extends('layouts.app')
@section('title', 'VA03 Sales Order')
@section('content')
    <x-page-header title="Daftar Sales Order" tcode="VA03" module="SD" badge="{{ $orders->count() }} dokumen" subtitle="Pilih sales order untuk melihat item, status, dan document flow.">
        @if (auth()->user()->canTcode('VA01'))<a href="{{ route('sd.so.create') }}" class="btn btn-navy"><i class="bi bi-plus-lg me-1"></i> Buat SO (VA01)</a>@endif
    </x-page-header>
    <div class="card-erp">
        <div class="table-responsive">
            <table class="table table-erp">
                <thead><tr><th>Sales Order</th><th>Sold-to party</th><th>Tgl dokumen</th><th>Req. delivery</th><th class="num">Net value</th><th>Status</th><th>Dibuat oleh</th></tr></thead>
                <tbody>
                @forelse ($orders as $so)
                    <tr>
                        <td><a class="doc-no" href="{{ route('sd.so.show', $so) }}">{{ $so->number }}</a><div class="small text-muted">OR · DC {{ $so->dist_channel }}</div></td>
                        <td>{{ $so->customer->code }}<div class="small text-muted">{{ $so->customer->name }}</div></td>
                        <td>{{ tgl($so->doc_date) }}</td><td>{{ tgl($so->req_delivery_date) }}</td>
                        <td class="num">{{ rupiah($so->net_value) }}</td>
                        <td><x-status :value="$so->status"/></td>
                        <td class="small text-muted">{{ $so->creator?->username }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">Belum ada sales order.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
