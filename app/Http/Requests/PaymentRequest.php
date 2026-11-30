<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** F-53 / F-28 */
class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'posting_date' => 'required|date',
            'lines' => 'required|array|min:1',
            'lines.*' => 'integer|exists:fi_document_lines,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'posting_date' => 'posting date',
            'lines' => 'open item',
        ];
    }

    public function messages(): array
    {
        return ['lines.required' => 'Pilih minimal satu open item yang akan di-clearing.'];
    }
}
