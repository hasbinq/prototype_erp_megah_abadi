@extends('layouts.app')
@section('title', 'ME21N Purchase Order')
@section('content')
    <x-page-header title="Create Purchase Order" tcode="ME21N" module="MM" badge="Standard PO · purch. org 1000 · group B01"
                   subtitle="Harga diambil dari material master (moving price) dan bisa diubah. Batu bisa dipesan dalam pcs atau karat (dual UoM)."/>
    @if ($openPrs->isNotEmpty())
        <div class="card-erp soft mb-3"><div class="card-body"><div class="fw-bold mb-2" style="color:var(--ink)">Document overview · PR terbuka</div>
            <div class="d-flex flex-wrap gap-2">@foreach ($openPrs as $p)<a href="{{ route('mm.po.create', ['pr' => $p->id]) }}" class="chip {{ $pr?->id === $p->id ? '' : 'navy' }}"><span class="mono">{{ $p->number }}</span> <span class="fw-normal">{{ $p->material->code }} {{ qty($p->qty) }} {{ $p->uom }}</span></a>@endforeach</div></div></div>
    @endif
    <form method="post" action="{{ route('mm.po.store') }}">
        @csrf
        <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-card-heading"></i> Header</h6></div>
            <div class="card-body row g-3">
                <div class="col-md-6"><label class="form-label">Vendor</label>
                    <select name="vendor_id" class="form-select req" required><option value="">Pilih vendor…</option>
                        @foreach ($vendors as $v)<option value="{{ $v->id }}" @selected(old('vendor_id', $pr && str_starts_with($pr->material->material_group, 'LOGAM') ? $vendors->firstWhere('code', 'VEND-01')?->id : null) == $v->id)>{{ $v->code }} · {{ $v->name }} ({{ $v->category }})</option>@endforeach
                    </select></div>
                <div class="col-md-2"><label class="form-label">Purch. Org</label><input class="form-control mono" value="1000" readonly></div>
                <div class="col-md-2"><label class="form-label">Purch. Group</label><input class="form-control mono" value="B01" readonly></div>
                <div class="col-md-2"><label class="form-label">Company code</label><input class="form-control mono" value="1000" readonly></div>
            </div></div>
        <div class="card-erp"><div class="card-head"><h6><i class="bi bi-list-ol"></i> Item overview</h6><button type="button" class="btn btn-ghost btn-sm" id="addRow"><i class="bi bi-plus-lg"></i> Tambah item</button></div>
            <div class="table-responsive"><table class="table table-erp" id="items">
                <thead><tr><th>Item</th><th>Material</th><th style="width:120px">PO qty</th><th style="width:100px">OUn</th><th style="width:150px">Net price / base UoM</th><th style="width:150px">Deliv. date</th><th class="num">Net value</th></tr></thead>
                <tbody></tbody></table></div>
            <div class="card-body border-top d-flex justify-content-between align-items-center">
                <div>Total net <b id="total" style="color:var(--ink)">Rp 0</b> <span class="small text-muted">· PO belum membuat jurnal, hanya komitmen.</span></div>
                <button class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan (Save)</button>
            </div></div>
    </form>
@endsection
@push('scripts')
<script>
    @php
        $jsMaterials = $materials->map(fn ($m) => ['id' => $m->id, 'code' => $m->code, 'name' => $m->name, 'uom' => $m->base_uom, 'price' => $m->moving_price,
            'days' => $m->planned_delivery_days, 'uoms' => $m->uoms->map(fn ($u) => ['uom' => $u->uom, 'f' => $u->to_base])->values()])->values();
        $jsItems = old('items', $pr ? [['material_id' => $pr->material_id, 'qty' => ceil($pr->qty), 'pr_id' => $pr->id, 'delivery_date' => $pr->delivery_date->toDateString()]] : [new stdClass]);
    @endphp
    const materials = {!! json_encode($jsMaterials) !!};
    const initial = {!! json_encode(array_values($jsItems)) !!};
    const tbody = document.querySelector('#items tbody');
    const fmt = v => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    const addDays = d => { const x = new Date(); x.setDate(x.getDate() + d); return x.toISOString().slice(0, 10); };
    function addRow(d = {}) {
        const i = tbody.children.length, tr = document.createElement('tr');
        tr.innerHTML = `<td class="mono">${(i + 1) * 10}<input type="hidden" name="items[${i}][pr_id]" value="${d.pr_id ?? ''}"></td>
            <td><select name="items[${i}][material_id]" class="form-select form-select-sm mat"><option value="">Pilih material…</option>${materials.map(m => `<option value="${m.id}" ${m.id == d.material_id ? 'selected' : ''}>${m.code} · ${m.name}</option>`).join('')}</select>
                ${d.pr_id ? '<span class="chip mt-1">dari PR</span>' : ''}</td>
            <td><input type="number" step="0.001" name="items[${i}][qty]" class="form-control form-control-sm qty" value="${d.qty ?? ''}"></td>
            <td><select name="items[${i}][uom]" class="form-select form-select-sm uom"></select></td>
            <td><input type="number" step="1" name="items[${i}][price]" class="form-control form-control-sm price" value="${d.price ?? ''}"></td>
            <td><input type="date" name="items[${i}][delivery_date]" class="form-control form-control-sm dd" value="${d.delivery_date ?? ''}"></td>
            <td class="num fw-bold val">Rp 0</td>`;
        tbody.appendChild(tr);
        const sel = tr.querySelector('.mat');
        const fill = (keep) => {
            const m = materials.find(x => x.id == sel.value);
            const u = tr.querySelector('.uom');
            u.innerHTML = m ? [`<option value="${m.uom}">${m.uom}</option>`, ...m.uoms.map(a => `<option value="${a.uom}" ${a.uom == d.uom ? 'selected' : ''}>${a.uom}</option>`)].join('') : '';
            if (m && !keep) { tr.querySelector('.price').value = m.price; if (!tr.querySelector('.dd').value) tr.querySelector('.dd').value = addDays(m.days); }
            calc();
        };
        sel.addEventListener('change', () => fill(false));
        tr.querySelectorAll('input,select.uom').forEach(el => el.addEventListener('input', calc));
        fill(!!d.price); if (d.material_id && !d.price) fill(false);
    }
    function calc() {
        let t = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const m = materials.find(x => x.id == tr.querySelector('.mat').value);
            const uom = tr.querySelector('.uom').value; const f = m ? (m.uoms.find(a => a.uom == uom)?.f ?? 1) : 1;
            const v = (+tr.querySelector('.qty').value || 0) * f * (+tr.querySelector('.price').value || 0);
            tr.querySelector('.val').textContent = fmt(v); t += v;
        });
        document.getElementById('total').textContent = fmt(t);
    }
    initial.forEach(addRow);
    document.getElementById('addRow').addEventListener('click', () => addRow());
</script>
@endpush
