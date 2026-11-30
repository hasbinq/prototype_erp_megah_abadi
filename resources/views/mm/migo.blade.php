@extends('layouts.app')
@section('title', 'MIGO Goods Receipt')
@section('content')
    <x-page-header title="Goods Receipt Purchase Order" tcode="MIGO" module="MM" badge="A01 Goods Receipt · R01 Purchase Order · Mvt 101"
                   subtitle="Nomor lot dibuat otomatis. Jurnal Dr Persediaan / Cr GR/IR terbentuk tanpa input ulang (integrasi I3)."/>
    @include('partials.so-picker', ['action' => route('mm.migo'), 'param' => 'po', 'label' => 'Purchase order', 'placeholder' => 'Nomor PO, mis. 4500000001',
        'options' => $openPos->mapWithKeys(fn ($p) => [$p->number => $p->vendor->code])])
    @if ($po)
        <form method="post" action="{{ route('mm.migo.store', $po) }}">
            @csrf
            <div class="card-erp">
                <div class="card-head"><h6><i class="bi bi-box-arrow-in-down"></i> PO {{ $po->number }} · {{ $po->vendor->name }}</h6><span class="small text-muted">Posting date {{ now()->format('d.m.Y') }}</span></div>
                <div class="table-responsive"><table class="table table-erp">
                    <thead><tr><th>Item</th><th>Material</th><th class="num">Qty PO</th><th class="num">Sudah diterima</th><th style="width:160px">Qty diterima</th><th>SLoc</th><th class="num">Nilai</th><th>Item OK</th></tr></thead>
                    <tbody>@foreach ($po->items as $i)
                        <tr><td class="mono">{{ $i->item_no }}</td><td><b>{{ $i->material->code }}</b> {{ $i->material->name }}</td>
                            <td class="num">{{ qty($i->qty) }} {{ $i->uom }}</td><td class="num">{{ qty($i->received_qty) }}</td>
                            <td><input type="number" step="0.001" min="0" name="items[{{ $i->id }}]" class="form-control form-control-sm req" value="{{ old('items.'.$i->id, $i->openGrQty()) }}" @disabled($i->openGrQty() <= 0)></td>
                            <td class="mono">{{ $i->storage_location }}</td><td class="num">{{ rupiah($i->openGrQty() * $i->price) }}</td>
                            <td><span class="chip"><i class="bi bi-check2"></i> OK</span></td></tr>
                    @endforeach</tbody></table></div>
                <div class="card-body border-top d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Setelah posting: stok naik, lot baru dibuat, harga rata-rata diperbarui, jurnal FI dibuat.</span>
                    <button class="btn btn-navy"><i class="bi bi-check2-circle me-1"></i> Post</button>
                </div>
            </div>
        </form>
    @endif
@endsection
