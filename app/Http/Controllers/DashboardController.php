<?php

namespace App\Http\Controllers;

use App\Models\CoLine;
use App\Models\Confirmation;
use App\Models\CostCenter;
use App\Models\FiDocument;
use App\Models\FiDocumentLine;
use App\Models\Material;
use App\Models\PlannedOrder;
use App\Models\ProductionOrder;
use App\Models\PurchaseRequisition;
use App\Models\SalesOrder;
use App\Models\StorageLocation;

/**
 * Dashboard real time (wishlist): stok per gudang, status SO, production order terbuka,
 * open item AR/AP, biaya per cost center, dan jejak 4 integrasi.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $stockBySloc = StorageLocation::orderBy('code')->get()->map(function ($sloc) {
            $materials = Material::where('storage_location', $sloc->code)->get();

            return [
                'code' => $sloc->code, 'name' => $sloc->name,
                'value' => $materials->sum('valuated_value'),
                'items' => $materials->filter(fn ($m) => $m->valuated_qty > 0)->count(),
            ];
        });

        $openAr = $this->openBalance('140000', 'D');
        $openAp = $this->openBalance('160000', 'C');

        $soByStatus = SalesOrder::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $openOrders = ProductionOrder::whereIn('status', ['CRTD', 'REL'])->with('material')->orderBy('finish_date')->get();

        $costByCc = CostCenter::orderBy('code')->get()->map(fn ($cc) => [
            'code' => $cc->code, 'name' => $cc->name,
            'actual' => (float) CoLine::where('cost_center', $cc->code)
                ->whereHas('document', fn ($q) => $q->whereYear('posting_date', now()->year)->whereMonth('posting_date', now()->month))
                ->sum('amount'),
            'plan' => (float) $cc->plans()->where('fiscal_year', now()->year)->sum('plan_amount') / 12,
        ]);

        $integrations = [
            ['I1', 'SD → PP', 'Planned order dari sales order', PlannedOrder::whereNotNull('sales_order_item_id')->count()],
            ['I2', 'PP → MM / CO', 'PR otomatis + konfirmasi produksi', PurchaseRequisition::whereNotNull('production_order_id')->count() + Confirmation::count()],
            ['I3', 'MM → FI / CO', 'Jurnal GR, invoice, FB60', FiDocument::whereIn('doc_type', ['RE', 'KR'])->count() + FiDocument::where('header_text', 'like', 'GR PO%')->count()],
            ['I4', 'SD → FI', 'Jurnal PGI dan billing', FiDocument::whereIn('doc_type', ['WA', 'RV'])->where('header_text', 'not like', 'GI 261%')->count()],
        ];

        return view('dashboard', [
            'stockBySloc' => $stockBySloc,
            'openAr' => $openAr,
            'openAp' => $openAp,
            'soByStatus' => $soByStatus,
            'soOpen' => SalesOrder::where('status', '!=', 'COMPLETED')->count(),
            'openOrders' => $openOrders,
            'costByCc' => $costByCc,
            'integrations' => $integrations,
            'recentSo' => SalesOrder::with('customer')->latest('id')->limit(5)->get(),
            'recentFi' => FiDocument::with('creator')->latest('id')->limit(6)->get(),
        ]);
    }

    private function openBalance(string $account, string $side): float
    {
        return (float) FiDocumentLine::where('gl_account', $account)->where('is_open_item', true)
            ->whereNull('clearing_document_id')->get()
            ->sum(fn ($l) => $l->dc === $side ? $l->amount : -$l->amount);
    }
}
