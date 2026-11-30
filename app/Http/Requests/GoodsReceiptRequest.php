<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** MIGO GR 101 */
class GoodsReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array',
            'items.*' => 'nullable|numeric|min:0',
        ];
    }

    public function attributes(): array
    {
        return [
            'items.*' => 'qty in unit of entry',
        ];
    }

}
