<?php

namespace App\Http\Controllers\FI;

use App\Http\Controllers\Controller;
use App\Models\FiDocument;
use App\Models\FiDocumentLine;
use App\Models\GlAccount;
use Illuminate\Http\Request;

/** FS00 chart of accounts, FB03 dokumen FI, F.01 neraca & laba rugi sederhana. */
class FiDocumentController extends Controller
{
    public function accounts()
    {
        $balances = $this->balances();
        $accounts = GlAccount::orderBy('number')->get()->each(fn ($a) => $a->balance = $balances[$a->number] ?? 0);

        return view('fi.coa', compact('accounts'));
    }

    public function index(Request $request)
    {
        $type = $request->query('type');
        $docs = FiDocument::with('creator')->withCount('lines')
            ->when($type, fn ($q) => $q->where('doc_type', $type))
            ->latest('id')->paginate(20)->withQueryString();

        return view('fi.documents.index', compact('docs', 'type'));
    }

    public function show(FiDocument $doc)
    {
        $doc->load('lines.account', 'lines.vendor', 'lines.customer', 'lines.clearingDocument', 'creator', 'coDocuments.lines');

        return view('fi.documents.show', compact('doc'));
    }

    public function statements()
    {
        $balances = $this->balances();
        $accounts = GlAccount::whereIn('type', ['BS', 'PL'])->orderBy('number')->get();
        $assets = $liabilities = $income = $expenses = [];
        foreach ($accounts as $a) {
            $bal = $balances[$a->number] ?? 0;
            if ($a->type === 'BS') {
                // saldo debit = aset, saldo kredit = kewajiban/modal
                if ($bal >= 0 && ! in_array($a->number, ['160000', '175000', '191100', '390000'])) {
                    $assets[] = [$a, $bal];
                } else {
                    $liabilities[] = [$a, -$bal];
                }
            } elseif ($a->cost_element === 'pendapatan' || $a->number === '895000') {
                $income[] = [$a, -$bal];
            } else {
                $expenses[] = [$a, $bal];
            }
        }
        $profit = array_sum(array_column($income, 1)) - array_sum(array_column($expenses, 1));
        $totalDebit = (float) FiDocumentLine::where('dc', 'D')->sum('amount');
        $totalCredit = (float) FiDocumentLine::where('dc', 'C')->sum('amount');

        return view('fi.f01', compact('assets', 'liabilities', 'income', 'expenses', 'profit', 'totalDebit', 'totalCredit'));
    }

    /** Saldo per akun (debit positif, kredit negatif). */
    private function balances(): array
    {
        return FiDocumentLine::selectRaw("gl_account, SUM(CASE WHEN dc = 'D' THEN amount ELSE -amount END) as bal")
            ->groupBy('gl_account')->pluck('bal', 'gl_account')->map(fn ($v) => round((float) $v, 2))->all();
    }
}
