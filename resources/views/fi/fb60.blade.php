@extends('layouts.app')
@section('title', 'FB60 Invoice Vendor')
@section('content')
    <x-page-header title="Enter Vendor Invoice (non-stok)" tcode="FB60" module="FI" badge="Company code 1000" subtitle="Cost center wajib diisi supaya biaya muncul di laporan S_ALR_87013611."/>
    <form method="post" action="{{ route('fi.fb60.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-xl-8"><div class="card-erp"><div class="card-head"><h6><i class="bi bi-receipt"></i> Basic data</h6></div>
                <div class="card-body row g-3">
                    <div class="col-md-6"><label class="form-label">Vendor</label><select name="vendor_id" class="form-select req">@foreach ($vendors as $v)<option value="{{ $v->id }}" @selected(old('vendor_id', $vendors->firstWhere('code', 'VEND-04')?->id) == $v->id)>{{ $v->code }} · {{ $v->name }}</option>@endforeach</select></div>
                    <div class="col-md-3"><label class="form-label">Invoice date</label><input type="date" name="invoice_date" class="form-control req" value="{{ old('invoice_date', now()->toDateString()) }}"></div>
                    <div class="col-md-3"><label class="form-label">Reference</label><input name="reference" class="form-control" value="{{ old('reference', 'ATK-'.date('ymd')) }}"></div>
                    <div class="col-md-4"><label class="form-label">Amount (net)</label><input type="number" step="1" name="net_amount" id="net" class="form-control req" value="{{ old('net_amount', 750000) }}"></div>
                    <div class="col-md-4 d-flex align-items-end"><div class="form-check"><input type="checkbox" class="form-check-input" name="with_tax" value="1" id="tax" @checked(old('with_tax', true))><label class="form-check-label" for="tax">Hitung PPN masukan {{ $taxRate * 100 }}%</label></div></div>
                    <div class="col-md-4"><label class="form-label">Text</label><input name="text" class="form-control req" value="{{ old('text', 'Pembelian ATK kantor') }}"></div>
                    <div class="col-md-6"><label class="form-label">G/L account</label><select name="gl_account" class="form-select req">@foreach ($accounts as $a)<option value="{{ $a->number }}">{{ $a->number }} · {{ $a->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label">Cost center</label><select name="cost_center" class="form-select req"><option value="">Pilih cost center…</option>@foreach ($costCenters as $c)<option value="{{ $c->code }}" @selected(old('cost_center', 'CC-ADM') === $c->code)>{{ $c->code }} · {{ $c->name }}</option>@endforeach</select></div>
                </div></div></div>
            <div class="col-xl-4"><div class="card-erp soft"><div class="card-body">
                <div class="fw-bold mb-2" style="color:var(--ink)">Jurnal yang akan dibuat</div>
                <div class="small">Dr 476000 Biaya Perlengkapan Kantor (cost center)<br>Dr 154000 PPN Masukan<br>Cr 160000 Hutang Usaha (open item vendor)</div>
                <button class="btn btn-navy w-100 mt-3"><i class="bi bi-check2-circle me-1"></i> Post</button>
            </div></div></div>
        </div>
    </form>
@endsection
