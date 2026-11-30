<?php

namespace Tests\Feature;

use App\Models\Billing;
use App\Models\Delivery;
use App\Models\FiDocumentLine;
use App\Models\Invoice;
use App\Models\Material;
use App\Models\PlannedOrder;
use App\Models\ProductionOrder;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\SalesOrder;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Skenario demo end-to-end (dokumen desain bagian F), dijalankan lewat route HTTP
 * dengan user per peran. Membuktikan integrasi I1-I4 tanpa input ulang.
 */
class SkenarioDemoTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function as(string $username): static
    {
        return $this->actingAs(User::where('username', $username)->first());
    }

    public function test_skenario_demo_8_langkah(): void
    {
        $fg = Material::where('code', 'FG-3001')->first();
        $gold = Material::where('code', 'RM-1001')->first();

        // 1. SALES-01 VA01: SO CUST-01, FG-3001 x 10 -> stok 0 -> kebutuhan 10 (I1)
        $this->as('SALES-01')->post(route('sd.so.store'), [
            'customer_id' => 1, 'dist_channel' => '10', 'req_delivery_date' => now()->addDays(7)->toDateString(),
            'items' => [['material_id' => $fg->id, 'qty' => 10]],
        ])->assertRedirect()->assertSessionHas('success');
        $so = SalesOrder::first();
        $this->assertSame('WAITING_PRODUCTION', $so->status);
        $this->assertEquals(10, $so->items[0]->requirement_qty);
        $plo = PlannedOrder::first();
        $this->assertEquals(10, $plo->qty);

        // SALES tidak boleh membuka MIGO (hak akses per T-code)
        $this->get(route('mm.migo'))->assertRedirect(route('dashboard'));

        // 2. PPIC-01 MD04 -> CO01 konversi + release -> PR emas 12,97 g (I2)
        $this->as('PPIC-01')->get(route('pp.md04', ['material' => 'FG-3001']))->assertOk()->assertSee($plo->number);
        $this->post(route('pp.prodorder.store'), [
            'planned_order_id' => $plo->id, 'qty' => 10, 'start_date' => today()->toDateString(),
            'finish_date' => today()->addDays(3)->toDateString(), 'action' => 'release',
        ])->assertRedirect();
        $order = ProductionOrder::first();
        $this->assertSame('REL', $order->status);
        $pr = PurchaseRequisition::first();
        $this->assertSame($gold->id, $pr->material_id);
        $this->assertEqualsWithDelta(12.97, $pr->qty, 0.0005);

        // CO15 belum bisa: emas kurang
        $this->post(route('pp.co15.store', $order), ['yield_qty' => 10, 'qc_purity_ok' => 1, 'qc_weight_ok' => 1, 'qc_visual_ok' => 1])
            ->assertSessionHas('error');

        // 3. PURCH-01 ME21N PR -> PO 13 g ke VEND-01; WH-01 MIGO GR (I3)
        $this->as('PURCH-01')->post(route('mm.po.store'), [
            'vendor_id' => Vendor::where('code', 'VEND-01')->first()->id,
            'items' => [['material_id' => $gold->id, 'qty' => 13, 'uom' => 'g', 'price' => 1950000, 'pr_id' => $pr->id]],
        ])->assertRedirect();
        $po = PurchaseOrder::first();
        $this->assertEquals(13 * 1950000, $po->net_value);
        $this->as('WH-01')->post(route('mm.migo.store', $po), ['items' => [$po->items[0]->id => 13]])->assertRedirect();
        $this->assertEqualsWithDelta(23, $gold->fresh()->stockQty(), 0.0005);

        // 4. FIN-01 MIRO (balance 0) -> open item FBL1N -> F-53 bayar (I3)
        $gross = round(13 * 1950000 * 1.11, 2);
        $this->as('FIN-01')->post(route('mm.miro.store', $po), ['invoice_date' => today()->toDateString(), 'reference' => 'F-001', 'gross_amount' => $gross + 1])
            ->assertSessionHas('error'); // balance tidak nol
        $this->post(route('mm.miro.store', $po), ['invoice_date' => today()->toDateString(), 'reference' => 'F-001', 'gross_amount' => $gross])->assertRedirect();
        $apLine = FiDocumentLine::where('gl_account', '160000')->where('is_open_item', true)->whereNull('clearing_document_id')->first();
        $this->assertEquals($gross, $apLine->amount);
        $this->post(route('fi.f53.store'), ['posting_date' => today()->toDateString(), 'lines' => [$apLine->id]])->assertRedirect();
        $this->assertSame('PAID', $po->fresh()->status);

        // 5. PPIC-01 CO15 final confirm + QC -> GI 261, GR 101 lot FG, biaya CO (I2)
        $this->as('PPIC-01')->post(route('pp.co15.store', $order), ['yield_qty' => 10, 'qc_purity_ok' => 1, 'qc_weight_ok' => 1, 'qc_visual_ok' => 1, 'qc_avg_weight' => 3.03])
            ->assertRedirect()->assertSessionHas('success');
        $order->refresh();
        $this->assertSame('TECO', $order->status);
        $this->assertNotNull($order->lot_number);
        $this->assertEqualsWithDelta(10, $fg->fresh()->stockQty(), 0.0005);
        $this->assertEqualsWithDelta(0.03, $gold->fresh()->stockQty(), 0.0005);
        $this->assertSame('CONFIRMED', $so->fresh()->status);
        $this->assertEqualsWithDelta(0, $order->coLines()->sum('amount'), 0.01);

        // 6. WH-01 VL01N + VL02N PGI -> jurnal HPP (I4)
        $this->as('WH-01')->post(route('sd.delivery.store', $so), ['delivery_date' => today()->toDateString(),
            'items' => [$so->items[0]->id => ['qty' => 10, 'lot_number' => '']]])->assertRedirect();
        $delivery = Delivery::first();
        $this->assertSame($order->lot_number, $delivery->items[0]->lot_number);
        $this->post(route('sd.delivery.pgi', $delivery))->assertRedirect();
        $this->assertEqualsWithDelta(0, $fg->fresh()->stockQty(), 0.0005);

        // 7. SALES-01 VF01 billing, FIN-01 F-28 -> SO Completed (I4)
        $this->as('SALES-01')->post(route('sd.billing.store', $delivery))->assertRedirect();
        $billing = Billing::first();
        $this->assertEquals(round(55000000 * 1.11, 2), $billing->gross_amount);
        $arLine = FiDocumentLine::where('gl_account', '140000')->where('is_open_item', true)->whereNull('clearing_document_id')->first();
        $this->as('FIN-01')->post(route('fi.f28.store'), ['posting_date' => today()->toDateString(), 'lines' => [$arLine->id]])->assertRedirect();
        $this->assertSame('COMPLETED', $so->fresh()->status);

        // 8. FIN-01 FB60 ATK ke CC-ADM; CTRL-01 S_ALR_87013611 terisi
        $this->post(route('fi.fb60.store'), ['vendor_id' => Vendor::where('code', 'VEND-04')->first()->id, 'invoice_date' => today()->toDateString(),
            'net_amount' => 750000, 'with_tax' => 1, 'gl_account' => '476000', 'cost_center' => 'CC-ADM', 'text' => 'ATK'])->assertRedirect();
        $this->assertSame(2, Invoice::count());
        $this->as('CTRL-01')->get(route('co.report'))->assertOk()->assertSee('CC-ADM')->assertSee('750.000');

        // Hasil akhir: jurnal seimbang, AR = 0, AP hanya FB60, document flow SO lengkap
        $this->assertEqualsWithDelta(FiDocumentLine::where('dc', 'D')->sum('amount'), FiDocumentLine::where('dc', 'C')->sum('amount'), 0.01);
        $openAr = FiDocumentLine::where('gl_account', '140000')->where('is_open_item', true)->whereNull('clearing_document_id')->count();
        $this->assertSame(0, $openAr);

        $this->as('ADMIN');
        foreach (['dashboard', 'mm.stock', 'mm.pr.index', 'mm.po.index', 'mm.matdoc.index', 'mm.materials.index', 'mm.vendors.index', 'mm.miro', 'mm.migo',
            'sd.so.index', 'sd.so.create', 'sd.delivery.index', 'sd.delivery.create', 'sd.billing.index', 'sd.billing.create', 'sd.customers.index',
            'pp.bom.index', 'pp.md04', 'pp.prodorder.index', 'pp.prodorder.create', 'pp.co15',
            'fi.coa', 'fi.documents.index', 'fi.f01', 'fi.fb60', 'fi.fbl1n', 'fi.fbl5n', 'fi.f53', 'fi.f28',
            'co.cc.index', 'co.cc.create', 'co.kp06', 'co.ksb1', 'co.report', 'co.orders', 'co.pc', 'docflow.index', 'admin.settings'] as $route) {
            $r = $this->get(route($route)); $this->assertSame(200, $r->status(), $route.": ".session("error").($r->exception?->getMessage() ?? ""));
        }
        foreach ([route('sd.so.show', $so), route('pp.prodorder.show', $order), route('mm.po.show', $po), route('sd.delivery.show', $delivery),
            route('sd.billing.show', $billing), route('mm.invoice.show', Invoice::first()), route('docflow.show', ['SO', $so->id]),
            route('mm.materials.show', 'FG-3001'), route('mm.lot.label', $order->lot_number), route('pp.co15', ['order' => $order->number]),
            route('mm.miro', ['po' => $po->number]), route('sd.delivery.create', ['so' => $so->number])] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get(route('fi.f01'))->assertSee('Jurnal seimbang');
        $this->get(route('docflow.show', ['SO', $so->id]))->assertSee($po->number)->assertSee($billing->number);
    }
}
