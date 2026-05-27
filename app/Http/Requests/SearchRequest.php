<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'discipline_code' => [
                'nullable',
                'string',
                'exists:discipline_codes,code',
            ],
            'document_type_code' => [
                'nullable',
                'string',
                'exists:document_type_codes,code',
            ],
            'origin_code' => [
                'nullable',
                'string',
                'exists:companies,origin_code',
            ],
            'date_from' => [
                'nullable',
                'date',
                'before_or_equal:date_to',
            ],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
            'status' => [
                'nullable',
                'string',
                'in:pending,approved',
            ],
            'uploader' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
            'per_page' => [
                'nullable',
                'integer',
                'in:10,25,50,100',
            ],
            'page' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'discipline_code.in' => 'The selected discipline code is invalid.',
            'document_type_code.in' => 'The selected document type code is invalid.',
            'origin_code.exists' => 'The selected origin code does not correspond to a registered company.',
            'date_from.before_or_equal' => 'The start date must not be after the end date.',
            'date_to.after_or_equal' => 'The end date must not be before the start date.',
            'status.in' => 'The status must be either pending or approved.',
            'per_page.in' => 'Items per page must be 10, 25, 50, or 100.',
        ];
    }
}
