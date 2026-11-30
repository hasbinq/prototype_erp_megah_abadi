@extends('layouts.app')
@section('title', 'CO01 Production Order')
@section('content')
    <x-page-header title="Production Order Create" tcode="CO01" module="PP" badge="Order type PP01 · plant 1000"
                   subtitle="Create → schedule → release → save. Release memecah BOM menjadi reservasi; komponen kurang menjadi PR (I2)."/>

    @if (! $plo && $openPlos->isNotEmpty())
        <div class="card-erp soft mb-3"><div class="card-body">
            <div class="fw-bold mb-2" style="color:var(--ink)">Planned order terbuka dari MD04</div>
            <div class="d-flex flex-wrap gap-2">@foreach ($openPlos as $p)
                <a href="{{ route('pp.prodorder.create', ['plo' => $p->id]) }}" class="chip navy"><span class="mono">{{ $p->number }}</span> <span class="fw-normal">{{ $p->material->code }} × {{ qty($p->qty, 0) }}</span></a>
            @endforeach</div>
        </div></div>
    @endif

    <form method="post" action="{{ route('pp.prodorder.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-xl-7">
                <div class="card-erp">
                    <div class="card-head"><h6><i class="bi bi-gear"></i> General data</h6>@if($plo)<span class="chip">Ref. planned order {{ $plo->number }}</span>@endif</div>
                    <div class="card-body row g-3">
                        @if ($plo)
                            <input type="hidden" name="planned_order_id" value="{{ $plo->id }}">
                            <div class="col-md-8"><label class="form-label">Material</label><input class="form-control" value="{{ $plo->material->code }} · {{ $plo->material->name }}" readonly></div>
                        @else
                            <div class="col-md-8"><label class="form-label">Material</label>
                                <select name="material_id" class="form-select req" onchange="location='{{ route('pp.prodorder.create') }}?material='+this.selectedOptions[0].dataset.code">
                                    <option value="">Pilih material…</option>
                                    @foreach ($materials as $m)<option value="{{ $m->id }}" data-code="{{ $m->code }}" @selected($material?->id === $m->id)>{{ $m->code }} · {{ $m->name }}</option>@endforeach
                                </select></div>
                        @endif
                        <div class="col-md-4"><label class="form-label">Total qty</label><input type="number" step="0.001" name="qty" class="form-control req" value="{{ old('qty', $plo?->qty ?? request('qty', 1)) }}"></div>
                        <div class="col-md-4"><label class="form-label">Plant</label><input class="form-control mono" value="1000" readonly></div>
                        <div class="col-md-4"><label class="form-label">Basic start</label><input type="date" name="start_date" class="form-control req" value="{{ old('start_date', ($plo?->start_date ?? today())->toDateString()) }}"></div>
                        <div class="col-md-4"><label class="form-label">Basic finish</label><input type="date" name="finish_date" class="form-control req" value="{{ old('finish_date', ($plo?->finish_date ?? today()->addDays(3))->toDateString()) }}"></div>
                        @if ($plo?->salesOrderItem)
                            <div class="col-12"><span class="chip navy">Untuk sales order {{ $plo->salesOrderItem->salesOrder->number }} item {{ $plo->salesOrderItem->item_no }}</span></div>
                        @endif
                    </div>
                    <div class="card-body border-top d-flex gap-2 justify-content-end">
                        <button name="action" value="save" class="btn btn-ghost"><i class="bi bi-save me-1"></i> Simpan (CRTD)</button>
                        <button name="action" value="release" class="btn btn-navy"><i class="bi bi-flag me-1"></i> Release & simpan</button>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card-erp h-100">
                    <div class="card-head"><h6><i class="bi bi-diagram-2"></i> Komponen dari BOM</h6></div>
                    <div class="table-responsive"><table class="table table-erp">
                        <thead><tr><th>Komponen</th><th class="num">Kebutuhan</th><th class="num">Stok</th></tr></thead>
                        <tbody>
                        @forelse ($preview as $c)
                            @php $stock = $c['material']->stockQty(); @endphp
                            <tr><td><b>{{ $c['material']->code }}</b><div class="small text-muted">{{ $c['material']->name }}</div></td>
                                <td class="num">{{ qty($c['qty']) }} {{ $c['uom'] }}</td>
                                <td class="num {{ $stock < $c['qty'] ? 'text-danger fw-bold' : '' }}">{{ qty($stock) }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-muted text-center py-4">Pilih material untuk melihat komponen.</td></tr>
                        @endforelse
                        </tbody></table></div>
                </div>
            </div>
        </div>
    </form>
@endsection
