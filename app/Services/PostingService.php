<?php

namespace App\Services;

use App\Exceptions\ErpException;
use App\Models\CoDocument;
use App\Models\FiDocument;
use App\Models\GlAccount;
use Illuminate\Support\Facades\Auth;

/**
 * Posting jurnal FI dan dokumen CO.
 * - Jurnal FI wajib seimbang (debit = kredit) sebelum disimpan.
 * - Baris FI yang memakai akun biaya (cost element primer) dan punya objek CO
 *   (cost center / production order) otomatis diteruskan ke CO.
 * Dipanggil dari service/listener yang sudah berada di dalam DB::transaction.
 */
class PostingService
{
    /**
     * @param  array  $lines  [['gl' => '300000', 'dc' => 'D', 'amount' => 1000, 'vendor_id' => .., 'cost_center' => .., ...]]
     */
    public function postFi(string $docType, array $header, array $lines): FiDocument
    {
        $lines = array_values(array_filter($lines, fn ($l) => round((float) $l['amount'], 2) != 0.0));
        if (count($lines) < 2) {
            throw new ErpException('Jurnal FI minimal dua baris.');
        }

        $debit = round(array_sum(array_map(fn ($l) => $l['dc'] === 'D' ? round($l['amount'], 2) : 0, $lines)), 2);
        $credit = round(array_sum(array_map(fn ($l) => $l['dc'] === 'C' ? round($l['amount'], 2) : 0, $lines)), 2);
        if (abs($debit - $credit) > 0.001) {
            throw new ErpException(sprintf('Balance tidak nol: debit %s, kredit %s. Dokumen tidak diposting.', rupiah($debit), rupiah($credit)));
        }

        $postingDate = $header['posting_date'] ?? now()->toDateString();
        $doc = FiDocument::create([
            'number' => NumberRangeFactory::next('FI'),
            'fiscal_year' => (int) date('Y', strtotime($postingDate)),
            'company_code' => '1000',
            'doc_type' => $docType,
            'posting_date' => $postingDate,
            'reference' => $header['reference'] ?? null,
            'header_text' => $header['text'] ?? null,
            'source_type' => $header['source_type'] ?? null,
            'source_id' => $header['source_id'] ?? null,
            'total' => $debit,
            'created_by' => Auth::id(),
        ]);

        $coLines = [];
        foreach ($lines as $i => $l) {
            $doc->lines()->create([
                'line_no' => $i + 1,
                'gl_account' => $l['gl'],
                'dc' => $l['dc'],
                'amount' => round($l['amount'], 2),
                'vendor_id' => $l['vendor_id'] ?? null,
                'customer_id' => $l['customer_id'] ?? null,
                'material_id' => $l['material_id'] ?? null,
                'cost_center' => $l['cost_center'] ?? null,
                'profit_center' => $l['profit_center'] ?? null,
                'production_order_id' => $l['production_order_id'] ?? null,
                'text' => $l['text'] ?? null,
                'is_open_item' => $l['open_item'] ?? false,
                'due_date' => $l['due_date'] ?? null,
            ]);

            // FI -> CO: akun biaya dengan objek CO menjadi baris CO
            $account = GlAccount::find($l['gl']);
            if ($account && $account->cost_element === 'primer'
                && (! empty($l['cost_center']) || ! empty($l['production_order_id']))) {
                $coLines[] = [
                    'cost_element' => $l['gl'],
                    'cost_center' => $l['cost_center'] ?? null,
                    'production_order_id' => $l['production_order_id'] ?? null,
                    'profit_center' => $l['profit_center'] ?? null,
                    'amount' => $l['dc'] === 'D' ? round($l['amount'], 2) : -round($l['amount'], 2),
                    'text' => $l['text'] ?? null,
                ];
            }
        }

        if ($coLines) {
            $co = $this->postCo('COIN', $header['text'] ?? 'Posting dari FI', $coLines, $doc, $postingDate);
            DocumentFlowService::link($doc, $co, 'FI -> CO');
        }

        return $doc;
    }

    /**
     * Dokumen CO (mis. alokasi aktivitas produksi yang hanya ada di CO, atau turunan dari FI).
     */
    public function postCo(string $businessTransaction, string $text, array $lines, ?FiDocument $fi = null, ?string $date = null): CoDocument
    {
        $doc = CoDocument::create([
            'number' => NumberRangeFactory::next('CO'),
            'posting_date' => $date ?? now()->toDateString(),
            'business_transaction' => $businessTransaction,
            'fi_document_id' => $fi?->id,
            'text' => $text,
            'created_by' => Auth::id(),
        ]);
        foreach ($lines as $l) {
            $doc->lines()->create($l);
        }

        return $doc;
    }
}
