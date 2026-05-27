@extends('layouts.app')

@section('title', 'Role Management')

@section('content')
<div class="p-6 space-y-6">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Role Management</h1>
            <p class="text-base-content/60 text-sm mt-1">Manage roles and their permissions</p>
        </div>
        @can('manage_roles')
        <button
            id="btn-add-role"
            class="btn btn-primary btn-sm"
            onclick="document.getElementById('modal-create-role').showModal()"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Role
        </button>
        @endcan
    </div>

    {{-- Flash Messages --}}
    <div id="alert-container"></div>

    {{-- Permission Matrix --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full" id="permission-matrix">
                    <thead>
                        <tr>
                            <th class="bg-base-200 min-w-[140px]">Permission</th>
                            @foreach ($roles as $role)
                            <th class="bg-base-200 text-center min-w-[120px]" data-role-id="{{ $role->id }}">
                                <div class="flex flex-col items-center gap-1">
                                    <span class="font-semibold">{{ $role->name }}</span>
                                    @if ($role->is_system)
                                        <span class="badge badge-neutral badge-xs">System</span>
                                    @endif
                                    @can('manage_roles')
                                    @if (!$role->is_system)
                                    <button
                                        class="btn btn-error btn-sm btn-delete-role"
                                        data-role-id="{{ $role->id }}"
                                        data-role-name="{{ $role->name }}"
                                    >
                                        Delete
                                    </button>
                                    @endif
                                    @endcan
                                </div>
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $actions = ['upload', 'view', 'download', 'approve', 'delete'];
                            $actionLabels = [
                                'upload'   => 'Upload Documents',
                                'view'     => 'View Documents',
                                'download' => 'Download Documents',
                                'approve'  => 'Approve Documents',
                                'delete'   => 'Delete Documents',
                            ];
                        @endphp
                        @foreach ($actions as $action)
                        <tr>
                            <td class="font-medium">{{ $actionLabels[$action] }}</td>
                            @foreach ($roles as $role)
                            @php
                                $rolePermissions = $role->permissions ?? [];
                                $hasPermission = isset($rolePermissions[$action]) && !empty($rolePermissions[$action]);
                            @endphp
                            <td class="text-center">
                                <input
                                    type="checkbox"
                                    class="checkbox checkbox-primary permission-checkbox"
                                    data-role-id="{{ $role->id }}"
                                    data-action="{{ $action }}"
                                    data-is-system="{{ $role->is_system ? 'true' : 'false' }}"
                                    {{ $hasPermission ? 'checked' : '' }}
                                    {{ $role->is_system ? 'disabled' : '' }}
                                    @cannot('manage_roles') disabled @endcannot
                                />
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Origin Code Scopes per Role --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title text-lg">Origin Code Scopes</h2>
            <p class="text-base-content/60 text-sm">Each role's permissions are scoped to specific Origin Codes.</p>
            <div class="overflow-x-auto mt-4">
                <table class="table table-zebra w-full" id="origin-scope-table">
                    <thead>
                        <tr>
                            <th class="bg-base-200">Role</th>
                            <th class="bg-base-200">Action</th>
                            <th class="bg-base-200">Permitted Origin Codes</th>
                            @can('manage_roles')
                            <th class="bg-base-200">Actions</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                        @php
                            $rolePermissions = $role->permissions ?? [];
                        @endphp
                        @if (!empty($rolePermissions))
                        @foreach ($rolePermissions as $action => $originCodes)
                        <tr data-role-id="{{ $role->id }}">
                            @if ($loop->first)
                            <td rowspan="{{ count($rolePermissions) }}" class="font-semibold align-top">
                                {{ $role->name }}
                                @if ($role->is_system)
                                    <span class="badge badge-neutral badge-xs ml-1">System</span>
                                @endif
                            </td>
                            @endif
                            <td class="capitalize">{{ $action }}</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($originCodes as $code)
                                    <span class="badge badge-outline badge-sm">{{ $code }}</span>
                                    @endforeach
                                    @if (in_array('*', $originCodes))
                                    <span class="badge badge-primary badge-sm">All</span>
                                    @endif
                                </div>
                            </td>
                            @if ($loop->first)
                            @can('manage_roles')
                            <td rowspan="{{ count($rolePermissions) }}" class="align-top">
                                @if (!$role->is_system)
                                <button
                                    class="btn btn-ghost btn-sm btn-edit-role"
                                    data-role-id="{{ $role->id }}"
                                    data-role-name="{{ $role->name }}"
                                    data-role-permissions="{{ json_encode($role->permissions) }}"
                                >
                                    Edit
                                </button>
                                @endif
                            </td>
                            @endcan
                            @endif
                        </tr>
                        @endforeach
                        @else
                        <tr data-role-id="{{ $role->id }}">
                            <td class="font-semibold">
                                {{ $role->name }}
                                @if ($role->is_system)
                                    <span class="badge badge-neutral badge-xs ml-1">System</span>
                                @endif
                            </td>
                            <td colspan="2" class="text-base-content/50 italic">No permissions assigned</td>
                            @can('manage_roles')
                            <td>
                                @if (!$role->is_system)
                                <button
                                    class="btn btn-ghost btn-sm btn-edit-role"
                                    data-role-id="{{ $role->id }}"
                                    data-role-name="{{ $role->name }}"
                                    data-role-permissions="{{ json_encode($role->permissions) }}"
                                >
                                    Edit
                                </button>
                                @endif
                            </td>
                            @endcan
                        </tr>
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ============================================================ --}}
{{-- Modal: Create Role                                           --}}
{{-- ============================================================ --}}
@can('manage_roles')
<dialog class="modal" id="modal-create-role">
    <div class="modal-box w-11/12 max-w-2xl">
        <form method="dialog">
            <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
        </form>
        <h3 class="font-bold text-lg mb-4">Create New Role</h3>

        <form id="form-create-role" novalidate>
            @csrf
            <div class="space-y-4">

                {{-- Role Name --}}
                <div class="form-control">
                    <label class="label" for="create-role-name">
                        <span class="label-text font-medium">Role Name</span>
                    </label>
                    <input
                        type="text"
                        id="create-role-name"
                        name="name"
                        class="input input-bordered w-full"
                        placeholder="e.g. Document Reviewer"
                        required
                        maxlength="255"
                    />
                    <div class="label hidden" id="create-role-name-error">
                        <span class="label-text-alt text-error"></span>
                    </div>
                </div>

                {{-- Permissions --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Permissions</span>
                    </label>
                    <div class="space-y-2">
                        @php
                            $actions = ['upload', 'view', 'download', 'approve', 'delete'];
                            $actionLabels = [
                                'upload'   => 'Upload Documents',
                                'view'     => 'View Documents',
                                'download' => 'Download Documents',
                                'approve'  => 'Approve Documents',
                                'delete'   => 'Delete Documents',
                            ];
                        @endphp
                        @foreach ($actions as $action)
                        <div class="flex items-center gap-3 p-2 rounded-lg bg-base-200">
                            <input
                                type="checkbox"
                                class="checkbox checkbox-primary create-permission-checkbox"
                                id="create-perm-{{ $action }}"
                                name="permissions[{{ $action }}]"
                                value="{{ $action }}"
                                data-action="{{ $action }}"
                            />
                            <label for="create-perm-{{ $action }}" class="flex-1 cursor-pointer">
                                <span class="font-medium capitalize">{{ $actionLabels[$action] }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Origin Code Scope --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Origin Code Scope</span>
                        <span class="label-text-alt text-base-content/60">Select which subsidiaries this role applies to</span>
                    </label>
                    <div class="flex flex-wrap gap-2" id="create-origin-codes">
                        @foreach ($companies as $company)
                        <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg bg-base-200 hover:bg-base-300">
                            <input
                                type="checkbox"
                                class="checkbox checkbox-primary checkbox-sm create-origin-checkbox"
                                name="permissions[origin_codes][]"
                                value="{{ $company->origin_code }}"
                            />
                            <span class="text-sm font-medium">{{ $company->origin_code }}</span>
                            <span class="text-xs text-base-content/60">{{ $company->legal_name }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div class="label hidden" id="create-origin-error">
                        <span class="label-text-alt text-error">Please select at least one Origin Code.</span>
                    </div>
                </div>

            </div>

            <div class="modal-action">
                <form method="dialog">
                    <button class="btn btn-ghost" id="btn-cancel-create-role">Cancel</button>
                </form>
                <button type="submit" class="btn btn-primary" id="btn-submit-create-role">
                    Create Role
                </button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>

{{-- ============================================================ --}}
{{-- Modal: Edit Role                                             --}}
{{-- ============================================================ --}}
<dialog class="modal" id="modal-edit-role">
    <div class="modal-box w-11/12 max-w-2xl">
        <form method="dialog">
            <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
        </form>
        <h3 class="font-bold text-lg mb-4">Edit Role</h3>

        <form id="form-edit-role" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-role-id" name="role_id" value="" />

            <div class="space-y-4">

                {{-- Role Name --}}
                <div class="form-control">
                    <label class="label" for="edit-role-name">
                        <span class="label-text font-medium">Role Name</span>
                    </label>
                    <input
                        type="text"
                        id="edit-role-name"
                        name="name"
                        class="input input-bordered w-full"
                        placeholder="Role name"
                        required
                        maxlength="255"
                    />
                    <div class="label hidden" id="edit-role-name-error">
                        <span class="label-text-alt text-error"></span>
                    </div>
                </div>

                {{-- Permissions --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Permissions</span>
                    </label>
                    <div class="space-y-2">
                        @foreach ($actions as $action)
                        <div class="flex items-center gap-3 p-2 rounded-lg bg-base-200">
                            <input
                                type="checkbox"
                                class="checkbox checkbox-primary edit-permission-checkbox"
                                id="edit-perm-{{ $action }}"
                                name="permissions[{{ $action }}]"
                                value="{{ $action }}"
                                data-action="{{ $action }}"
                            />
                            <label for="edit-perm-{{ $action }}" class="flex-1 cursor-pointer">
                                <span class="font-medium capitalize">{{ $actionLabels[$action] }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Origin Code Scope --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text font-medium">Origin Code Scope</span>
                    </label>
                    <div class="flex flex-wrap gap-2" id="edit-origin-codes">
                        @foreach ($companies as $company)
                        <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg bg-base-200 hover:bg-base-300">
                            <input
                                type="checkbox"
                                class="checkbox checkbox-primary checkbox-sm edit-origin-checkbox"
                                name="permissions[origin_codes][]"
                                value="{{ $company->origin_code }}"
                            />
                            <span class="text-sm font-medium">{{ $company->origin_code }}</span>
                            <span class="text-xs text-base-content/60">{{ $company->legal_name }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div class="label hidden" id="edit-origin-error">
                        <span class="label-text-alt text-error">Please select at least one Origin Code.</span>
                    </div>
                </div>

            </div>

            <div class="modal-action">
                <form method="dialog">
                    <button class="btn btn-ghost">Cancel</button>
                </form>
                <button type="submit" class="btn btn-primary" id="btn-submit-edit-role">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>
@endcan

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    function setButtonLoading(btn, loading) {
        if (!btn) return;
        if (loading) {
            btn.dataset.originalHtml = btn.innerHTML;
            btn.innerHTML = '<span class="loading loading-spinner loading-sm"></span>';
            btn.classList.add('btn-disabled');
            btn.disabled = true;
        } else {
            btn.innerHTML = btn.dataset.originalHtml ?? btn.innerHTML;
            btn.classList.remove('btn-disabled');
            btn.disabled = false;
        }
    }

    function showAlert(message, type = 'success') {
        const container = document.getElementById('alert-container');
        if (!container) return;
        const alertClass = type === 'success' ? 'alert-success' : (type === 'error' ? 'alert-error' : 'alert-info');
        container.innerHTML = `
            <div role="alert" class="alert ${alertClass} mb-4">
                <span>${message}</span>
            </div>`;
        setTimeout(() => { container.innerHTML = ''; }, type === 'error' ? 5000 : 3000);
    }

    // ----------------------------------------------------------------
    // Edit Role Modal: populate fields
    // ----------------------------------------------------------------
    document.querySelectorAll('.btn-edit-role').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const roleId = this.dataset.roleId;
            const roleName = this.dataset.roleName;
            let rolePermissions = {};
            try {
                rolePermissions = JSON.parse(this.dataset.rolePermissions || '{}');
            } catch (e) {}

            document.getElementById('edit-role-id').value = roleId;
            document.getElementById('edit-role-name').value = roleName;

            // Reset checkboxes
            document.querySelectorAll('.edit-permission-checkbox').forEach(function (cb) {
                cb.checked = false;
            });
            document.querySelectorAll('.edit-origin-checkbox').forEach(function (cb) {
                cb.checked = false;
            });

            // Set permission checkboxes
            Object.keys(rolePermissions).forEach(function (action) {
                const cb = document.getElementById('edit-perm-' + action);
                if (cb) cb.checked = true;
            });

            // Set origin code checkboxes (union of all actions)
            const allOriginCodes = new Set();
            Object.values(rolePermissions).forEach(function (codes) {
                if (Array.isArray(codes)) {
                    codes.forEach(function (c) { allOriginCodes.add(c); });
                }
            });
            document.querySelectorAll('.edit-origin-checkbox').forEach(function (cb) {
                if (allOriginCodes.has(cb.value) || allOriginCodes.has('*')) {
                    cb.checked = true;
                }
            });

            document.getElementById('modal-edit-role').showModal();
        });
    });

    // ----------------------------------------------------------------
    // Delete Role
    // ----------------------------------------------------------------
    document.querySelectorAll('.btn-delete-role').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const roleId = this.dataset.roleId;
            const roleName = this.dataset.roleName;
            const self = this;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Delete Role?',
                    text: `Are you sure you want to delete the role "${roleName}"? This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: 'var(--color-error)',
                }).then(function (result) {
                    if (result.isConfirmed) {
                        deleteRole(roleId, self);
                    }
                });
            } else {
                if (confirm(`Delete role "${roleName}"?`)) {
                    deleteRole(roleId, self);
                }
            }
        });
    });

    function deleteRole(roleId, btn) {
        setButtonLoading(btn, true);
        fetch(`/roles/${roleId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.error) {
                showAlert(data.error, 'error');
                setButtonLoading(btn, false);
            } else {
                showAlert('Role deleted successfully.', 'success');
                setTimeout(function () { window.location.reload(); }, 1000);
            }
        })
        .catch(function () {
            showAlert('Network error. Please try again.', 'error');
            setButtonLoading(btn, false);
        });
    }

    // ----------------------------------------------------------------
    // Create Role Form Submit
    // ----------------------------------------------------------------
    const formCreate = document.getElementById('form-create-role');
    if (formCreate) {
        formCreate.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-create-role');
            const name = document.getElementById('create-role-name').value.trim();

            if (!name) {
                document.getElementById('create-role-name-error').classList.remove('hidden');
                document.querySelector('#create-role-name-error .label-text-alt').textContent = 'Role name is required.';
                return;
            }

            // Build permissions payload
            const permissions = buildPermissionsPayload('.create-permission-checkbox', '.create-origin-checkbox');

            setButtonLoading(btn, true);
            fetch('/roles', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ name: name, permissions: permissions }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                setButtonLoading(btn, false);
                if (data.error || data.errors) {
                    const msg = data.error || Object.values(data.errors).flat().join(' ');
                    showAlert(msg, 'error');
                } else {
                    document.getElementById('modal-create-role').close();
                    showAlert('Role created successfully.', 'success');
                    setTimeout(function () { window.location.reload(); }, 1000);
                }
            })
            .catch(function () {
                setButtonLoading(btn, false);
                showAlert('Network error. Please try again.', 'error');
            });
        });
    }

    // ----------------------------------------------------------------
    // Edit Role Form Submit
    // ----------------------------------------------------------------
    const formEdit = document.getElementById('form-edit-role');
    if (formEdit) {
        formEdit.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-edit-role');
            const roleId = document.getElementById('edit-role-id').value;
            const name = document.getElementById('edit-role-name').value.trim();

            if (!name) {
                document.getElementById('edit-role-name-error').classList.remove('hidden');
                document.querySelector('#edit-role-name-error .label-text-alt').textContent = 'Role name is required.';
                return;
            }

            const permissions = buildPermissionsPayload('.edit-permission-checkbox', '.edit-origin-checkbox');

            setButtonLoading(btn, true);
            fetch(`/roles/${roleId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ name: name, permissions: permissions }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                setButtonLoading(btn, false);
                if (data.error || data.errors) {
                    const msg = data.error || Object.values(data.errors).flat().join(' ');
                    showAlert(msg, 'error');
                } else {
                    document.getElementById('modal-edit-role').close();
                    showAlert('Role updated successfully.', 'success');
                    setTimeout(function () { window.location.reload(); }, 1000);
                }
            })
            .catch(function () {
                setButtonLoading(btn, false);
                showAlert('Network error. Please try again.', 'error');
            });
        });
    }

    // ----------------------------------------------------------------
    // Permission Matrix Checkbox (inline update)
    // ----------------------------------------------------------------
    document.querySelectorAll('.permission-checkbox:not([disabled])').forEach(function (cb) {
        cb.addEventListener('change', function () {
            const roleId = this.dataset.roleId;
            const action = this.dataset.action;
            const checked = this.checked;
            const self = this;

            // Collect current permissions for this role from the matrix
            const permissions = {};
            document.querySelectorAll(`.permission-checkbox[data-role-id="${roleId}"]`).forEach(function (c) {
                if (c.checked) {
                    // Use wildcard origin code for matrix-level changes
                    permissions[c.dataset.action] = ['*'];
                }
            });

            fetch(`/roles/${roleId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ permissions: permissions }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.error) {
                    showAlert(data.error, 'error');
                    self.checked = !checked; // revert
                }
            })
            .catch(function () {
                showAlert('Network error. Please try again.', 'error');
                self.checked = !checked; // revert
            });
        });
    });

    // ----------------------------------------------------------------
    // Helper: build permissions payload from checkboxes
    // ----------------------------------------------------------------
    function buildPermissionsPayload(permSelector, originSelector) {
        const permissions = {};
        const selectedOrigins = [];

        document.querySelectorAll(originSelector).forEach(function (cb) {
            if (cb.checked) selectedOrigins.push(cb.value);
        });

        document.querySelectorAll(permSelector).forEach(function (cb) {
            if (cb.checked) {
                permissions[cb.dataset.action] = selectedOrigins.length > 0 ? selectedOrigins : ['*'];
            }
        });

        return permissions;
    }

})();
</script>
@endpush
