<?php

namespace App\Services;

use App\Events\BillingDocumentCreated;
use App\Events\GoodsIssuePosted;
use App\Events\SalesOrderCreated;
use App\Exceptions\ErpException;
use App\Models\Billing;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Material;
use App\Models\SalesOrder;
use App\Models\Setting;
use App\Models\StockLot;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Sales & Distribution: VA01 -> VL01N -> VL02N (PGI) -> VF01.
 */
class SalesService
{
    public function __construct(private InventoryService $inventory, private MrpService $mrp) {}

    /** VA01: buat sales order (order type OR). Cek stok & kebutuhan produksi lewat event (I1). */
    public function createOrder(array $data): SalesOrder
    {
        return DB::transaction(function () use ($data) {
            $customer = Customer::findOrFail($data['customer_id']);
            $so = SalesOrder::create([
                'number' => NumberRangeFactory::next('SO'),
                'order_type' => 'OR',
                'customer_id' => $customer->id,
                'sales_org' => '1000',
                'dist_channel' => $data['dist_channel'] ?? $customer->dist_channel,
                'division' => '00',
                'cust_reference' => $data['cust_reference'] ?? null,
                'doc_date' => now()->toDateString(),
                'req_delivery_date' => $data['req_delivery_date'],
                'status' => 'CONFIRMED',
                'created_by' => Auth::id(),
            ]);

            $net = 0;
            foreach (array_values($data['items']) as $i => $row) {
                $material = Material::findOrFail($row['material_id']);
                if ($material->type !== 'FG') {
                    throw new ErpException("Material {$material->code} bukan barang jadi (FG), tidak bisa dijual.");
                }
                $price = (float) ($row['price'] ?? 0) ?: (float) $material->sales_price;
                $value = round($price * $row['qty'], 2);
                $so->items()->create([
                    'item_no' => ($i + 1) * 10,
                    'material_id' => $material->id,
                    'qty' => $row['qty'],
                    'uom' => $material->base_uom,
                    'price' => $price,
                    'net_value' => $value,
                ]);
                $net += $value;
            }
            $so->update(['net_value' => $net, 'tax_amount' => round($net * Setting::taxRate(), 2)]);

            event(new SalesOrderCreated($so));

            return $so->fresh('items');
        });
    }

    /** Status SO dihitung ulang dari item, delivery, billing, dan pembayaran. */
    public function refreshStatus(SalesOrder $so): void
    {
        $so->load('items', 'billings');
        $items = $so->items;
        $allDelivered = $items->every(fn ($i) => $i->delivered_qty >= $i->qty);
        $anyDelivered = $items->contains(fn ($i) => $i->delivered_qty > 0);
        $allBilled = $items->every(fn ($i) => $i->billed_qty >= $i->qty);
        $waiting = $items->contains(fn ($i) => $i->requirement_qty > 0);

        $status = match (true) {
            $allBilled && $so->billings->isNotEmpty() && $so->billings->every(fn ($b) => $b->isPaid()) => 'COMPLETED',
            $allBilled => 'BILLED',
            $allDelivered => 'DELIVERED',
            $anyDelivered => 'PARTIALLY_DELIVERED',
            $waiting => 'WAITING_PRODUCTION',
            default => 'CONFIRMED',
        };
        $so->update(['status' => $status]);
    }

    /** VL01N: outbound delivery ref. SO dari shipping point 1000, lot FIFO atau hasil scan. */
    public function createDelivery(SalesOrder $so, array $data): Delivery
    {
        return DB::transaction(function () use ($so, $data) {
            $so = SalesOrder::lockForUpdate()->with('items.material')->findOrFail($so->id);
            $delivery = Delivery::create([
                'number' => NumberRangeFactory::next('DLV'),
                'sales_order_id' => $so->id,
                'shipping_point' => '1000',
                'delivery_date' => $data['delivery_date'] ?? now()->toDateString(),
                'status' => 'CREATED',
                'created_by' => Auth::id(),
            ]);

            $no = 0;
            foreach ($data['items'] as $itemId => $row) {
                $qty = round((float) ($row['qty'] ?? 0), 3);
                if ($qty <= 0) {
                    continue;
                }
                $item = $so->items->firstWhere('id', (int) $itemId);
                if (! $item) {
                    throw new ErpException('Item SO tidak ditemukan.');
                }
                $alreadyInDelivery = $item->deliveryItems()
                    ->whereHas('delivery', fn ($q) => $q->where('status', 'CREATED'))->sum('qty');
                $open = round($item->qty - $item->delivered_qty - $alreadyInDelivery, 3);
                if ($qty > $open + 0.0005) {
                    throw new ErpException("Item {$item->item_no}: qty kirim melebihi sisa SO (".qty($open, 0).' '.$item->uom.').');
                }
                if ($qty > $item->confirmed_qty - $item->delivered_qty + 0.0005) {
                    throw new ErpException("Item {$item->item_no}: baru ".qty($item->confirmed_qty - $item->delivered_qty, 0).' '.$item->uom.' yang terkonfirmasi. Tunggu production order selesai (CO15).');
                }

                $lot = trim($row['lot_number'] ?? '');
                if ($lot !== '') {
                    $stockLot = StockLot::where('lot_number', $lot)->where('material_id', $item->material_id)->first();
                    if (! $stockLot || $stockLot->qty + 0.0005 < $qty) {
                        throw new ErpException("Lot {$lot} tidak ditemukan untuk {$item->material->code} atau qty-nya kurang.");
                    }
                    $picks = [['lot_number' => $lot, 'qty' => $qty]];
                } else {
                    $picks = $this->inventory->pickLots($item->material, $qty);
                    if (round(array_sum(array_column($picks, 'qty')), 3) + 0.0005 < $qty) {
                        throw new ErpException("Stok {$item->material->code} di gudang 0003 tidak cukup untuk dikirim.");
                    }
                }
                foreach ($picks as $p) {
                    $delivery->items()->create([
                        'item_no' => (++$no) * 10,
                        'sales_order_item_id' => $item->id,
                        'material_id' => $item->material_id,
                        'qty' => $p['qty'],
                        'uom' => $item->uom,
                        'storage_location' => $item->material->storage_location,
                        'lot_number' => $p['lot_number'],
                    ]);
                }
            }
            if ($no === 0) {
                throw new ErpException('Tidak ada item yang dikirim. Isi qty kirim minimal satu item.');
            }
            DocumentFlowService::link($so, $delivery, 'SO -> delivery');

            return $delivery;
        });
    }

    /** VL02N Post Goods Issue (601): stok FG berkurang, jurnal HPP lewat event (I4). */
    public function postGoodsIssue(Delivery $delivery): Delivery
    {
        return DB::transaction(function () use ($delivery) {
            $delivery = Delivery::lockForUpdate()->with('items.material', 'items.salesOrderItem')->findOrFail($delivery->id);
            if ($delivery->status !== 'CREATED') {
                throw new ErpException("Delivery {$delivery->number} sudah di-PGI.");
            }
            $doc = $this->inventory->createDocument('601', 'DELIVERY', $delivery->id, 'PGI '.$delivery->number);
            foreach ($delivery->items as $item) {
                $this->inventory->issue($doc, $item->material, $item->qty, $item->lot_number, $item->storage_location);
                $soItem = $item->salesOrderItem;
                $soItem->update(['delivered_qty' => round($soItem->delivered_qty + $item->qty, 3)]);
            }
            $delivery->update(['status' => 'PGI', 'pgi_at' => now(), 'gi_material_document_id' => $doc->id]);
            DocumentFlowService::link($delivery, $doc, 'PGI 601');

            event(new GoodsIssuePosted($delivery, $doc));
            $this->refreshStatus($delivery->salesOrder);

            return $delivery;
        });
    }

    /** VF01: billing ref. delivery yang sudah PGI. Jurnal pendapatan lewat event (I4). */
    public function createBilling(Delivery $delivery): Billing
    {
        return DB::transaction(function () use ($delivery) {
            $delivery = Delivery::lockForUpdate()->with('items.salesOrderItem', 'items.material', 'salesOrder')->findOrFail($delivery->id);
            if ($delivery->status === 'CREATED') {
                throw new ErpException("Delivery {$delivery->number} belum di-PGI (VL02N). Billing belum bisa dibuat.");
            }
            if ($delivery->status === 'BILLED') {
                throw new ErpException("Delivery {$delivery->number} sudah ditagih.");
            }
            $so = $delivery->salesOrder;
            $billing = Billing::create([
                'number' => NumberRangeFactory::next('BIL'),
                'billing_type' => 'F2',
                'delivery_id' => $delivery->id,
                'sales_order_id' => $so->id,
                'customer_id' => $so->customer_id,
                'billing_date' => now()->toDateString(),
                'net_amount' => 0, 'tax_amount' => 0, 'gross_amount' => 0,
                'created_by' => Auth::id(),
            ]);
            $net = 0;
            foreach ($delivery->items as $i => $item) {
                $price = $item->salesOrderItem->price;
                $value = round($price * $item->qty, 2);
                $billing->items()->create([
                    'item_no' => ($i + 1) * 10,
                    'delivery_item_id' => $item->id,
                    'material_id' => $item->material_id,
                    'qty' => $item->qty,
                    'price' => $price,
                    'net_value' => $value,
                    'profit_center' => $item->material->profit_center,
                ]);
                $item->salesOrderItem->update(['billed_qty' => round($item->salesOrderItem->billed_qty + $item->qty, 3)]);
                $net += $value;
            }
            $tax = round($net * Setting::taxRate(), 2);
            $billing->update(['net_amount' => $net, 'tax_amount' => $tax, 'gross_amount' => round($net + $tax, 2)]);
            $delivery->update(['status' => 'BILLED']);
            DocumentFlowService::link($delivery, $billing, 'Delivery -> billing');

            event(new BillingDocumentCreated($billing));
            $this->refreshStatus($so);

            return $billing;
        });
    }
}
