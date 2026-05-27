@extends('layouts.app')

@section('title', 'Documents')

@section('breadcrumbs')
    <li>Documents</li>
@endsection

@section('content')
<div class="space-y-4">

    {{-- Page header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Documents</h1>
            <p class="text-base-content/60 text-sm mt-1">Browse and manage all documents</p>
        </div>
        @canAction('upload', null)
        <a href="{{ route('documents.create') }}" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Upload Document
        </a>
        @endCanAction
    </div>

    {{-- Category tabs --}}
    <div class="tabs tabs-bordered" role="tablist">
        <button class="tab tab-active" role="tab" data-category="all" id="tab-all">All Documents</button>
        <button class="tab" role="tab" data-category="general" id="tab-general">General</button>
        <button class="tab" role="tab" data-category="technical" id="tab-technical">Technical</button>
    </div>

    {{-- Filter bar --}}
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body py-4">
            <div class="flex flex-wrap gap-3 items-end">

                {{-- Search input --}}
                <div class="form-control flex-1 min-w-48">
                    <label class="label py-1">
                        <span class="label-text text-xs">Search</span>
                    </label>
                    <input type="text" id="filter-search" placeholder="Document number or title…"
                        class="input input-bordered input-sm w-full" />
                </div>

                {{-- Status filter --}}
                <div class="form-control min-w-36">
                    <label class="label py-1">
                        <span class="label-text text-xs">Status</span>
                    </label>
                    <select id="filter-status" class="select select-bordered select-sm">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>

                {{-- Discipline Code filter --}}
                <div class="form-control min-w-36">
                    <label class="label py-1">
                        <span class="label-text text-xs">Discipline</span>
                    </label>
                    <details class="dropdown">
                        <summary class="select select-bordered select-sm w-full cursor-pointer" id="filter-discipline-label">All Disciplines</summary>
                        <ul class="dropdown-content menu bg-base-100 rounded-box z-50 w-52 p-2 shadow-lg border border-base-200 max-h-60 overflow-y-auto">
                            <li><button data-value="" class="discipline-option">All Disciplines</button></li>
                            @foreach(['AP','AU','CD','CS','EL','EN','GE','GM','HS','IC','ME','NC','PE','PL','PM','QA','TD','VD'] as $code)
                            <li><button data-value="{{ $code }}" class="discipline-option">{{ $code }}</button></li>
                            @endforeach
                        </ul>
                    </details>
                    <input type="hidden" id="filter-discipline" value="">
                </div>

                {{-- Origin Code filter --}}
                <div class="form-control min-w-36">
                    <label class="label py-1">
                        <span class="label-text text-xs">Origin</span>
                    </label>
                    <select id="filter-origin" class="select select-bordered select-sm">
                        <option value="">All Origins</option>
                    </select>
                </div>

                {{-- Per page --}}
                <div class="form-control min-w-28">
                    <label class="label py-1">
                        <span class="label-text text-xs">Per page</span>
                    </label>
                    <select id="filter-per-page" class="select select-bordered select-sm">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>

                {{-- Reset button --}}
                <div class="form-control">
                    <label class="label py-1"><span class="label-text text-xs">&nbsp;</span></label>
                    <button id="btn-reset-filters" class="btn btn-ghost btn-sm">Reset</button>
                </div>

            </div>
        </div>
    </div>

    {{-- Document table --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body p-0">

            {{-- Loading state --}}
            <div id="docs-loading" class="flex justify-center py-12">
                <span class="loading loading-spinner loading-md text-primary"></span>
            </div>

            {{-- Table --}}
            <div id="docs-table-container" class="hidden overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th class="w-8">
                                <input type="checkbox" id="select-all" class="checkbox checkbox-sm" />
                            </th>
                            <th>Document Number</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Discipline</th>
                            <th>Origin</th>
                            <th>Status</th>
                            <th>Uploaded</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="docs-tbody">
                    </tbody>
                </table>
            </div>

            {{-- Empty state --}}
            <div id="docs-empty" class="hidden text-center py-12 text-base-content/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="font-medium">No documents found</p>
                <p class="text-sm mt-1">Try adjusting your filters or upload a new document.</p>
            </div>

            {{-- Pagination --}}
            <div id="docs-pagination" class="hidden flex flex-col sm:flex-row items-center justify-between gap-3 px-4 py-3 border-t border-base-200">
                <div class="text-sm text-base-content/60" id="pagination-info"></div>
                <div class="join" id="pagination-controls"></div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(function () {
    var currentPage = 1;
    var currentCategory = 'all';
    var searchTimer = null;

    // Initial load
    loadDocuments();

    // Category tabs
    $('[data-category]').on('click', function () {
        $('[data-category]').removeClass('tab-active');
        $(this).addClass('tab-active');
        currentCategory = $(this).data('category');
        currentPage = 1;
        loadDocuments();
    });

    // Discipline dropdown options
    $(document).on('click', '.discipline-option', function (e) {
        e.preventDefault();
        var val = $(this).data('value');
        var label = val || 'All Disciplines';
        $('#filter-discipline').val(val);
        $('#filter-discipline-label').text(label);
        currentPage = 1;
        loadDocuments();
    });

    // Filter changes
    $('#filter-status, #filter-origin, #filter-per-page').on('change', function () {
        currentPage = 1;
        loadDocuments();
    });

    // Search with 1-second debounce
    $('#filter-search').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            currentPage = 1;
            loadDocuments();
        }, 1000);
    });

    // Reset filters
    $('#btn-reset-filters').on('click', function () {
        $('#filter-search').val('');
        $('#filter-status').val('');
        $('#filter-discipline').val('');
        $('#filter-discipline-label').text('All Disciplines');
        $('#filter-origin').val('');
        $('#filter-per-page').val('10');
        currentPage = 1;
        loadDocuments();
    });

    // Select all checkbox
    $('#select-all').on('change', function () {
        $('.doc-checkbox').prop('checked', $(this).is(':checked'));
    });

    function getFilters() {
        var filters = {
            page: currentPage,
            per_page: $('#filter-per-page').val(),
        };
        var search = $('#filter-search').val().trim();
        var status = $('#filter-status').val();
        var discipline = $('#filter-discipline').val();
        var origin = $('#filter-origin').val();
        var category = currentCategory !== 'all' ? currentCategory : '';

        if (search) filters.search = search;
        if (status) filters.status = status;
        if (discipline) filters.discipline_code = discipline;
        if (origin) filters.origin_code = origin;
        if (category) filters.document_category = category;

        return filters;
    }

    function loadDocuments() {
        $('#docs-loading').removeClass('hidden');
        $('#docs-table-container').addClass('hidden');
        $('#docs-empty').addClass('hidden');
        $('#docs-pagination').addClass('hidden');

        $.ajax({
            url: '{{ route('documents.index') }}',
            method: 'GET',
            data: getFilters(),
            success: function (response) {
                $('#docs-loading').addClass('hidden');

                if (!response.success) {
                    showErrorToast('Failed to load documents.');
                    return;
                }

                var items = response.data;
                var meta = response.meta;

                if (items.length === 0) {
                    $('#docs-empty').removeClass('hidden');
                    return;
                }

                renderTable(items);
                renderPagination(meta);
                $('#docs-table-container').removeClass('hidden');
                $('#docs-pagination').removeClass('hidden');
            },
            error: function (xhr) {
                $('#docs-loading').addClass('hidden');
                $('#docs-empty').removeClass('hidden');
                showErrorToast('Failed to load documents. Please try again.');
            }
        });
    }

    function renderTable(items) {
        var rows = '';
        items.forEach(function (doc) {
            var badgeClass = doc.status === 'approved'
                ? 'badge-success'
                : (doc.status === 'pending' ? 'badge-warning' : 'badge-error');
            var statusLabel = doc.status
                ? doc.status.charAt(0).toUpperCase() + doc.status.slice(1)
                : '—';
            var categoryLabel = doc.document_category
                ? doc.document_category.charAt(0).toUpperCase() + doc.document_category.slice(1)
                : '—';

            rows += '<tr>' +
                '<td><input type="checkbox" class="checkbox checkbox-sm doc-checkbox" data-id="' + doc.id + '"></td>' +
                '<td class="font-mono text-sm">' + $('<span>').text(doc.document_number || '—').html() + '</td>' +
                '<td class="max-w-xs truncate">' + $('<span>').text(doc.title || '—').html() + '</td>' +
                '<td><span class="badge badge-ghost badge-sm">' + $('<span>').text(categoryLabel).html() + '</span></td>' +
                '<td>' + $('<span>').text(doc.discipline_code || '—').html() + '</td>' +
                '<td>' + $('<span>').text(doc.origin_code || '—').html() + '</td>' +
                '<td><span class="badge ' + badgeClass + ' badge-sm">' + statusLabel + '</span></td>' +
                '<td class="text-sm text-base-content/60">' + $('<span>').text(doc.uploaded_at ? doc.uploaded_at.substring(0, 10) : '—').html() + '</td>' +
                '<td>' +
                    '<div class="flex justify-end gap-1">' +
                        '<div class="tooltip" data-tip="View">' +
                            '<a href="/documents/' + doc.id + '" class="btn btn-ghost btn-sm btn-square">' +
                                '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>' +
                            '</a>' +
                        '</div>' +
                        '<div class="tooltip" data-tip="Download">' +
                            '<a href="/documents/' + doc.id + '/download" class="btn btn-ghost btn-sm btn-square">' +
                                '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>' +
                            '</a>' +
                        '</div>' +
                        '<div class="tooltip" data-tip="Delete">' +
                            '<button class="btn btn-ghost btn-sm btn-square text-error btn-delete-doc" data-id="' + doc.id + '" data-number="' + $('<span>').text(doc.document_number || '').html() + '">' +
                                '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>' +
                            '</button>' +
                        '</div>' +
                    '</div>' +
                '</td>' +
                '</tr>';
        });
        $('#docs-tbody').html(rows);
    }

    function renderPagination(meta) {
        var total = meta.total || 0;
        var perPage = meta.per_page || 10;
        var currentPg = meta.current_page || 1;
        var lastPage = meta.last_page || 1;
        var from = ((currentPg - 1) * perPage) + 1;
        var to = Math.min(currentPg * perPage, total);

        $('#pagination-info').text('Showing ' + from + '–' + to + ' of ' + total + ' documents');

        var controls = '';
        controls += '<button class="join-item btn btn-sm" id="btn-prev-page" ' + (currentPg <= 1 ? 'disabled' : '') + '>«</button>';

        // Show up to 5 page buttons
        var startPage = Math.max(1, currentPg - 2);
        var endPage = Math.min(lastPage, startPage + 4);
        for (var p = startPage; p <= endPage; p++) {
            controls += '<button class="join-item btn btn-sm ' + (p === currentPg ? 'btn-active' : '') + '" data-page="' + p + '">' + p + '</button>';
        }

        controls += '<button class="join-item btn btn-sm" id="btn-next-page" ' + (currentPg >= lastPage ? 'disabled' : '') + '>»</button>';
        $('#pagination-controls').html(controls);

        // Pagination click handlers
        $('#btn-prev-page').on('click', function () {
            if (currentPage > 1) { currentPage--; loadDocuments(); }
        });
        $('#btn-next-page').on('click', function () {
            if (currentPage < lastPage) { currentPage++; loadDocuments(); }
        });
        $('[data-page]').on('click', function () {
            currentPage = parseInt($(this).data('page'));
            loadDocuments();
        });
    }

    // Delete document
    $(document).on('click', '.btn-delete-doc', function () {
        var docId = $(this).data('id');
        var docNumber = $(this).data('number');
        var $btn = $(this);

        Swal.fire({
            title: 'Delete Document',
            html: 'Are you sure you want to delete <strong>' + $('<span>').text(docNumber).html() + '</strong>? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: 'var(--color-error)',
        }).then(function (result) {
            if (result.isConfirmed) {
                $btn.addClass('btn-disabled').html('<span class="loading loading-spinner loading-xs"></span>');

                $.ajax({
                    url: '/documents/' + docId,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function (response) {
                        if (response.success) {
                            showSuccessToast('Document deleted successfully.');
                            loadDocuments();
                        } else {
                            showErrorToast(response.message || 'Failed to delete document.');
                            $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>');
                        }
                    },
                    error: function (xhr) {
                        var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Server error. Please try again.';
                        showErrorToast(msg);
                        $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>');
                    }
                });
            }
        });
    });

    function showSuccessToast(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    }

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
