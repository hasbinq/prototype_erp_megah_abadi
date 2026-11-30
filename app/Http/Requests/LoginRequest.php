<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Login ala SAP: Client, User, Password, Language. */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client' => 'required|digits:3',
            'username' => 'required|string|max:20',
            'password' => 'required|string',
            'language' => 'nullable|in:ID,EN',
        ];
    }

    public function attributes(): array
    {
        return [
            'client' => 'client',
            'username' => 'user',
            'password' => 'password',
        ];
    }

}
