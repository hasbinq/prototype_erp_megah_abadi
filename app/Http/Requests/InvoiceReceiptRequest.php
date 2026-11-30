<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** MIRO */
class InvoiceReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'invoice_date' => 'required|date',
            'reference' => 'required|string|max:40',
            'gross_amount' => 'required|numeric|gt:0',
            'text' => 'nullable|string|max:100',
        ];
    }

    public function attributes(): array
    {
        return [
            'invoice_date' => 'invoice date',
            'reference' => 'reference (no. faktur vendor)',
            'gross_amount' => 'amount',
            'text' => 'text',
        ];
    }

}
