@extends('layouts.app')
@section('title', 'Production Order '.$order->number)
@section('content')
    @php
        $prs = $order->requisitions;
        $steps = [
            ['label' => 'Created', 'state' => 'done', 'doc' => $order->number],
            ['label' => 'Released', 'state' => $order->status === 'CRTD' ? 'now' : 'done'],
            ['label' => 'Komponen tersedia', 'state' => in_array($order->status, ['CNF', 'TECO']) || $available ? 'done' : ($order->status === 'REL' ? 'now' : 'todo')],
            ['label' => 'QC', 'state' => $order->status === 'TECO' ? 'done' : ($available ? 'now' : 'todo')],
            ['label' => 'Confirmed · GR FG', 'state' => $order->status === 'TECO' ? 'done' : 'todo', 'doc' => $order->lot_number],
        ];
    @endphp
    <x-page-header title="Production Order {{ $order->number }}" tcode="CO03" module="PP" :crumbs="['Production Order' => route('pp.prodorder.index')]"
                   badge="{{ $order->statusLabel() }}" subtitle="{{ $order->material->code }} · {{ $order->material->name }} · {{ qty($order->qty, 0) }} {{ $order->uom }}">
        <a href="{{ route('docflow.show', ['PRD', $order->id]) }}" class="btn btn-ghost"><i class="bi bi-diagram-3 me-1"></i> Document flow</a>
        @if ($order->status === 'CRTD' && auth()->user()->canTcode('CO01'))
            <form method="post" action="{{ route('pp.prodorder.release', $order) }}">@csrf<button class="btn btn-navy"><i class="bi bi-flag me-1"></i> Release</button></form>
        @elseif ($order->status === 'REL' && auth()->user()->canTcode('CO15'))
            <a href="{{ route('pp.co15', ['order' => $order->number]) }}" class="btn btn-teal"><i class="bi bi-clipboard-check me-1"></i> QC & konfirmasi (CO15)</a>
        @endif
    </x-page-header>

    <div class="card-erp soft mb-3"><div class="card-body"><x-steps :steps="$steps" title="Progress Plan-to-Produce"/></div></div>

    <div class="row g-3 mb-3">
        <div class="col-md-3"><x-kpi label="Ref. sales order" :value="$order->salesOrderItem?->salesOrder->number ?? ($order->parent?->number ?? '-')" icon="bi-bag-check" :note="$order->salesOrderItem ? $order->salesOrderItem->salesOrder->customer->name : ($order->parent ? 'order induk' : 'tanpa SO')"/></div>
        <div class="col-md-3"><x-kpi label="Biaya bahan" :value="rupiah($order->material_cost)" icon="bi-boxes" tone="amber" note="GI 261 komponen"/></div>
        <div class="col-md-3"><x-kpi label="Ongkos produksi" :value="rupiah($order->activity_cost)" icon="bi-person-gear" tone="navy" :note="'Alokasi dari '.$order->cost_center"/></div>
        <div class="col-md-3"><x-kpi label="Lot hasil produksi" :value="$order->lot_number ?? '-'" icon="bi-upc" :note="$order->lot_number ? 'Total '.rupiah($order->totalCost()) : 'Dibuat saat CO15'"/></div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8">
            <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-diagram-2"></i> Komponen (reservasi)</h6>
                    @if ($order->status === 'REL')<span class="chip {{ $available ? '' : 'amber' }}">{{ $available ? 'Material available' : 'Menunggu komponen' }}</span>@endif</div>
                <div class="table-responsive"><table class="table table-erp">
                    <thead><tr><th>Item</th><th>Komponen</th><th class="num">Kebutuhan</th><th class="num">Diambil</th><th class="num">Stok saat ini</th><th>Gudang</th><th>Rumus</th></tr></thead>
                    <tbody>@foreach ($order->components as $c)
                        @php $stock = $c->material->stockQty(); @endphp
                        <tr><td class="mono">{{ $c->item_no }}</td><td><b>{{ $c->material->code }}</b> {{ $c->material->name }}</td>
                            <td class="num">{{ qty($c->required_qty) }} {{ $c->uom }}</td><td class="num">{{ qty($c->withdrawn_qty) }}</td>
                            <td class="num {{ $order->status === 'REL' && $stock < $c->required_qty - $c->withdrawn_qty ? 'text-danger fw-bold' : '' }}">{{ qty($stock) }}</td>
                            <td class="mono">{{ $c->storage_location }}</td><td class="small mono">{{ $c->formula }}</td></tr>
                    @endforeach</tbody></table></div></div>

            @if ($order->coLines->isNotEmpty())
                <div class="card-erp teal"><div class="card-head"><h6><i class="bi bi-pie-chart"></i> Biaya di order (CO) · integrasi I2 PP → CO</h6></div>
                    <div class="table-responsive"><table class="table table-erp">
                        <thead><tr><th>Dok. CO</th><th>Cost element</th><th>Keterangan</th><th class="num">Nilai</th></tr></thead>
                        <tbody>@foreach ($order->coLines as $l)
                            <tr><td><a class="doc-no" href="{{ route('co.documents.show', $l->co_document_id) }}">{{ $l->document->number }}</a></td><td class="mono">{{ $l->cost_element }}</td><td class="small">{{ $l->text }}</td><td class="num {{ $l->amount < 0 ? 'text-danger' : '' }}">{{ rupiah($l->amount) }}</td></tr>
                        @endforeach</tbody>
                        <tfoot><tr><td colspan="3">Saldo order (harus 0 setelah GR hasil produksi)</td><td class="num">{{ rupiah($order->coLines->sum('amount')) }}</td></tr></tfoot>
                    </table></div></div>
            @endif
        </div>
        <div class="col-xl-4">
            <div class="card-erp mb-3"><div class="card-head"><h6><i class="bi bi-cart"></i> PR otomatis (I2 PP → MM)</h6></div>
                <div class="card-body">
                    @forelse ($prs as $pr)
                        <div class="mb-2"><span class="doc-no">{{ $pr->number }}</span> <x-status :value="$pr->status"/>
                            <div class="small text-muted">{{ $pr->material->code }} {{ qty($pr->qty) }} {{ $pr->uom }} @foreach($pr->poItems as $pi) → PO <a href="{{ route('mm.po.show', $pi->purchase_order_id) }}" class="mono">{{ $pi->purchaseOrder->number }}</a>@endforeach</div></div>
                    @empty <div class="small text-muted">{{ $order->status === 'CRTD' ? 'PR dibuat saat release bila komponen kurang.' : 'Semua komponen cukup, tidak ada PR.' }}</div> @endforelse
                </div></div>
            <div class="card-erp"><div class="card-head"><h6><i class="bi bi-clipboard-check"></i> Konfirmasi & QC</h6></div>
                <div class="card-body">
                    @forelse ($order->confirmations as $c)
                        <div class="mb-1"><span class="doc-no">{{ $c->number }}</span> · {{ qty($c->yield_qty, 0) }} {{ $order->uom }} · {{ $c->creator?->username }}</div>
                        <div class="d-flex flex-wrap gap-1 mb-1"><span class="chip">Kadar OK</span><span class="chip">Berat OK</span><span class="chip">Visual OK</span></div>
                        <div class="small text-muted">Berat rata-rata {{ $c->qc_avg_weight ? qty($c->qc_avg_weight).' g' : '-' }} · {{ $c->qc_note }}</div>
                    @empty <div class="small text-muted">Belum dikonfirmasi.</div> @endforelse
                    <hr>
                    <div class="small text-muted">Created by {{ $order->creator?->username }} · {{ $order->created_at->format('d.m.Y H:i') }} WIB @if($order->released_at)<br>Released {{ $order->released_at->format('d.m.Y H:i') }}@endif</div>
                </div></div>
        </div>
    </div>
@endsection
