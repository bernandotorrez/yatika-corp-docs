<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoleRequest extends FormRequest
{
    /**
     * Valid actions that can be assigned to roles.
     */
    public const VALID_ACTIONS = ['upload', 'view', 'download', 'approve', 'delete'];

    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            return false;
        }

        // Only administrators can manage roles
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
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:roles,name',
            ],
            'permissions' => [
                'required',
                'array',
            ],
            'permissions.actions' => [
                'required',
                'array',
            ],
            'permissions.actions.*' => [
                'string',
                'in:' . implode(',', self::VALID_ACTIONS),
            ],
            'permissions.origin_codes' => [
                'required',
                'array',
                'min:1',
            ],
            'permissions.origin_codes.*' => [
                'string',
                'regex:/^[A-Z]{2,4}$/',
                'exists:companies,origin_code',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The role name is required.',
            'name.unique' => 'A role with this name already exists.',
            'permissions.required' => 'Permissions are required.',
            'permissions.actions.required' => 'At least one action must be specified.',
            'permissions.actions.*.in' => 'Invalid action. Valid actions are: upload, view, download, approve, delete.',
            'permissions.origin_codes.required' => 'At least one Origin Code scope is required.',
            'permissions.origin_codes.*.regex' => 'Each Origin Code must be 2-4 uppercase letters.',
            'permissions.origin_codes.*.exists' => 'The specified Origin Code does not correspond to a registered company.',
        ];
    }
}
