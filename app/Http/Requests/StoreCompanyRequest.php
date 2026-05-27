<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            return false;
        }

        // Only administrators can manage companies
        foreach ($user->roles as $role) {
            if ($role->is_system) {
                return true;
            }
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'origin_code' => [
                'required',
                'string',
                'regex:/^[A-Z]{2,4}$/',
                'unique:companies,origin_code',
            ],
            'legal_name' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'origin_code.required' => 'The Origin Code is required.',
            'origin_code.regex' => 'The Origin Code must be 2-4 uppercase letters.',
            'origin_code.unique' => 'This Origin Code is already registered.',
            'legal_name.required' => 'The company legal name is required.',
        ];
    }
}
