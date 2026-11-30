<?php

namespace App\Http\Controllers\CO;

use App\Http\Controllers\Controller;
use App\Http\Requests\CostCenterRequest;
use App\Models\CostCenter;
use App\Models\CostCenterPlan;
use App\Models\GlAccount;
use App\Models\ProfitCenter;
use Illuminate\Http\Request;

/** KS01/KS03 cost center, KP06 rencana biaya. */
class CostCenterController extends Controller
{
    public function index()
    {
        return view('co.cc.index', ['costCenters' => CostCenter::orderBy('code')->get()]);
    }

    public function create()
    {
        return view('co.cc.create', ['profitCenters' => ProfitCenter::orderBy('code')->get()]);
    }

    public function store(CostCenterRequest $request)
    {
        $cc = CostCenter::create($request->validated());

        return redirect()->route('co.cc.index')->with('success', "Cost center {$cc->code} disimpan.");
    }

    public function plan(Request $request)
    {
        $year = (int) $request->query('year', now()->year);

        return view('co.kp06', [
            'year' => $year,
            'costCenters' => CostCenter::orderBy('code')->get(),
            'elements' => GlAccount::whereIn('cost_element', ['primer', 'sekunder'])->whereNotIn('number', ['895000', '500000'])->orderBy('number')->get(),
            'plans' => CostCenterPlan::where('fiscal_year', $year)->get()->keyBy(fn ($p) => $p->cost_center.'|'.$p->gl_account),
        ]);
    }

    public function savePlan(Request $request)
    {
        $data = $request->validate([
            'year' => 'required|integer|min:2020|max:2100',
            'plan' => 'array',
            'plan.*.*' => 'nullable|numeric',
        ], [], ['plan.*.*' => 'nilai rencana']);
        foreach ($data['plan'] ?? [] as $cc => $elements) {
            foreach ($elements as $gl => $amount) {
                CostCenterPlan::updateOrCreate(
                    ['cost_center' => $cc, 'gl_account' => $gl, 'fiscal_year' => $data['year']],
                    ['plan_amount' => (float) $amount]
                );
            }
        }

        return back()->with('success', 'Rencana biaya tahun '.$data['year'].' disimpan.');
    }
}
