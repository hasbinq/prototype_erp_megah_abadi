@extends('layouts.app')
@section('title', 'MIRO Invoice')
@section('content')
    <x-page-header title="Enter Incoming Invoice" tcode="MIRO" module="MM" badge="Company code 1000 · PPN {{ $taxRate * 100 }}%"
                   subtitle="Sistem menyarankan qty dan nilai dari GR. Balance harus 0 sebelum bisa diposting."/>
    @include('partials.so-picker', ['action' => route('mm.miro'), 'param' => 'po', 'label' => 'Purchase order / scheduling agreement', 'placeholder' => 'Nomor PO',
        'options' => $candidates->mapWithKeys(fn ($p) => [$p->number => $p->vendor->code])])
    @if ($po && $proposal)
        <form method="post" action="{{ route('mm.miro.store', $po) }}">
            @csrf
            <div class="row g-3">
                <div class="col-xl-8">
                    <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-receipt"></i> Basic data · {{ $po->vendor->code }} {{ $po->vendor->name }}</h6></div>
                        <div class="card-body row g-3">
                            <div class="col-md-4"><label class="form-label">Invoice date</label><input type="date" name="invoice_date" class="form-control req" value="{{ old('invoice_date', now()->toDateString()) }}"></div>
                            <div class="col-md-4"><label class="form-label">Reference (no. faktur)</label><input name="reference" class="form-control req" value="{{ old('reference', 'INV-'.$po->vendor->code.'-'.date('ymd')) }}"></div>
                            <div class="col-md-4"><label class="form-label">Amount (termasuk PPN)</label><input type="number" step="0.01" name="gross_amount" id="amount" class="form-control req" value="{{ old('gross_amount') }}" placeholder="{{ $proposal['gross'] }}"></div>
                            <div class="col-12"><label class="form-label">Text</label><input name="text" class="form-control" value="{{ old('text', 'Tagihan PO '.$po->number) }}"></div>
                        </div></div>
                    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
                        <thead><tr><th>Item</th><th>Material</th><th class="num">Qty (dari GR)</th><th class="num">Harga</th><th class="num">Amount</th></tr></thead>
                        <tbody>@forelse ($proposal['rows'] as $r)
                            <tr><td class="mono">{{ $r['item']->item_no }}</td><td><b>{{ $r['item']->material->code }}</b> {{ $r['item']->material->name }}</td><td class="num">{{ qty($r['qty']) }} {{ $r['item']->uom }}</td><td class="num">{{ rupiah($r['item']->price) }}</td><td class="num">{{ rupiah($r['amount']) }}</td></tr>
                        @empty <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada GR yang belum ditagih.</td></tr> @endforelse</tbody></table></div></div>
                </div>
                <div class="col-xl-4">
                    <div class="card-erp soft"><div class="card-body">
                        <div class="d-flex justify-content-between"><span>Nilai GR (net)</span><b>{{ rupiah($proposal['net']) }}</b></div>
                        <div class="d-flex justify-content-between"><span>PPN masukan</span><b>{{ rupiah($proposal['tax']) }}</b></div>
                        <div class="d-flex justify-content-between"><span>Total</span><b>{{ rupiah($proposal['gross']) }}</b></div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5"><span>Balance</span><b id="balance" class="text-danger">-</b></div>
                        <button type="button" class="btn btn-ghost btn-sm w-100 mt-2" onclick="document.getElementById('amount').value={{ $proposal['gross'] }};bal()">Isi amount sesuai GR + PPN</button>
                        <button class="btn btn-navy w-100 mt-2" id="postBtn"><i class="bi bi-check2-circle me-1"></i> Post</button>
                    </div></div>
                </div>
            </div>
        </form>
        @push('scripts')
        <script>
            const gross = {{ $proposal['gross'] }};
            function bal() { const a = +document.getElementById('amount').value || 0; const b = Math.round((a - gross) * 100) / 100; const el = document.getElementById('balance');
                el.textContent = 'Rp ' + b.toLocaleString('id-ID'); el.className = b === 0 ? 'text-success' : 'text-danger'; document.getElementById('postBtn').disabled = b !== 0; }
            document.getElementById('amount').addEventListener('input', bal); bal();
        </script>
        @endpush
    @endif
@endsection
