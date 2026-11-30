<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** KS01 */
class CostCenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:10|unique:cost_centers,code',
            'name' => 'required|string|max:60',
            'category' => 'required|in:F,H,V,W',
            'person_responsible' => 'required|string|max:60',
            'profit_center' => 'required|exists:profit_centers,code',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'cost center',
            'name' => 'nama',
            'category' => 'kategori',
            'person_responsible' => 'person responsible',
            'profit_center' => 'profit center',
            'valid_from' => 'valid from',
            'valid_to' => 'valid to',
        ];
    }

}
