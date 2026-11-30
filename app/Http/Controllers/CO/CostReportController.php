<?php

namespace App\Http\Controllers\CO;

use App\Http\Controllers\Controller;
use App\Models\CoDocument;
use App\Models\CoLine;
use App\Models\CostCenter;
use App\Models\CostCenterPlan;
use App\Models\FiDocumentLine;
use App\Models\GlAccount;
use App\Models\ProductionOrder;
use App\Models\ProfitCenter;
use Illuminate\Http\Request;

/** S_ALR_87013611, KSB1, analisis biaya production order, dan laporan profit center. */
class CostReportController extends Controller
{
    public function actualPlan(Request $request)
    {
        $year = (int) $request->query('year', now()->year);
        $selected = $request->query('cc');
        $costCenters = CostCenter::orderBy('code')->get();
        $names = GlAccount::pluck('name', 'number');

        $report = [];
        foreach ($costCenters as $cc) {
            if ($selected && $selected !== $cc->code) {
                continue;
            }
            $actual = CoLine::where('cost_center', $cc->code)
                ->whereHas('document', fn ($q) => $q->whereYear('posting_date', $year))
                ->selectRaw('cost_element, SUM(amount) as total')->groupBy('cost_element')->pluck('total', 'cost_element');
            $plan = CostCenterPlan::where('cost_center', $cc->code)->where('fiscal_year', $year)->pluck('plan_amount', 'gl_account');
            $rows = [];
            foreach ($actual->keys()->merge($plan->keys())->unique()->sort() as $ce) {
                $a = round((float) ($actual[$ce] ?? 0), 2);
                $p = round((float) ($plan[$ce] ?? 0), 2);
                $rows[] = ['ce' => $ce, 'name' => $names[$ce] ?? $ce, 'actual' => $a, 'plan' => $p,
                    'var' => round($a - $p, 2), 'pct' => $p != 0 ? round(($a - $p) / abs($p) * 100, 1) : null];
            }
            $report[] = ['cc' => $cc, 'rows' => $rows,
                'actual' => array_sum(array_column($rows, 'actual')), 'plan' => array_sum(array_column($rows, 'plan'))];
        }

        return view('co.report', compact('report', 'year', 'costCenters', 'selected'));
    }

    public function lineItems(Request $request)
    {
        $cc = $request->query('cc');
        $lines = CoLine::with('document.fiDocument', 'productionOrder')
            ->whereNotNull('cost_center')
            ->when($cc, fn ($q) => $q->where('cost_center', $cc))
            ->latest('id')->get();

        return view('co.ksb1', ['lines' => $lines, 'cc' => $cc, 'costCenters' => CostCenter::orderBy('code')->get(),
            'names' => GlAccount::pluck('name', 'number')]);
    }

    public function orders()
    {
        $names = GlAccount::pluck('name', 'number');
        $orders = ProductionOrder::with('material', 'coLines')->latest('id')->get()->map(function ($o) {
            $by = $o->coLines->groupBy('cost_element')->map(fn ($g) => round($g->sum('amount'), 2));

            return ['order' => $o, 'by' => $by, 'balance' => round($o->coLines->sum('amount'), 2)];
        });

        return view('co.orders', compact('orders', 'names'));
    }

    public function profitCenters()
    {
        $rows = [];
        foreach (ProfitCenter::orderBy('code')->get() as $pc) {
            $lines = FiDocumentLine::where('profit_center', $pc->code)->whereIn('gl_account', ['800000', '500000'])->get();
            $revenue = $lines->where('gl_account', '800000')->sum(fn ($l) => $l->dc === 'C' ? $l->amount : -$l->amount);
            $cogs = $lines->where('gl_account', '500000')->sum(fn ($l) => $l->dc === 'D' ? $l->amount : -$l->amount);
            $rows[] = ['pc' => $pc, 'revenue' => $revenue, 'cogs' => $cogs, 'margin' => $revenue - $cogs];
        }
        $lineItems = FiDocumentLine::with('document', 'material', 'customer')->whereNotNull('profit_center')
            ->whereIn('gl_account', ['800000', '500000'])->latest('id')->get();

        return view('co.pc', compact('rows', 'lineItems'));
    }

    public function document(CoDocument $doc)
    {
        $doc->load('lines.productionOrder', 'fiDocument', 'creator');

        return view('co.document', ['doc' => $doc, 'names' => GlAccount::pluck('name', 'number')]);
    }
}
