@extends('layouts.app')

@section('title', 'Approval Queue')

@section('breadcrumbs')
    <li>Approvals</li>
@endsection

@section('content')
<div class="space-y-4">

    {{-- Page header --}}
    <div>
        <h1 class="text-2xl font-bold text-base-content">Approval Queue</h1>
        <p class="text-base-content/60 text-sm mt-1">Review and action pending documents.</p>
    </div>

    {{-- Inline notification area --}}
    <div id="approval-notification" class="hidden"></div>

    {{-- Queue card --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body p-0">

            {{-- Loading state --}}
            <div id="queue-loading" class="flex justify-center py-12">
                <span class="loading loading-spinner loading-md text-primary"></span>
            </div>

            {{-- Table --}}
            <div id="queue-table-container" class="hidden overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Document Number</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Discipline</th>
                            <th>Origin</th>
                            <th>Uploaded By</th>
                            <th>Upload Date</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="queue-tbody">
                    </tbody>
                </table>
            </div>

            {{-- Empty state --}}
            <div id="queue-empty" class="hidden text-center py-12 text-base-content/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <p class="font-medium">No pending documents</p>
                <p class="text-sm mt-1">All documents have been reviewed. Check back later.</p>
            </div>

        </div>
    </div>

    {{-- Rejection modal --}}
    <dialog id="rejection-modal" class="modal">
        <div class="modal-box">
            <h3 class="font-bold text-lg mb-4">Reject Document</h3>

            <p class="text-sm text-base-content/70 mb-4">
                Rejecting: <span id="modal-doc-number" class="font-mono font-semibold text-base-content"></span>
            </p>

            <div class="form-control">
                <label class="label">
                    <span class="label-text font-medium">Rejection Reason <span class="text-error">*</span></span>
                    <span class="label-text-alt text-base-content/50">10–500 characters</span>
                </label>
                <textarea id="modal-rejection-reason" rows="4"
                    class="textarea textarea-bordered w-full"
                    placeholder="Provide a clear reason for rejection (minimum 10 characters)…"
                    maxlength="500"></textarea>
                <div id="modal-rejection-error" class="text-error text-xs mt-1 hidden"></div>
            </div>

            <div class="modal-action">
                <button id="btn-modal-cancel" class="btn btn-ghost">Cancel</button>
                <button id="btn-modal-submit-reject" class="btn btn-error" data-id="" data-number="">
                    Submit Rejection
                </button>
            </div>
        </div>
        {{-- Click outside to close --}}
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

</div>
@endsection

@push('scripts')
<script>
$(function () {

    // Load the pending queue on page load
    loadQueue();

    function loadQueue() {
        $('#queue-loading').removeClass('hidden');
        $('#queue-table-container').addClass('hidden');
        $('#queue-empty').addClass('hidden');

        $.ajax({
            url: '{{ route('approvals.index') }}',
            method: 'GET',
            success: function (response) {
                $('#queue-loading').addClass('hidden');

                var items = Array.isArray(response) ? response : (response.data || []);

                if (items.length === 0) {
                    $('#queue-empty').removeClass('hidden');
                    return;
                }

                renderQueue(items);
                $('#queue-table-container').removeClass('hidden');
            },
            error: function (xhr) {
                $('#queue-loading').addClass('hidden');
                $('#queue-empty').removeClass('hidden');
                var msg = window.categorizeAjaxError(xhr);
                showInlineAlert('approval-notification', msg, 'error');
            }
        });
    }

    function renderQueue(items) {
        var rows = '';
        items.forEach(function (doc) {
            var uploaderName = doc.uploader ? doc.uploader.name : (doc.uploaded_by || '—');
            var uploadDate = doc.uploaded_at ? doc.uploaded_at.substring(0, 10) : '—';

            rows += '<tr data-id="' + doc.id + '">' +
                '<td class="font-mono text-sm">' + $('<span>').text(doc.document_number || '—').html() + '</td>' +
                '<td class="max-w-xs truncate">' + $('<span>').text(doc.title || '—').html() + '</td>' +
                '<td>' +
                    '<span class="badge badge-ghost badge-sm">' +
                        $('<span>').text(doc.document_category
                            ? doc.document_category.charAt(0).toUpperCase() + doc.document_category.slice(1)
                            : '—').html() +
                    '</span>' +
                '</td>' +
                '<td>' + $('<span>').text(doc.discipline_code || '—').html() + '</td>' +
                '<td>' + $('<span>').text(doc.origin_code || '—').html() + '</td>' +
                '<td>' + $('<span>').text(uploaderName).html() + '</td>' +
                '<td class="text-sm text-base-content/60">' + $('<span>').text(uploadDate).html() + '</td>' +
                '<td>' +
                    '<div class="flex justify-end gap-2">' +
                        '<div class="tooltip" data-tip="View document">' +
                            '<a href="/documents/' + doc.id + '" class="btn btn-ghost btn-sm btn-square">' +
                                '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>' +
                            '</a>' +
                        '</div>' +
                        '<button class="btn btn-success btn-sm btn-approve-doc"' +
                            ' data-id="' + doc.id + '"' +
                            ' data-number="' + $('<span>').text(doc.document_number || '').html() + '">' +
                            '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>' +
                            'Approve' +
                        '</button>' +
                        '<button class="btn btn-error btn-sm btn-reject-doc"' +
                            ' data-id="' + doc.id + '"' +
                            ' data-number="' + $('<span>').text(doc.document_number || '').html() + '">' +
                            '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>' +
                            'Reject' +
                        '</button>' +
                    '</div>' +
                '</td>' +
                '</tr>';
        });
        $('#queue-tbody').html(rows);
    }

    /* ------------------------------------------------------------------
     * Approve action
     * ---------------------------------------------------------------- */
    $(document).on('click', '.btn-approve-doc', function () {
        var docId = $(this).data('id');
        var docNumber = $(this).data('number');
        var $btn = $(this);

        Swal.fire({
            title: 'Approve Document',
            html: 'Approve <strong>' + $('<span>').text(docNumber).html() + '</strong>?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Approve',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'var(--color-success)',
        }).then(function (result) {
            if (!result.isConfirmed) return;

            // Show loading state within 200ms (immediate in practice)
            $btn.addClass('btn-disabled').html(
                '<span class="loading loading-spinner loading-sm"></span> Approving…'
            );

            $.ajax({
                url: '{{ route('approvals.approve') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    document_id: docId,
                },
                success: function (response) {
                    // Remove loading state within 500ms
                    setTimeout(function () {
                        $btn.removeClass('btn-disabled');
                    }, 500);

                    showSuccessToast('Document approved successfully.');
                    // Remove the row from the queue
                    $('tr[data-id="' + docId + '"]').fadeOut(300, function () {
                        $(this).remove();
                        if ($('#queue-tbody tr').length === 0) {
                            $('#queue-table-container').addClass('hidden');
                            $('#queue-empty').removeClass('hidden');
                        }
                    });
                },
                error: function (xhr) {
                    setTimeout(function () {
                        $btn.removeClass('btn-disabled').html(
                            '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Approve'
                        );
                    }, 500);
                    showErrorToast(window.categorizeAjaxError(xhr));
                }
            });
        });
    });

    /* ------------------------------------------------------------------
     * Reject action — open modal
     * ---------------------------------------------------------------- */
    $(document).on('click', '.btn-reject-doc', function () {
        var docId = $(this).data('id');
        var docNumber = $(this).data('number');

        // Populate modal
        $('#modal-doc-number').text(docNumber);
        $('#btn-modal-submit-reject').data('id', docId).data('number', docNumber);
        $('#modal-rejection-reason').val('');
        $('#modal-rejection-error').addClass('hidden').text('');

        // Open modal
        document.getElementById('rejection-modal').showModal();
    });

    // Cancel button closes modal
    $('#btn-modal-cancel').on('click', function () {
        document.getElementById('rejection-modal').close();
    });

    /* ------------------------------------------------------------------
     * Submit rejection from modal
     * ---------------------------------------------------------------- */
    $('#btn-modal-submit-reject').on('click', function () {
        var docId = $(this).data('id');
        var docNumber = $(this).data('number');
        var reason = $('#modal-rejection-reason').val().trim();
        var $btn = $(this);

        // Client-side validation
        $('#modal-rejection-error').addClass('hidden').text('');
        if (reason.length < 10) {
            $('#modal-rejection-error').text('Rejection reason must be at least 10 characters.').removeClass('hidden');
            return;
        }
        if (reason.length > 500) {
            $('#modal-rejection-error').text('Rejection reason must not exceed 500 characters.').removeClass('hidden');
            return;
        }

        // SweetAlert2 confirmation before submitting
        Swal.fire({
            title: 'Confirm Rejection',
            html: 'Reject <strong>' + $('<span>').text(docNumber).html() + '</strong>? This will keep the document in Pending status.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Reject',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'var(--color-error)',
        }).then(function (result) {
            if (!result.isConfirmed) return;

            // Show loading state within 200ms
            $btn.addClass('btn-disabled').html(
                '<span class="loading loading-spinner loading-sm"></span> Rejecting…'
            );

            $.ajax({
                url: '{{ route('approvals.reject') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    document_id: docId,
                    reason: reason,
                },
                success: function (response) {
                    // Remove loading state within 500ms
                    setTimeout(function () {
                        $btn.removeClass('btn-disabled').text('Submit Rejection');
                    }, 500);

                    document.getElementById('rejection-modal').close();
                    showWarningToast('Document rejected.');

                    // Remove the row from the queue
                    $('tr[data-id="' + docId + '"]').fadeOut(300, function () {
                        $(this).remove();
                        if ($('#queue-tbody tr').length === 0) {
                            $('#queue-table-container').addClass('hidden');
                            $('#queue-empty').removeClass('hidden');
                        }
                    });
                },
                error: function (xhr) {
                    setTimeout(function () {
                        $btn.removeClass('btn-disabled').text('Submit Rejection');
                    }, 500);

                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        if (errors.reason) {
                            $('#modal-rejection-error').text(errors.reason[0]).removeClass('hidden');
                        } else {
                            showErrorToast(window.categorizeAjaxError(xhr));
                        }
                    } else {
                        showErrorToast(window.categorizeAjaxError(xhr));
                    }
                }
            });
        });
    });

});
</script>
@endpush
