<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** CO15 + QC (kadar, berat, visual) */
class ConfirmationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'yield_qty' => 'required|numeric|gt:0',
            'qc_purity_ok' => 'accepted',
            'qc_weight_ok' => 'accepted',
            'qc_visual_ok' => 'accepted',
            'qc_avg_weight' => 'nullable|numeric|gt:0',
            'qc_note' => 'nullable|string|max:200',
        ];
    }

    public function attributes(): array
    {
        return [
            'yield_qty' => 'yield to confirm',
            'qc_purity_ok' => 'QC kadar',
            'qc_weight_ok' => 'QC berat',
            'qc_visual_ok' => 'QC visual',
            'qc_avg_weight' => 'berat rata-rata',
            'qc_note' => 'catatan QC',
        ];
    }

    public function messages(): array
    {
        return ['accepted' => ':attribute harus dinyatakan lolos sebelum final confirmation.'];
    }
}
