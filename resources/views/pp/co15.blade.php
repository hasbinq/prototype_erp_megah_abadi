@extends('layouts.app')
@section('title', 'CO15 Konfirmasi')
@section('content')
    <x-page-header title="Enter Production Order Confirmation" tcode="CO15" module="PP" badge="Final confirmation"
                   subtitle="QC dulu (kadar, berat, visual). Setelah lolos, komponen keluar (261), FG masuk dengan lot (101), dan biaya tercatat di CO."/>

    @include('partials.so-picker', ['action' => route('pp.co15'), 'param' => 'order', 'label' => 'Production order', 'placeholder' => 'mis. PRD1000001',
        'options' => $released->mapWithKeys(fn ($o) => [$o->number => $o->material->code.' × '.qty($o->qty, 0).($o->available ? ' · siap' : ' · komponen kurang')])])

    @if ($order)
        @php $bomWeight = $order->material->bom?->computedWeight(); @endphp
        <form method="post" action="{{ route('pp.co15.store', $order) }}">
            @csrf
            <div class="row g-3">
                <div class="col-xl-7">
                    <div class="card-erp mb-3">
                        <div class="card-head"><h6><i class="bi bi-gear"></i> {{ $order->number }} · {{ $order->material->code }} {{ $order->material->name }}</h6><x-status :value="$order->status"/></div>
                        <div class="card-body row g-3">
                            <div class="col-md-4"><label class="form-label">Yield to confirm</label><input type="number" step="0.001" name="yield_qty" class="form-control req" value="{{ old('yield_qty', $order->qty) }}"></div>
                            <div class="col-md-4"><label class="form-label">UoM</label><input class="form-control" value="{{ $order->uom }}" readonly></div>
                            <div class="col-md-4"><label class="form-label">Confirmation type</label><input class="form-control" value="Final confirmation" readonly></div>
                        </div>
                    </div>
                    <div class="card-erp teal">
                        <div class="card-head"><h6><i class="bi bi-clipboard-check"></i> Quality check (di dalam PP)</h6><span class="small text-muted">Spesifikasi dari BOM</span></div>
                        <div class="card-body row g-3">
                            <div class="col-md-4"><div class="p-3 rounded-3 h-100" style="background:var(--bg-soft)">
                                <div class="small text-muted">Kadar target</div><div class="fw-bold fs-5">{{ $order->material->purity ? qty($order->material->purity * 100, 1).'%' : '-' }}</div>
                                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="qc_purity_ok" value="1" id="q1" @checked(old('qc_purity_ok'))><label class="form-check-label" for="q1">Kadar sesuai</label></div></div></div>
                            <div class="col-md-4"><div class="p-3 rounded-3 h-100" style="background:var(--bg-soft)">
                                <div class="small text-muted">Berat target (hitung BOM)</div><div class="fw-bold fs-5">{{ $bomWeight ? qty($bomWeight).' g' : '-' }}</div>
                                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="qc_weight_ok" value="1" id="q2" @checked(old('qc_weight_ok'))><label class="form-check-label" for="q2">Berat sesuai</label></div></div></div>
                            <div class="col-md-4"><div class="p-3 rounded-3 h-100" style="background:var(--bg-soft)">
                                <div class="small text-muted">Visual</div><div class="fw-bold fs-5">Spesifikasi</div>
                                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="qc_visual_ok" value="1" id="q3" @checked(old('qc_visual_ok'))><label class="form-check-label" for="q3">Visual sesuai</label></div></div></div>
                            <div class="col-md-4"><label class="form-label">Berat rata-rata hasil timbang (g/pcs)</label><input type="number" step="0.001" name="qc_avg_weight" class="form-control" value="{{ old('qc_avg_weight', $bomWeight) }}"></div>
                            <div class="col-md-8"><label class="form-label">Catatan QC</label><input name="qc_note" class="form-control" value="{{ old('qc_note', 'Lolos QC') }}"></div>
                        </div>
                        <div class="card-body border-top d-flex justify-content-between align-items-center">
                            <span class="small {{ $available ? 'text-success' : 'text-danger' }} fw-bold">{{ $available ? 'Semua komponen tersedia.' : 'Komponen belum cukup. Selesaikan PR/PO/GR dulu.' }}</span>
                            <button class="btn btn-navy" @disabled(! $available || $order->status !== 'REL')><i class="bi bi-check2-circle me-1"></i> Simpan konfirmasi</button>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5">
                    <div class="card-erp h-100"><div class="card-head"><h6><i class="bi bi-box-arrow-right"></i> Goods movement otomatis</h6></div>
                        <div class="table-responsive"><table class="table table-erp">
                            <thead><tr><th>Mvt</th><th>Material</th><th class="num">Qty</th><th class="num">Stok</th></tr></thead>
                            <tbody>
                            @foreach ($order->components as $c)
                                @php $s = $c->material->stockQty(); $need = $c->required_qty - $c->withdrawn_qty; @endphp
                                <tr><td class="mono">261</td><td>{{ $c->material->code }}</td><td class="num">{{ qty($need) }} {{ $c->uom }}</td><td class="num {{ $s < $need ? 'text-danger fw-bold' : '' }}">{{ qty($s) }}</td></tr>
                            @endforeach
                            <tr><td class="mono">101</td><td><b>{{ $order->material->code }}</b> → 0003</td><td class="num">{{ qty($order->qty, 0) }} {{ $order->uom }}</td><td class="num small text-muted">lot baru</td></tr>
                            </tbody></table></div></div>
                </div>
            </div>
        </form>
    @endif
@endsection
