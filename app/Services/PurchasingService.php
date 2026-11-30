<?php

namespace App\Services;

use App\Events\GoodsReceiptPosted;
use App\Events\InvoiceReceiptPosted;
use App\Exceptions\ErpException;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\MaterialDocument;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\Setting;
use App\Models\Vendor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Materials Management: ME21N (PO), MIGO (GR 101), MIRO (invoice).
 */
class PurchasingService
{
    public function __construct(private InventoryService $inventory) {}

    /** ME21N: PO dari PR atau manual. PO belum membuat jurnal (hanya komitmen). */
    public function createOrder(array $data): PurchaseOrder
    {
        return DB::transaction(function () use ($data) {
            $vendor = Vendor::findOrFail($data['vendor_id']);
            $po = PurchaseOrder::create([
                'number' => NumberRangeFactory::next('PO'),
                'vendor_id' => $vendor->id,
                'doc_date' => now()->toDateString(),
                'purch_org' => '1000',
                'purch_group' => 'B01',
                'company_code' => '1000',
                'status' => 'OPEN',
                'created_by' => Auth::id(),
            ]);
            $net = 0;
            foreach (array_values($data['items']) as $i => $row) {
                $material = Material::with('uoms')->findOrFail($row['material_id']);
                if ($material->procurement_type !== 'F') {
                    throw new ErpException("Material {$material->code} diproduksi sendiri, tidak bisa dibeli lewat PO.");
                }
                $uom = $row['uom'] ?? $material->base_uom;
                $baseQty = round($row['qty'] * $material->toBase($uom), 3);
                $price = (float) ($row['price'] ?? 0) ?: (float) $material->moving_price;
                $value = round($baseQty * $price, 2);
                $pr = ! empty($row['pr_id']) ? PurchaseRequisition::lockForUpdate()->find($row['pr_id']) : null;
                $poItem = $po->items()->create([
                    'item_no' => ($i + 1) * 10,
                    'material_id' => $material->id,
                    'purchase_requisition_id' => $pr?->id,
                    'order_qty' => $row['qty'],
                    'order_uom' => $uom,
                    'qty' => $baseQty,
                    'uom' => $material->base_uom,
                    'price' => $price,
                    'net_value' => $value,
                    'storage_location' => $material->storage_location,
                    'delivery_date' => $row['delivery_date'] ?? now()->addDays($material->planned_delivery_days)->toDateString(),
                ]);
                if ($pr) {
                    if ($pr->status !== 'OPEN') {
                        throw new ErpException("PR {$pr->number} sudah dikonversi menjadi PO.");
                    }
                    $pr->update(['status' => 'ORDERED']);
                    DocumentFlowService::link($pr, $po, 'PR -> PO item '.$poItem->item_no);
                }
                $net += $value;
            }
            $po->update(['net_value' => $net]);

            return $po;
        });
    }

    /** MIGO GR 101 ref. PO: stok + lot + moving average; jurnal lewat event (I3). */
    public function postGoodsReceipt(PurchaseOrder $po, array $items): MaterialDocument
    {
        return DB::transaction(function () use ($po, $items) {
            $po = PurchaseOrder::lockForUpdate()->with('items.material')->findOrFail($po->id);
            $doc = $this->inventory->createDocument('101', 'PO', $po->id, 'GR PO '.$po->number);
            $count = 0;
            foreach ($po->items as $item) {
                $qty = round((float) ($items[$item->id] ?? 0), 3);
                if ($qty <= 0) {
                    continue;
                }
                if ($qty > $item->openGrQty() + 0.0005) {
                    throw new ErpException("Item {$item->item_no}: qty GR melebihi sisa PO (".qty($item->openGrQty())." {$item->uom}).");
                }
                $this->inventory->receive($doc, $item->material, $qty, round($qty * $item->price, 2), [
                    'purchase_order_id' => $po->id,
                    'purchase_order_item_id' => $item->id,
                    'storage_location' => $item->storage_location,
                ]);
                $item->update(['received_qty' => round($item->received_qty + $qty, 3)]);
                $count++;
            }
            if ($count === 0) {
                throw new ErpException('Isi qty diterima minimal satu item.');
            }
            $po->load('items');
            $po->update(['status' => $po->items->every(fn ($i) => $i->received_qty >= $i->qty) ? 'RECEIVED' : 'PARTIAL']);
            DocumentFlowService::link($po, $doc, 'GR 101');

            event(new GoodsReceiptPosted($doc, $po));

            return $doc;
        });
    }

    /** Usulan MIRO: qty dan nilai dari GR yang belum ditagih. */
    public function proposeInvoice(PurchaseOrder $po): array
    {
        $rows = [];
        $net = 0;
        foreach ($po->items()->with('material')->get() as $item) {
            $q = $item->openInvoiceQty();
            if ($q <= 0) {
                continue;
            }
            $amount = round($q * $item->price, 2);
            $rows[] = ['item' => $item, 'qty' => $q, 'amount' => $amount];
            $net += $amount;
        }
        $tax = round($net * Setting::taxRate(), 2);

        return ['rows' => $rows, 'net' => $net, 'tax' => $tax, 'gross' => round($net + $tax, 2)];
    }

    /** MIRO: balance harus 0 (gross yang diketik = net + PPN). Jurnal lewat event (I3). */
    public function postInvoice(PurchaseOrder $po, array $data): Invoice
    {
        return DB::transaction(function () use ($po, $data) {
            $po = PurchaseOrder::lockForUpdate()->findOrFail($po->id);
            $proposal = $this->proposeInvoice($po);
            if (! $proposal['rows']) {
                throw new ErpException("Tidak ada GR atas PO {$po->number} yang belum ditagih.");
            }
            $balance = round((float) $data['gross_amount'] - $proposal['gross'], 2);
            if (abs($balance) > 0.001) {
                throw new ErpException('Balance tidak nol ('.rupiah($balance).'). Jumlah invoice harus sama dengan nilai GR + PPN '.rupiah($proposal['gross']).'.');
            }
            $invoice = Invoice::create([
                'number' => NumberRangeFactory::next('INV'),
                'type' => 'MIRO',
                'vendor_id' => $po->vendor_id,
                'purchase_order_id' => $po->id,
                'invoice_date' => $data['invoice_date'],
                'posting_date' => now()->toDateString(),
                'reference' => $data['reference'] ?? null,
                'text' => $data['text'] ?? null,
                'net_amount' => $proposal['net'],
                'tax_amount' => $proposal['tax'],
                'gross_amount' => $proposal['gross'],
                'created_by' => Auth::id(),
            ]);
            foreach ($proposal['rows'] as $i => $r) {
                $invoice->items()->create([
                    'item_no' => ($i + 1) * 10,
                    'purchase_order_item_id' => $r['item']->id,
                    'material_id' => $r['item']->material_id,
                    'qty' => $r['qty'],
                    'amount' => $r['amount'],
                    'gl_account' => '191100',
                ]);
                $r['item']->update(['invoiced_qty' => round($r['item']->invoiced_qty + $r['qty'], 3)]);
            }
            $po->update(['status' => 'INVOICED']);
            DocumentFlowService::link($po, $invoice, 'PO -> invoice');

            event(new InvoiceReceiptPosted($invoice));

            return $invoice;
        });
    }
}
