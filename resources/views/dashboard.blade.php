@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <x-page-header title="Dashboard Operasional PT Megah Abadi" badge="Real time · satu sumber data"
                   subtitle="Stok per gudang, status pesanan, produksi, open item AR/AP, dan biaya per cost center.">
        <div class="user-card">Pengguna aktif<b>{{ auth()->user()->name }}</b>{{ auth()->user()->roleLabel() }}</div>
    </x-page-header>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3"><x-kpi label="Sales order terbuka" :value="$soOpen" icon="bi-bag-check" note="Lihat VA03" :href="auth()->user()->canTcode('VA03') ? route('sd.so.index') : null"/></div>
        <div class="col-md-6 col-xl-3"><x-kpi label="Production order terbuka" :value="$openOrders->count()" icon="bi-gear-wide-connected" tone="amber" note="Status CRTD / REL"/></div>
        <div class="col-md-6 col-xl-3"><x-kpi label="Open item piutang (AR)" :value="rupiah($openAr)" icon="bi-arrow-down-left-circle" tone="navy" note="FBL5N" :href="auth()->user()->canTcode('FBL5N') ? route('fi.fbl5n', ['status' => 'open']) : null"/></div>
        <div class="col-md-6 col-xl-3"><x-kpi label="Open item hutang (AP)" :value="rupiah($openAp)" icon="bi-arrow-up-right-circle" tone="red" note="FBL1N" :href="auth()->user()->canTcode('FBL1N') ? route('fi.fbl1n', ['status' => 'open']) : null"/></div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card-erp teal mb-3">
                <div class="card-head"><h6><i class="bi bi-diagram-3"></i> Jejak 4 integrasi antarmodul</h6><a href="{{ route('docflow.index') }}" class="small fw-bold">Buka Document Flow →</a></div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($integrations as [$code, $flow, $desc, $count])
                            <div class="col-sm-6 col-lg-3">
                                <div class="p-3 rounded-3 h-100" style="background:#f4fbfa;border:1px solid var(--teal-line)">
                                    <div class="d-flex justify-content-between"><span class="chip">{{ $code }}</span><span class="fw-bold fs-5" style="color:var(--ink)">{{ $count }}</span></div>
                                    <div class="fw-bold mt-2" style="color:var(--ink)">{{ $flow }}</div>
                                    <div class="small text-muted">{{ $desc }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card-erp mb-3">
                <div class="card-head"><h6><i class="bi bi-boxes"></i> Nilai stok per gudang</h6><a href="{{ route('mm.stock') }}" class="small fw-bold">MMBE →</a></div>
                <div class="card-body">
                    @php $maxStock = max(1, $stockBySloc->max('value')); @endphp
                    @foreach ($stockBySloc as $s)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small mb-1">
                                <span><span class="mono fw-bold">{{ $s['code'] }}</span> {{ $s['name'] }} <span class="text-muted">· {{ $s['items'] }} material</span></span>
                                <span class="fw-bold" style="color:var(--ink)">{{ rupiah($s['value']) }}</span>
                            </div>
                            <div class="progress" style="height:8px"><div class="progress-bar" style="width: {{ $s['value'] / $maxStock * 100 }}%;background:var(--teal)"></div></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-erp">
                <div class="card-head"><h6><i class="bi bi-journal-text"></i> Dokumen FI terbaru</h6>@if(auth()->user()->canTcode('FB03'))<a href="{{ route('fi.documents.index') }}" class="small fw-bold">FB03 →</a>@endif</div>
                <div class="table-responsive">
                    <table class="table table-erp">
                        <thead><tr><th>Dokumen</th><th>Jenis</th><th>Keterangan</th><th class="num">Nilai</th><th>Dibuat oleh</th></tr></thead>
                        <tbody>
                        @forelse ($recentFi as $d)
                            <tr>
                                <td>@if(auth()->user()->canTcode('FB03'))<a class="doc-no" href="{{ route('fi.documents.show', $d) }}">{{ $d->number }}</a>@else<span class="doc-no">{{ $d->number }}</span>@endif</td>
                                <td><span class="chip navy">{{ $d->doc_type }}</span></td>
                                <td>{{ $d->header_text }}</td>
                                <td class="num">{{ rupiah($d->total) }}</td>
                                <td class="small text-muted">{{ $d->creator?->username ?? 'SYSTEM' }} · {{ $d->created_at->format('d.m H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada dokumen.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card-erp mb-3">
                <div class="card-head"><h6><i class="bi bi-bag-check"></i> Status sales order</h6></div>
                <div class="card-body">
                    @forelse (\App\Models\SalesOrder::STATUSES as $key => $label)
                        @if (($soByStatus[$key] ?? 0) > 0)
                            <div class="d-flex justify-content-between align-items-center mb-2"><x-status :value="$key"/><span class="fw-bold">{{ $soByStatus[$key] }}</span></div>
                        @endif
                    @empty @endforelse
                    @if ($soByStatus->isEmpty())<div class="text-muted small">Belum ada sales order. Mulai dari <span class="mono">VA01</span>.</div>@endif
                    <hr>
                    @foreach ($recentSo as $so)
                        <div class="d-flex justify-content-between small mb-1">
                            <span><span class="doc-no">{{ $so->number }}</span> {{ $so->customer->code }}</span><span>{{ rupiah($so->net_value) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-erp mb-3">
                <div class="card-head"><h6><i class="bi bi-gear-wide-connected"></i> Production order terbuka</h6></div>
                <div class="card-body">
                    @forelse ($openOrders as $o)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div><span class="doc-no">{{ $o->number }}</span><div class="small text-muted">{{ $o->material->code }} · {{ qty($o->qty, 0) }} {{ $o->uom }} · selesai {{ tgl($o->finish_date) }}</div></div>
                            <x-status :value="$o->status"/>
                        </div>
                    @empty
                        <div class="text-muted small">Tidak ada production order terbuka.</div>
                    @endforelse
                </div>
            </div>

            <div class="card-erp">
                <div class="card-head"><h6><i class="bi bi-pie-chart"></i> Biaya bulan ini per cost center</h6></div>
                <div class="card-body">
                    @foreach ($costByCc as $c)
                        @php $pct = $c['plan'] > 0 ? min(100, max(0, $c['actual'] / $c['plan'] * 100)) : 0; @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between small"><span><span class="mono fw-bold">{{ $c['code'] }}</span> {{ $c['name'] }}</span><span class="fw-bold">{{ rupiah($c['actual']) }}</span></div>
                            <div class="progress mt-1" style="height:6px"><div class="progress-bar" style="width: {{ $pct }}%;background:var(--ink)"></div></div>
                            <div class="small text-muted">Rencana per bulan {{ rupiah($c['plan']) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
