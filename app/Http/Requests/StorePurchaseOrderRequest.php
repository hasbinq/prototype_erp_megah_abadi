<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** ME21N */
class StorePurchaseOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vendor_id' => 'required|exists:vendors,id',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.qty' => 'required|numeric|gt:0',
            'items.*.uom' => 'nullable|string|max:5',
            'items.*.price' => 'nullable|numeric|min:0',
            'items.*.delivery_date' => 'nullable|date',
            'items.*.pr_id' => 'nullable|exists:purchase_requisitions,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'vendor_id' => 'vendor',
            'items' => 'item PO',
            'items.*.material_id' => 'material',
            'items.*.qty' => 'PO quantity',
            'items.*.price' => 'net price',
            'items.*.delivery_date' => 'delivery date',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['items' => array_values(array_filter((array) $this->input('items', []), fn ($i) => ! empty($i['material_id'])))]);
    }
}
