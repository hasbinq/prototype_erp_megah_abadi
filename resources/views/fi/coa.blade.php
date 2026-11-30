@extends('layouts.app')
@section('title', 'FS00 Chart of Accounts')
@section('content')
    <x-page-header title="Chart of Accounts" tcode="FS00" module="FI" badge="Company code 1000 · IDR" subtitle="Akun neraca, laba rugi, dan cost element CO."/>
    <div class="card-erp"><div class="table-responsive"><table class="table table-erp">
        <thead><tr><th>Akun</th><th>Nama</th><th>Jenis</th><th>Cost element</th><th class="num">Saldo</th></tr></thead>
        <tbody>@foreach ($accounts as $a)
            <tr><td class="doc-no">{{ $a->number }}</td><td>{{ $a->name }}</td><td>{{ ['BS' => 'Neraca', 'PL' => 'Laba rugi', 'CO' => 'Hanya CO'][$a->type] }}</td>
                <td>@if($a->cost_element)<span class="chip {{ $a->cost_element === 'sekunder' ? 'amber' : 'navy' }}">{{ $a->cost_element }}</span>@endif</td>
                <td class="num">{{ $a->type === 'CO' ? '-' : rupiah($a->balance) }} <span class="small text-muted">{{ $a->balance > 0 ? 'D' : ($a->balance < 0 ? 'K' : '') }}</span></td></tr>
        @endforeach</tbody></table></div></div>
@endsection
