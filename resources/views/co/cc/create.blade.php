@extends('layouts.app')
@section('title', 'KS01 Buat Cost Center')
@section('content')
    <x-page-header title="Create Cost Center" tcode="KS01" module="CO" badge="Controlling area 1000" subtitle="Mengikuti guideline CO: kode, nama, person responsible, kategori, profit center, masa berlaku."/>
    <form method="post" action="{{ route('co.cc.store') }}" class="card-erp" style="max-width:820px">
        @csrf
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Cost center</label><input name="code" class="form-control req mono text-uppercase" value="{{ old('code', 'CC-') }}"></div>
            <div class="col-md-8"><label class="form-label">Nama</label><input name="name" class="form-control req" value="{{ old('name') }}"></div>
            <div class="col-md-6"><label class="form-label">Person responsible</label><input name="person_responsible" class="form-control req" value="{{ old('person_responsible') }}"></div>
            <div class="col-md-3"><label class="form-label">Kategori</label><select name="category" class="form-select req">@foreach (\App\Models\CostCenter::CATEGORIES as $k => $v)<option value="{{ $k }}" @selected(old('category') === $k)>{{ $k }} · {{ $v }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Profit center</label><select name="profit_center" class="form-select req">@foreach ($profitCenters as $p)<option value="{{ $p->code }}">{{ $p->code }} · {{ $p->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">Valid from</label><input type="date" name="valid_from" class="form-control req" value="{{ old('valid_from', now()->startOfYear()->toDateString()) }}"></div>
            <div class="col-md-3"><label class="form-label">Valid to</label><input type="date" name="valid_to" class="form-control req" value="{{ old('valid_to', '9999-12-31') }}"></div>
        </div>
        <div class="card-body border-top text-end"><button class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan</button></div>
    </form>
@endsection
