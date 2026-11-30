<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** VL01N */
class StoreDeliveryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'delivery_date' => 'required|date',
            'items' => 'required|array',
            'items.*.qty' => 'nullable|numeric|min:0',
            'items.*.lot_number' => 'nullable|string|max:20',
        ];
    }

    public function attributes(): array
    {
        return [
            'delivery_date' => 'tanggal kirim',
            'items.*.qty' => 'delivery quantity',
            'items.*.lot_number' => 'nomor lot',
        ];
    }

}
