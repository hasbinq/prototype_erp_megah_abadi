@extends('layouts.app')
@section('title', 'MM03 Material')
@section('content')
    <x-page-header title="Display Material" tcode="MM03" module="MM" badge="{{ $materials->count() }} material" subtitle="Format kode RM / SC / FG + nomor urut, sesuai wishlist."/>
    <form class="mb-3" method="get"><input name="q" value="{{ $q }}" class="form-control scan-input" placeholder="Cari atau scan kode material…" style="max-width:380px"></form>
    <div class="card-erp"><div class="table-responsive">
        <table class="table table-erp">
            <thead><tr><th>Material</th><th>Deskripsi</th><th>Tipe</th><th>UoM</th><th>Gudang</th><th class="num">Stok</th><th class="num">Moving price</th><th class="num">Nilai stok</th><th>PC</th></tr></thead>
            <tbody>@foreach ($materials as $m)
                <tr><td><a class="doc-no" href="{{ route('mm.materials.show', $m->code) }}">{{ $m->code }}</a></td><td>{{ $m->name }}</td>
                    <td><span class="chip {{ ['RM' => 'navy', 'SC' => 'amber', 'FG' => ''][$m->type] }}">{{ $m->type }}</span></td><td>{{ $m->base_uom }}</td>
                    <td class="mono">{{ $m->storage_location }}</td><td class="num">{{ qty($m->valuated_qty) }}</td><td class="num">{{ rupiah($m->moving_price) }}</td>
                    <td class="num">{{ rupiah($m->valuated_value) }}</td><td><span class="chip gray">{{ $m->profit_center }}</span></td></tr>
            @endforeach</tbody>
        </table>
    </div></div>
@endsection
