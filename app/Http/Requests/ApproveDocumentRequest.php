<?php

namespace App\Http\Requests;

use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;

class ApproveDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            return false;
        }

        // Check if user has the approve permission via their roles
        $permissions = $user->roles->pluck('permissions')->flatten(1);

        foreach ($user->roles as $role) {
            $rolePermissions = $role->permissions ?? [];

            if (isset($rolePermissions['approve']) && $rolePermissions['approve'] === true) {
                return true;
            }

            // Check per-origin_code approve permission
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
        ];
    }

    public function messages(): array
    {
        return [
            'document_id.exists' => 'The specified document does not exist.',
        ];
    }
}
