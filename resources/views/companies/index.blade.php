@extends('layouts.app')

@section('title', 'Company Registry')

@section('content')
<div class="p-6 space-y-6">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Company Registry</h1>
            <p class="text-base-content/60 text-sm mt-1">Manage Yatika Corp subsidiaries</p>
        </div>
        @can('manage_companies')
        <button
            class="btn btn-primary btn-sm"
            onclick="document.getElementById('modal-create-company').showModal()"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Company
        </button>
        @endcan
    </div>

    {{-- Flash Messages --}}
    <div id="alert-container"></div>

    {{-- Stats --}}
    <div class="stats shadow w-full">
        <div class="stat">
            <div class="stat-title">Total Companies</div>
            <div class="stat-value">{{ $companies->count() }}</div>
            <div class="stat-desc">Registered subsidiaries</div>
        </div>
        <div class="stat">
            <div class="stat-title">Active</div>
            <div class="stat-value text-success">{{ $companies->where('status', 'active')->count() }}</div>
            <div class="stat-desc">Currently active</div>
        </div>
        <div class="stat">
            <div class="stat-title">Inactive</div>
            <div class="stat-value text-error">{{ $companies->where('status', 'inactive')->count() }}</div>
            <div class="stat-desc">Deactivated</div>
        </div>
    </div>

    {{-- Company Table --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full" id="companies-table">
                    <thead>
                        <tr>
                            <th class="bg-base-200">Origin Code</th>
                            <th class="bg-base-200">Legal Name</th>
                            <th class="bg-base-200">Status</th>
                            <th class="bg-base-200">Created</th>
                            @can('manage_companies')
                            <th class="bg-base-200">Actions</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody id="companies-tbody">
                        @forelse ($companies as $company)
                        <tr data-company-id="{{ $company->id }}">
                            <td>
                                <span class="font-mono font-semibold text-primary">{{ $company->origin_code }}</span>
                            </td>
                            <td>{{ $company->legal_name }}</td>
                            <td>
                                @if ($company->status === 'active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-error">Inactive</span>
                                @endif
                            </td>
                            <td class="text-base-content/60 text-sm">
                                {{ $company->created_at ? $company->created_at->format('d M Y') : '-' }}
                            </td>
                            @can('manage_companies')
                            <td>
                                <div class="flex items-center gap-2">
                                    <button
                                        class="btn btn-ghost btn-sm btn-edit-company"
                                        data-company-id="{{ $company->id }}"
                                        data-origin-code="{{ $company->origin_code }}"
                                        data-legal-name="{{ $company->legal_name }}"
                                        data-status="{{ $company->status }}"
                                    >
                                        Edit
                                    </button>
                                    @if ($company->status === 'active')
                                    <button
                                        class="btn btn-warning btn-sm btn-deactivate-company"
                                        data-company-id="{{ $company->id }}"
                                        data-origin-code="{{ $company->origin_code }}"
                                        data-legal-name="{{ $company->legal_name }}"
                                    >
                                        Deactivate
                                    </button>
                                    @endif
                                </div>
                            </td>
                            @endcan
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()?->can('manage_companies') ? 5 : 4 }}" class="text-center text-base-content/50 py-8">
                                No companies registered yet.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- ============================================================ --}}
{{-- Modal: Create Company                                        --}}
{{-- ============================================================ --}}
@can('manage_companies')
<dialog class="modal" id="modal-create-company">
    <div class="modal-box">
        <form method="dialog">
            <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
        </form>
        <h3 class="font-bold text-lg mb-4">Register New Company</h3>

        <form id="form-create-company" novalidate>
            @csrf
            <div class="space-y-4">

                {{-- Origin Code --}}
                <div class="form-control">
                    <label class="label" for="create-origin-code">
                        <span class="label-text font-medium">Origin Code</span>
                        <span class="label-text-alt text-base-content/60">2–4 uppercase letters</span>
                    </label>
                    <input
                        type="text"
                        id="create-origin-code"
                        name="origin_code"
                        class="input input-bordered w-full"
                        placeholder="e.g. YTKC"
                        required
                        maxlength="4"
                        pattern="[A-Z]{2,4}"
                        style="text-transform: uppercase;"
                    />
                    <div class="label hidden" id="create-origin-code-error">
                        <span class="label-text-alt text-error"></span>
                    </div>
                </div>

                {{-- Legal Name --}}
                <div class="form-control">
                    <label class="label" for="create-legal-name">
                        <span class="label-text font-medium">Legal Name</span>
                    </label>
                    <input
                        type="text"
                        id="create-legal-name"
                        name="legal_name"
                        class="input input-bordered w-full"
                        placeholder="e.g. PT Yatika Corporindo Tama"
                        required
                        maxlength="255"
                    />
                    <div class="label hidden" id="create-legal-name-error">
                        <span class="label-text-alt text-error"></span>
                    </div>
                </div>

            </div>

            <div class="modal-action">
                <form method="dialog">
                    <button class="btn btn-ghost">Cancel</button>
                </form>
                <button type="submit" class="btn btn-primary" id="btn-submit-create-company">
                    Register Company
                </button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>close</button>
    </form>
</dialog>

{{-- ============================================================ --}}
{{-- Modal: Edit Company                                          --}}
{{-- ============================================================ --}}
<dialog class="modal" id="modal-edit-company">
    <div class="modal-box">
        <form method="dialog">
            <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
        </form>
        <h3 class="font-bold text-lg mb-4">Edit Company</h3>

        <form id="form-edit-company" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-company-id" name="company_id" value="" />

            <div class="space-y-4">

                {{-- Origin Code --}}
                <div class="form-control">
                    <label class="label" for="edit-origin-code">
                        <span class="label-text font-medium">Origin Code</span>
                        <span class="label-text-alt text-base-content/60">2–4 uppercase letters</span>
                    </label>
                    <input
                        type="text"
                        id="edit-origin-code"
                        name="origin_code"
                        class="input input-bordered w-full"
                        placeholder="e.g. YTKC"
                        required
                        maxlength="4"
                        pattern="[A-Z]{2,4}"
                        style="text-transform: uppercase;"
                    />
                    <div class="label hidden" id="edit-origin-code-error">
                        <span class="label-text-alt text-error"></span>
                    </div>
                </div>

                {{-- Legal Name --}}
                <div class="form-control">
                    <label class="label" for="edit-legal-name">
                        <span class="label-text font-medium">Legal Name</span>
                    </label>
                    <input
                        type="text"
                        id="edit-legal-name"
                        name="legal_name"
                        class="input input-bordered w-full"
                        placeholder="e.g. PT Yatika Corporindo Tama"
                        required
                        maxlength="255"
                    />
                    <div class="label hidden" id="edit-legal-name-error">
                        <span class="label-text-alt text-error"></span>
                    </div>
                </div>

            </div>

            <div class="modal-action">
                <form method="dialog">
                    <button class="btn btn-ghost">Cancel</button>
                </form>
                <button type="submit" class="btn btn-primary" id="btn-submit-edit-company">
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
        const alertClass = type === 'success' ? 'alert-success' : (type === 'error' ? 'alert-error' : 'alert-warning');
        container.innerHTML = `
            <div role="alert" class="alert ${alertClass} mb-4">
                <span>${message}</span>
            </div>`;
        setTimeout(() => { container.innerHTML = ''; }, type === 'error' ? 5000 : 3000);
    }

    function showFieldError(errorId, message) {
        const el = document.getElementById(errorId);
        if (!el) return;
        el.classList.remove('hidden');
        const span = el.querySelector('.label-text-alt');
        if (span) span.textContent = message;
    }

    function clearFieldError(errorId) {
        const el = document.getElementById(errorId);
        if (el) el.classList.add('hidden');
    }

    // ----------------------------------------------------------------
    // Auto-uppercase origin code inputs
    // ----------------------------------------------------------------
    ['create-origin-code', 'edit-origin-code'].forEach(function (id) {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('input', function () {
                const pos = this.selectionStart;
                this.value = this.value.toUpperCase();
                this.setSelectionRange(pos, pos);
            });
        }
    });

    // ----------------------------------------------------------------
    // Edit Company Modal: populate fields
    // ----------------------------------------------------------------
    document.querySelectorAll('.btn-edit-company').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('edit-company-id').value = this.dataset.companyId;
            document.getElementById('edit-origin-code').value = this.dataset.originCode;
            document.getElementById('edit-legal-name').value = this.dataset.legalName;
            clearFieldError('edit-origin-code-error');
            clearFieldError('edit-legal-name-error');
            document.getElementById('modal-edit-company').showModal();
        });
    });

    // ----------------------------------------------------------------
    // Deactivate Company
    // ----------------------------------------------------------------
    document.querySelectorAll('.btn-deactivate-company').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const companyId = this.dataset.companyId;
            const originCode = this.dataset.originCode;
            const legalName = this.dataset.legalName;
            const self = this;

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Deactivate Company?',
                    html: `Are you sure you want to deactivate <strong>${originCode} – ${legalName}</strong>?<br><br>New document uploads under this Origin Code will be prevented. Existing documents will remain unchanged.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Deactivate',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: 'var(--color-warning)',
                }).then(function (result) {
                    if (result.isConfirmed) {
                        deactivateCompany(companyId, self);
                    }
                });
            } else {
                if (confirm(`Deactivate company "${originCode} – ${legalName}"?`)) {
                    deactivateCompany(companyId, self);
                }
            }
        });
    });

    function deactivateCompany(companyId, btn) {
        setButtonLoading(btn, true);
        fetch(`/companies/${companyId}/deactivate`, {
            method: 'POST',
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
                showAlert('Company deactivated successfully.', 'success');
                setTimeout(function () { window.location.reload(); }, 1000);
            }
        })
        .catch(function () {
            showAlert('Network error. Please try again.', 'error');
            setButtonLoading(btn, false);
        });
    }

    // ----------------------------------------------------------------
    // Create Company Form Submit
    // ----------------------------------------------------------------
    const formCreate = document.getElementById('form-create-company');
    if (formCreate) {
        formCreate.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-create-company');
            const originCode = document.getElementById('create-origin-code').value.trim().toUpperCase();
            const legalName = document.getElementById('create-legal-name').value.trim();
            let valid = true;

            clearFieldError('create-origin-code-error');
            clearFieldError('create-legal-name-error');

            if (!originCode || !/^[A-Z]{2,4}$/.test(originCode)) {
                showFieldError('create-origin-code-error', 'Origin Code must be 2–4 uppercase letters.');
                valid = false;
            }
            if (!legalName) {
                showFieldError('create-legal-name-error', 'Legal name is required.');
                valid = false;
            }
            if (!valid) return;

            setButtonLoading(btn, true);
            fetch('/companies', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ origin_code: originCode, legal_name: legalName }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                setButtonLoading(btn, false);
                if (data.error || data.errors) {
                    const msg = data.error || Object.values(data.errors).flat().join(' ');
                    showAlert(msg, 'error');
                } else {
                    document.getElementById('modal-create-company').close();
                    showAlert('Company registered successfully.', 'success');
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
    // Edit Company Form Submit
    // ----------------------------------------------------------------
    const formEdit = document.getElementById('form-edit-company');
    if (formEdit) {
        formEdit.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-edit-company');
            const companyId = document.getElementById('edit-company-id').value;
            const originCode = document.getElementById('edit-origin-code').value.trim().toUpperCase();
            const legalName = document.getElementById('edit-legal-name').value.trim();
            let valid = true;

            clearFieldError('edit-origin-code-error');
            clearFieldError('edit-legal-name-error');

            if (!originCode || !/^[A-Z]{2,4}$/.test(originCode)) {
                showFieldError('edit-origin-code-error', 'Origin Code must be 2–4 uppercase letters.');
                valid = false;
            }
            if (!legalName) {
                showFieldError('edit-legal-name-error', 'Legal name is required.');
                valid = false;
            }
            if (!valid) return;

            setButtonLoading(btn, true);
            fetch(`/companies/${companyId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ origin_code: originCode, legal_name: legalName }),
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                setButtonLoading(btn, false);
                if (data.error || data.errors) {
                    const msg = data.error || Object.values(data.errors).flat().join(' ');
                    showAlert(msg, 'error');
                } else {
                    document.getElementById('modal-edit-company').close();
                    showAlert('Company updated successfully.', 'success');
                    setTimeout(function () { window.location.reload(); }, 1000);
                }
            })
            .catch(function () {
                setButtonLoading(btn, false);
                showAlert('Network error. Please try again.', 'error');
            });
        });
    }

})();
</script>
@endpush
