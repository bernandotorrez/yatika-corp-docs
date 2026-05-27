@extends('layouts.app')

@section('title', 'Document Detail')

@section('breadcrumbs')
    <li><a href="{{ route('documents.index') }}">Documents</a></li>
    <li>Detail</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Loading state --}}
    <div id="doc-loading" class="flex justify-center py-16">
        <span class="loading loading-spinner loading-lg text-primary"></span>
    </div>

    {{-- Document not found --}}
    <div id="doc-not-found" class="hidden text-center py-16">
        <div role="alert" class="alert alert-error max-w-md mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Document not found or you do not have permission to view it.</span>
        </div>
        <a href="{{ route('documents.index') }}" class="btn btn-ghost mt-4">Back to Documents</a>
    </div>

    {{-- Document content (populated via AJAX) --}}
    <div id="doc-content" class="hidden space-y-6">

        {{-- Page header --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <h1 class="text-2xl font-bold text-base-content" id="doc-title">—</h1>
                    <span id="doc-status-badge" class="badge badge-lg"></span>
                </div>
                <p class="font-mono text-sm text-base-content/60 mt-1" id="doc-number">—</p>
            </div>
            <div class="flex gap-2 flex-wrap">
                <a id="btn-download" href="#" class="btn btn-outline btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download
                </a>
                <a href="{{ route('documents.index') }}" class="btn btn-ghost btn-sm">Back</a>
            </div>
        </div>

        {{-- Document metadata card --}}
        <div class="card bg-base-100 shadow-md">
            <div class="card-body">
                <h2 class="card-title text-base mb-4">Document Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Category</p>
                        <p class="font-medium mt-1" id="doc-category">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Discipline Code</p>
                        <p class="font-medium mt-1" id="doc-discipline">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Document Type</p>
                        <p class="font-medium mt-1" id="doc-type">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Origin Code</p>
                        <p class="font-medium mt-1" id="doc-origin">—</p>
                    </div>
                    <div id="doc-project-row" class="hidden">
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Project Code</p>
                        <p class="font-medium mt-1" id="doc-project">—</p>
                    </div>
                    <div id="doc-area-row" class="hidden">
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">System / Area Code</p>
                        <p class="font-medium mt-1" id="doc-area">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Uploaded By</p>
                        <p class="font-medium mt-1" id="doc-uploader">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">Upload Date</p>
                        <p class="font-medium mt-1" id="doc-date">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-base-content/50 uppercase tracking-wide">File Size</p>
                        <p class="font-medium mt-1" id="doc-size">—</p>
                    </div>

                </div>

                {{-- Description --}}
                <div id="doc-description-row" class="hidden mt-4 pt-4 border-t border-base-200">
                    <p class="text-xs text-base-content/50 uppercase tracking-wide mb-2">Description</p>
                    <p class="text-sm text-base-content/80" id="doc-description"></p>
                </div>

            </div>
        </div>

        {{-- Approval actions card (shown only to approvers for pending docs) --}}
        <div id="approval-card" class="hidden">
            <div class="card bg-base-100 shadow-md">
                <div class="card-body">
                    <h2 class="card-title text-base mb-4">Approval Actions</h2>

                    {{-- Rejection reason field --}}
                    <div id="rejection-reason-field" class="form-control mb-4 hidden">
                        <label class="label">
                            <span class="label-text font-medium">Rejection Reason <span class="text-error">*</span></span>
                            <span class="label-text-alt text-base-content/50">10–500 characters</span>
                        </label>
                        <textarea id="rejection-reason" rows="3"
                            class="textarea textarea-bordered w-full"
                            placeholder="Provide a reason for rejection (minimum 10 characters)…"
                            maxlength="500"></textarea>
                        <div id="rejection-reason-error" class="text-error text-xs mt-1 hidden"></div>
                    </div>

                    <div class="card-actions">
                        <button id="btn-approve" class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Approve
                        </button>
                        <button id="btn-reject-toggle" class="btn btn-error btn-outline">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Reject
                        </button>
                        <button id="btn-reject-submit" class="btn btn-error hidden">
                            Submit Rejection
                        </button>
                        <button id="btn-reject-cancel" class="btn btn-ghost hidden">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Approval history --}}
        <div id="approval-history-card" class="hidden">
            <div class="card bg-base-100 shadow-md">
                <div class="card-body">
                    <h2 class="card-title text-base mb-4">Approval History</h2>
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Approver</th>
                                    <th>Date</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody id="approval-history-tbody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
    {{-- /doc-content --}}

</div>
@endsection

@push('scripts')
<script>
$(function () {
    // Extract document ID from URL
    var pathParts = window.location.pathname.split('/');
    var docId = pathParts[pathParts.length - 1];

    if (!docId || isNaN(docId)) {
        $('#doc-loading').addClass('hidden');
        $('#doc-not-found').removeClass('hidden');
        return;
    }

    loadDocument(docId);

    function loadDocument(id) {
        $.ajax({
            url: '/documents/' + id,
            method: 'GET',
            success: function (response) {
                $('#doc-loading').addClass('hidden');

                if (!response.success || !response.data) {
                    $('#doc-not-found').removeClass('hidden');
                    return;
                }

                renderDocument(response.data);
                $('#doc-content').removeClass('hidden');
            },
            error: function (xhr) {
                $('#doc-loading').addClass('hidden');
                $('#doc-not-found').removeClass('hidden');
            }
        });
    }

    function renderDocument(doc) {
        // Header
        $('#doc-title').text(doc.title || 'Untitled');
        $('#doc-number').text(doc.document_number || '—');
        $('#btn-download').attr('href', '/documents/' + doc.id + '/download');

        // Status badge
        var badgeClass = doc.status === 'approved'
            ? 'badge-success'
            : (doc.status === 'pending' ? 'badge-warning' : 'badge-error');
        var statusLabel = doc.status
            ? doc.status.charAt(0).toUpperCase() + doc.status.slice(1)
            : '—';
        $('#doc-status-badge').attr('class', 'badge badge-lg ' + badgeClass).text(statusLabel);

        // Metadata
        var categoryLabel = doc.document_category
            ? doc.document_category.charAt(0).toUpperCase() + doc.document_category.slice(1)
            : '—';
        $('#doc-category').text(categoryLabel);
        $('#doc-discipline').text(doc.discipline_code || '—');
        $('#doc-type').text(doc.document_type_code || '—');
        $('#doc-origin').text(doc.origin_code || '—');

        if (doc.project_code) {
            $('#doc-project').text(doc.project_code);
            $('#doc-project-row').removeClass('hidden');
        }
        if (doc.system_area_code) {
            $('#doc-area').text(doc.system_area_code);
            $('#doc-area-row').removeClass('hidden');
        }

        var uploaderName = doc.uploader ? doc.uploader.name : (doc.uploaded_by || '—');
        $('#doc-uploader').text(uploaderName);
        $('#doc-date').text(doc.uploaded_at ? doc.uploaded_at.substring(0, 10) : '—');

        if (doc.file_size_bytes) {
            var sizeKb = (doc.file_size_bytes / 1024).toFixed(1);
            var sizeMb = (doc.file_size_bytes / (1024 * 1024)).toFixed(2);
            $('#doc-size').text(doc.file_size_bytes > 1048576 ? sizeMb + ' MB' : sizeKb + ' KB');
        }

        if (doc.description) {
            $('#doc-description').text(doc.description);
            $('#doc-description-row').removeClass('hidden');
        }

        // Approval history
        if (doc.approvals && doc.approvals.length > 0) {
            var rows = '';
            doc.approvals.forEach(function (approval) {
                var actionBadge = approval.action === 'approved'
                    ? '<span class="badge badge-success badge-sm">Approved</span>'
                    : '<span class="badge badge-error badge-sm">Rejected</span>';
                var approverName = approval.approver ? approval.approver.name : '—';
                rows += '<tr>' +
                    '<td>' + actionBadge + '</td>' +
                    '<td>' + $('<span>').text(approverName).html() + '</td>' +
                    '<td class="text-sm">' + $('<span>').text(approval.actioned_at ? approval.actioned_at.substring(0, 10) : '—').html() + '</td>' +
                    '<td class="text-sm text-base-content/70">' + $('<span>').text(approval.rejection_reason || '—').html() + '</td>' +
                    '</tr>';
            });
            $('#approval-history-tbody').html(rows);
            $('#approval-history-card').removeClass('hidden');
        }

        // Show approval actions for pending documents (approvers only)
        // The server-side permission check handles actual authorization;
        // we show the UI if the user has the approve permission in their permissions set
        if (doc.status === 'pending' && typeof userPermissions !== 'undefined') {
            var canApprove = false;
            if (Array.isArray(userPermissions)) {
                canApprove = userPermissions.indexOf('approve') !== -1;
            } else if (typeof userPermissions === 'object') {
                canApprove = userPermissions.approve === true || userPermissions.approve;
            }
            if (canApprove) {
                $('#approval-card').removeClass('hidden');
            }
        }

        // Store doc id for approval actions
        $('#btn-approve').data('id', doc.id);
        $('#btn-reject-submit').data('id', doc.id);
    }

    // Approve button
    $('#btn-approve').on('click', function () {
        var docId = $(this).data('id');
        var $btn = $(this);

        Swal.fire({
            title: 'Approve Document',
            text: 'Are you sure you want to approve this document?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Approve',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'var(--color-success)',
        }).then(function (result) {
            if (result.isConfirmed) {
                $btn.addClass('btn-disabled').html('<span class="loading loading-spinner loading-sm"></span> Approving…');

                $.ajax({
                    url: '{{ route('approvals.approve') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        document_id: docId,
                    },
                    success: function (response) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Document approved successfully.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Approve');
                        var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to approve document.';
                        showErrorToast(msg);
                    }
                });
            }
        });
    });

    // Toggle rejection form
    $('#btn-reject-toggle').on('click', function () {
        $('#rejection-reason-field').removeClass('hidden');
        $('#btn-reject-toggle').addClass('hidden');
        $('#btn-approve').addClass('hidden');
        $('#btn-reject-submit').removeClass('hidden');
        $('#btn-reject-cancel').removeClass('hidden');
    });

    $('#btn-reject-cancel').on('click', function () {
        $('#rejection-reason-field').addClass('hidden');
        $('#rejection-reason').val('');
        $('#rejection-reason-error').addClass('hidden').text('');
        $('#btn-reject-toggle').removeClass('hidden');
        $('#btn-approve').removeClass('hidden');
        $('#btn-reject-submit').addClass('hidden');
        $('#btn-reject-cancel').addClass('hidden');
    });

    // Submit rejection
    $('#btn-reject-submit').on('click', function () {
        var docId = $(this).data('id');
        var reason = $('#rejection-reason').val().trim();
        var $btn = $(this);

        $('#rejection-reason-error').addClass('hidden').text('');

        if (reason.length < 10) {
            $('#rejection-reason-error').text('Rejection reason must be at least 10 characters.').removeClass('hidden');
            return;
        }
        if (reason.length > 500) {
            $('#rejection-reason-error').text('Rejection reason must not exceed 500 characters.').removeClass('hidden');
            return;
        }

        Swal.fire({
            title: 'Reject Document',
            text: 'Are you sure you want to reject this document?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Reject',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'var(--color-error)',
        }).then(function (result) {
            if (result.isConfirmed) {
                $btn.addClass('btn-disabled').html('<span class="loading loading-spinner loading-sm"></span> Rejecting…');

                $.ajax({
                    url: '{{ route('approvals.reject') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        document_id: docId,
                        reason: reason,
                    },
                    success: function (response) {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Document rejected.',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        }).then(function () {
                            window.location.reload();
                        });
                    },
                    error: function (xhr) {
                        $btn.removeClass('btn-disabled').text('Submit Rejection');
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            var errors = xhr.responseJSON.errors;
                            if (errors.reason) {
                                $('#rejection-reason-error').text(errors.reason[0]).removeClass('hidden');
                            }
                        } else {
                            var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to reject document.';
                            showErrorToast(msg);
                        }
                    }
                });
            }
        });
    });

    function showErrorToast(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: message,
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
        });
    }
});
</script>
@endpush
