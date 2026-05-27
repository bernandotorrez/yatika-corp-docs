<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            return false;
        }

        // Check if user has the approve permission (approvers can also reject)
        foreach ($user->roles as $role) {
            $rolePermissions = $role->permissions ?? [];

            if (isset($rolePermissions['approve']) && $rolePermissions['approve'] === true) {
                return true;
            }

            if (isset($rolePermissions['actions']['approve'])) {
                return true;
            }
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'document_id' => [
                'required',
                'integer',
                'exists:documents,id',
            ],
            'reason' => [
                'required',
                'string',
                'min:10',
                'max:500',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'document_id.exists' => 'The specified document does not exist.',
            'reason.required' => 'A rejection reason is required.',
            'reason.min' => 'The rejection reason must be at least 10 characters.',
            'reason.max' => 'The rejection reason must not exceed 500 characters.',
        ];
    }
}
