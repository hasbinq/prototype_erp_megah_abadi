@extends('layouts.app')
@section('title', 'VL01N Outbound Delivery')
@section('content')
    <x-page-header title="Create Outbound Delivery with Order Reference" tcode="VL01N" module="SD" badge="Shipping point 1000"
                   subtitle="Lot FG dipilih otomatis (FIFO) atau dipindai dari label barcode."/>

    @include('partials.so-picker', ['action' => route('sd.delivery.create'), 'param' => 'so', 'label' => 'Sales order', 'placeholder' => 'Nomor SO, mis. 1000001',
        'options' => $openSos->mapWithKeys(fn ($s) => [$s->number => $s->customer->code.' · '.\App\Models\SalesOrder::STATUSES[$s->status]])])

    @if ($so)
        <form method="post" action="{{ route('sd.delivery.store', $so) }}">
            @csrf
            <div class="card-erp">
                <div class="card-head">
                    <h6><i class="bi bi-truck"></i> SO {{ $so->number }} · {{ $so->customer->name }}</h6>
                    <div class="d-flex gap-2 align-items-center"><label class="form-label m-0">Tgl kirim</label><input type="date" name="delivery_date" class="form-control form-control-sm" value="{{ now()->toDateString() }}"></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-erp">
                        <thead><tr><th>Item</th><th>Material</th><th class="num">Order qty</th><th class="num">Confirmed</th><th class="num">Sudah kirim</th><th class="num">Stok 0003</th><th style="width:130px">Qty kirim</th><th style="width:220px">Lot (scan / kosong = FIFO)</th></tr></thead>
                        <tbody>
                        @foreach ($so->items as $i)
                            @php $stock = $i->material->lots->where('storage_location', '0003')->sum('qty'); $sug = max(0, min($i->qty - $i->delivered_qty, $i->confirmed_qty - $i->delivered_qty, $stock)); @endphp
                            <tr>
                                <td class="mono">{{ $i->item_no }}</td>
                                <td><b>{{ $i->material->code }}</b><div class="small text-muted">{{ $i->material->name }}</div></td>
                                <td class="num">{{ qty($i->qty, 0) }}</td><td class="num">{{ qty($i->confirmed_qty, 0) }}</td><td class="num">{{ qty($i->delivered_qty, 0) }}</td>
                                <td class="num">{{ qty($stock, 0) }} {{ $i->uom }}</td>
                                <td><input type="number" step="1" min="0" name="items[{{ $i->id }}][qty]" class="form-control form-control-sm" value="{{ old('items.'.$i->id.'.qty', $sug) }}"></td>
                                <td><input name="items[{{ $i->id }}][lot_number]" class="form-control form-control-sm mono scan-input" placeholder="scan lot…" list="lots{{ $i->id }}">
                                    <datalist id="lots{{ $i->id }}">@foreach ($i->material->lots->where('qty', '>', 0) as $l)<option value="{{ $l->lot_number }}">{{ qty($l->qty, 0) }} {{ $i->uom }}</option>@endforeach</datalist></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-body border-top d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Qty kirim dibatasi oleh qty yang sudah terkonfirmasi dan stok gudang 0003.</span>
                    <button class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan delivery</button>
                </div>
            </div>
        </form>
    @endif
@endsection
