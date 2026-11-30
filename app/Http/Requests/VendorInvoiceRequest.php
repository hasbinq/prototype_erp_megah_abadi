<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** FB60: cost center wajib diisi (guideline CO). */
class VendorInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vendor_id' => 'required|exists:vendors,id',
            'invoice_date' => 'required|date',
            'reference' => 'nullable|string|max:40',
            'net_amount' => 'required|numeric|gt:0',
            'with_tax' => 'nullable|boolean',
            'gl_account' => 'required|exists:gl_accounts,number',
            'cost_center' => 'required|exists:cost_centers,code',
            'text' => 'required|string|max:100',
        ];
    }

    public function attributes(): array
    {
        return [
            'vendor_id' => 'vendor',
            'invoice_date' => 'invoice date',
            'net_amount' => 'amount',
            'gl_account' => 'G/L account',
            'cost_center' => 'cost center',
            'text' => 'text',
        ];
    }

}
