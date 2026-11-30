<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Label lot {{ $lot->lot_number }}</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<style>
    body { font-family: "Plus Jakarta Sans", sans-serif; display: grid; place-items: center; min-height: 100vh; margin: 0; background: #f1f5f9; }
    .label { width: 340px; background: #fff; border: 2px solid #0b2447; border-radius: 12px; padding: 14px 16px; }
    .label h3 { margin: 0; font-size: 15px; color: #0b2447; } .label .m { font-size: 12px; color: #475569; }
    .label table { width: 100%; font-size: 11px; margin-top: 6px; } .label td:last-child { text-align: right; font-weight: 700; }
    .btn { margin-top: 14px; padding: 8px 16px; border-radius: 8px; border: 0; background: #0b2447; color: #fff; font-weight: 700; cursor: pointer; }
    @media print { body { background: #fff; } .btn { display: none; } }
</style></head>
<body><div>
    <div class="label">
        <h3>PT Megah Abadi · Plant 1000</h3>
        <div class="m">{{ $lot->material->code }} · {{ $lot->material->name }}</div>
        <svg id="bc"></svg>
        <table>
            <tr><td>Gudang</td><td>{{ $lot->storage_location }}</td></tr>
            <tr><td>Qty awal</td><td>{{ qty($lot->initial_qty) }} {{ $lot->material->base_uom }}</td></tr>
            @if ($lot->weight_gram)<tr><td>Berat</td><td>{{ qty($lot->weight_gram) }} g</td></tr>@endif
            @if ($lot->material->purity)<tr><td>Kadar</td><td>{{ qty($lot->material->purity * 100, 1) }}%</td></tr>@endif
            <tr><td>Asal</td><td>{{ $lot->productionOrder ? 'SPK '.$lot->productionOrder->number : ($lot->purchaseOrder ? 'PO '.$lot->purchaseOrder->number.' · '.$lot->purchaseOrder->vendor->code : 'Saldo awal') }}</td></tr>
            <tr><td>Tanggal</td><td>{{ $lot->created_at->format('d.m.Y') }}</td></tr>
        </table>
    </div>
    <button class="btn" onclick="window.print()">Cetak label</button>
</div>
<script>JsBarcode('#bc', @json($lot->lot_number), { format: 'CODE128', width: 2, height: 60, fontSize: 14, margin: 6 });</script>
</body></html>
