@extends('layouts.app')
@section('title', 'VA01 Buat Sales Order')
@section('content')
    <x-page-header title="Create Standard Order" tcode="VA01" module="SD" badge="Order type OR"
                   subtitle="Sistem langsung cek stok FG. Kekurangan diteruskan ke PP sebagai planned order (integrasi I1)."/>

    <form method="post" action="{{ route('sd.so.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card-erp mb-3">
                    <div class="card-head"><h6><i class="bi bi-card-heading"></i> Header</h6></div>
                    <div class="card-body row g-3">
                        <div class="col-md-3"><label class="form-label">Order Type</label><input class="form-control mono" value="OR" readonly></div>
                        <div class="col-md-3"><label class="form-label">Sales Org.</label><input class="form-control mono" value="1000" readonly></div>
                        <div class="col-md-3"><label class="form-label">Distr. Channel</label>
                            <select name="dist_channel" id="dc" class="form-select req">
                                <option value="10" @selected(old('dist_channel') == '10')>10 Toko Pusat</option>
                                <option value="20" @selected(old('dist_channel') == '20')>20 Cabang</option>
                            </select></div>
                        <div class="col-md-3"><label class="form-label">Division</label><input class="form-control mono" value="00" readonly></div>
                        <div class="col-md-6"><label class="form-label">Sold-To Party</label>
                            <select name="customer_id" id="cust" class="form-select req" required>
                                <option value="">Pilih customer…</option>
                                @foreach ($customers as $c)
                                    <option value="{{ $c->id }}" data-dc="{{ $c->dist_channel }}" @selected(old('customer_id') == $c->id)>{{ $c->code }} · {{ $c->name }}</option>
                                @endforeach
                            </select></div>
                        <div class="col-md-3"><label class="form-label">Cust. Reference</label><input name="cust_reference" class="form-control" value="{{ old('cust_reference', 'PO-TOKO-'.date('ymd')) }}"></div>
                        <div class="col-md-3"><label class="form-label">Req. Deliv. Date</label><input type="date" name="req_delivery_date" class="form-control req" value="{{ old('req_delivery_date', now()->addDays(7)->toDateString()) }}" required></div>
                    </div>
                </div>

                <div class="card-erp">
                    <div class="card-head"><h6><i class="bi bi-list-ol"></i> All Items</h6><button type="button" class="btn btn-ghost btn-sm" id="addRow"><i class="bi bi-plus-lg"></i> Tambah item</button></div>
                    <div class="table-responsive">
                        <table class="table table-erp" id="items">
                            <thead><tr><th style="width:70px">Item</th><th>Material</th><th style="width:120px">Order Qty</th><th style="width:70px">UoM</th><th style="width:150px" class="num">Harga</th><th style="width:160px" class="num">Net Value</th></tr></thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card-erp soft mb-3">
                    <div class="card-body">
                        <div class="fw-bold mb-2" style="color:var(--ink)">Ringkasan</div>
                        <div class="d-flex justify-content-between"><span>Net value</span><b id="tNet">Rp 0</b></div>
                        <div class="d-flex justify-content-between"><span>PPN {{ $taxRate * 100 }}%</span><b id="tTax">Rp 0</b></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5"><span>Total</span><b style="color:var(--ink)" id="tGross">Rp 0</b></div>
                        <button class="btn btn-navy w-100 mt-3"><i class="bi bi-save me-1"></i> Simpan (Save)</button>
                    </div>
                </div>
                <div class="card-erp">
                    <div class="card-head"><h6><i class="bi bi-boxes"></i> Stok FG tersedia (ATP)</h6></div>
                    <div class="card-body small">
                        @foreach ($materials as $m)
                            <div class="d-flex justify-content-between mb-1"><span><span class="mono fw-bold">{{ $m->code }}</span> {{ $m->name }}</span><b>{{ qty($m->atp, 0) }} {{ $m->base_uom }}</b></div>
                        @endforeach
                        <div class="text-muted mt-2">ATP = stok gudang 0003 dikurangi qty yang sudah dijanjikan ke SO lain.</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('scripts')
<script>
    @php
        $jsMaterials = $materials->map(fn ($m) => ['id' => $m->id, 'code' => $m->code, 'name' => $m->name, 'uom' => $m->base_uom, 'price' => $m->sales_price])->values();
        $jsItems = old('items', [['material_id' => $materials->firstWhere('code', 'FG-3001')?->id, 'qty' => 10]]);
    @endphp
    const materials = {!! json_encode($jsMaterials) !!};
    const taxRate = {{ $taxRate }};
    const oldItems = {!! json_encode(array_values($jsItems)) !!};
    const fmt = v => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    const tbody = document.querySelector('#items tbody');
    function addRow(data = {}) {
        const i = tbody.children.length;
        const tr = document.createElement('tr');
        tr.innerHTML = `<td class="mono">${(i + 1) * 10}</td>
            <td><select name="items[${i}][material_id]" class="form-select form-select-sm mat"><option value="">Pilih material FG…</option>
                ${materials.map(m => `<option value="${m.id}" ${m.id == data.material_id ? 'selected' : ''}>${m.code} · ${m.name}</option>`).join('')}</select></td>
            <td><input name="items[${i}][qty]" type="number" min="1" step="1" class="form-control form-control-sm qty" value="${data.qty ?? ''}"></td>
            <td class="uom text-muted">-</td>
            <td><input name="items[${i}][price]" type="number" min="0" class="form-control form-control-sm text-end price" value="${data.price ?? ''}"></td>
            <td class="num fw-bold val">Rp 0</td>`;
        tbody.appendChild(tr);
        tr.querySelector('.mat').addEventListener('change', e => { const m = materials.find(x => x.id == e.target.value); tr.querySelector('.price').value = m ? m.price : ''; calc(); });
        tr.querySelectorAll('input').forEach(el => el.addEventListener('input', calc));
        if (data.material_id && !data.price) { const m = materials.find(x => x.id == data.material_id); if (m) tr.querySelector('.price').value = m.price; }
        calc();
    }
    function calc() {
        let net = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const m = materials.find(x => x.id == tr.querySelector('.mat').value);
            tr.querySelector('.uom').textContent = m ? m.uom : '-';
            const v = (+tr.querySelector('.qty').value || 0) * (+tr.querySelector('.price').value || 0);
            tr.querySelector('.val').textContent = fmt(v); net += v;
        });
        document.getElementById('tNet').textContent = fmt(net);
        document.getElementById('tTax').textContent = fmt(net * taxRate);
        document.getElementById('tGross').textContent = fmt(net * (1 + taxRate));
    }
    oldItems.forEach(addRow);
    document.getElementById('addRow').addEventListener('click', () => addRow());
    document.getElementById('cust').addEventListener('change', e => { const dc = e.target.selectedOptions[0]?.dataset.dc; if (dc) document.getElementById('dc').value = dc; });
</script>
@endpush
