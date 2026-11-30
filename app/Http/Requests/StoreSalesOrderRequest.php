<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** VA01 */
class StoreSalesOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'dist_channel' => 'required|in:10,20',
            'cust_reference' => 'nullable|string|max:40',
            'req_delivery_date' => 'required|date|after_or_equal:today',
            'items' => 'required|array|min:1',
            'items.*.material_id' => 'required|exists:materials,id',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.price' => 'nullable|numeric|min:0',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'sold-to party',
            'dist_channel' => 'distribution channel',
            'cust_reference' => 'cust. reference',
            'req_delivery_date' => 'req. delivery date',
            'items' => 'item pesanan',
            'items.*.material_id' => 'material',
            'items.*.qty' => 'order quantity',
            'items.*.price' => 'harga',
        ];
    }

    /** Baris item kosong (tanpa material) diabaikan. */
    protected function prepareForValidation(): void
    {
        $this->merge(['items' => array_values(array_filter((array) $this->input('items', []), fn ($i) => ! empty($i['material_id'])))]);
    }
}
