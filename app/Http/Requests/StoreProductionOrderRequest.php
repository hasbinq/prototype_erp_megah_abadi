<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** CO01 */
class StoreProductionOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'planned_order_id' => 'nullable|exists:planned_orders,id',
            'material_id' => 'required_without:planned_order_id|nullable|exists:materials,id',
            'qty' => 'required|numeric|gt:0',
            'start_date' => 'required|date',
            'finish_date' => 'required|date|after_or_equal:start_date',
        ];
    }

    public function attributes(): array
    {
        return [
            'planned_order_id' => 'planned order',
            'material_id' => 'material',
            'qty' => 'total quantity',
            'start_date' => 'basic start date',
            'finish_date' => 'basic finish date',
        ];
    }

}
