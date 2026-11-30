@extends('layouts.app')
@section('title', 'KP06 Rencana Biaya')
@section('content')
    <x-page-header title="Change Cost Element / Activity Input Planning" tcode="KP06" module="CO" badge="Version 0 · tahun {{ $year }}" subtitle="Rencana biaya setahun per cost center dan cost element. Dipakai sebagai kolom Plan di S_ALR_87013611."/>
    <form method="post" action="{{ route('co.kp06.store') }}">
        @csrf <input type="hidden" name="year" value="{{ $year }}">
        <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
            <thead><tr><th>Cost center</th>@foreach ($elements as $e)<th class="num">{{ $e->number }}<div class="fw-normal text-lowercase">{{ $e->name }}</div></th>@endforeach</tr></thead>
            <tbody>@foreach ($costCenters as $c)
                <tr><td><b>{{ $c->code }}</b><div class="small text-muted">{{ $c->name }}</div></td>
                    @foreach ($elements as $e)<td><input type="number" step="1000" name="plan[{{ $c->code }}][{{ $e->number }}]" class="form-control form-control-sm text-end" value="{{ isset($plans[$c->code.'|'.$e->number]) ? (int) $plans[$c->code.'|'.$e->number]->plan_amount : '' }}"></td>@endforeach</tr>
            @endforeach</tbody></table></div>
            <div class="card-body border-top text-end"><button class="btn btn-navy"><i class="bi bi-save me-1"></i> Simpan rencana</button></div></div>
    </form>
@endsection
