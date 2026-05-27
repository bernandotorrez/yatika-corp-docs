@extends('layouts.app')

@section('title', 'Search Documents')

@section('breadcrumbs')
    <li>Search</li>
@endsection

@section('content')
<div class="space-y-6">

    {{-- Page header --}}
    <div>
        <h1 class="text-2xl font-bold text-base-content">Search Documents</h1>
        <p class="text-base-content/60 text-sm mt-1">Filter and search across all accessible documents.</p>
    </div>

    {{-- Search & filter card --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body">
            <h2 class="card-title text-base mb-4">Filters</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                {{-- Keyword search --}}
                <div class="form-control sm:col-span-2 lg:col-span-3">
                    <label class="label">
                        <span class="label-text">Keyword Search</span>
                    </label>
                    <div class="relative">
                        <input type="text" id="search-query" placeholder="Search by document number, title…"
                            class="input input-bordered w-full pr-10" />
                        <span id="search-spinner" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                            <span class="loading loading-spinner loading-xs text-primary"></span>
                        </span>
                    </div>
                </div>

                {{-- Discipline Code --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Discipline Code</span>
                    </label>
                    <select id="search-discipline" class="select select-bordered w-full">
                        <option value="">All Disciplines</option>
                        @foreach(['AP','AU','CD','CS','EL','EN','GE','GM','HS','IC','ME','NC','PE','PL','PM','QA','TD','VD'] as $code)
                        <option value="{{ $code }}">{{ $code }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Document Type Code --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Document Type Code</span>
                    </label>
                    <select id="search-type" class="select select-bordered w-full">
                        <option value="">All Types</option>
                        @foreach(['BR','CA','CC','CE','CH','CL','CM','CT','DE','DG','DR','DS','EV','FO','IN','LP','LS','MA','MM','OS','PC','PL','PR','PT','RE','RP','RQ','SL','SP','ST','TS'] as $code)
                        <option value="{{ $code }}">{{ $code }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Origin Code --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Origin Code</span>
                    </label>
                    <select id="search-origin" class="select select-bordered w-full">
                        <option value="">All Origins</option>
                    </select>
                </div>

                {{-- Status --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Status</span>
                    </label>
                    <select id="search-status" class="select select-bordered w-full">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>

                {{-- Date From --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Date From</span>
                    </label>
                    <input type="date" id="search-date-from" class="input input-bordered w-full" />
                </div>

                {{-- Date To --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Date To</span>
                    </label>
                    <input type="date" id="search-date-to" class="input input-bordered w-full" />
                </div>

                {{-- Per page --}}
                <div class="form-control">
                    <label class="label">
                        <span class="label-text">Results per page</span>
                    </label>
                    <select id="search-per-page" class="select select-bordered w-full">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>

            </div>

            {{-- Date range error --}}
            <div id="date-range-error" class="hidden mt-2">
                <div role="alert" class="alert alert-warning py-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="text-sm">Start date must not be after end date.</span>
                </div>
            </div>

            <div class="flex gap-2 mt-4">
                <button id="btn-search" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Search
                </button>
                <button id="btn-reset-search" class="btn btn-ghost">Reset</button>
            </div>

        </div>
    </div>

    {{-- Results --}}
    <div id="search-results-section" class="hidden">
        <div class="card bg-base-100 shadow-md">
            <div class="card-body p-0">

                {{-- Results header --}}
                <div class="flex items-center justify-between px-4 py-3 border-b border-base-200">
                    <p class="text-sm text-base-content/60" id="search-results-info">0 results</p>
                </div>

                {{-- Loading --}}
                <div id="search-loading" class="hidden flex justify-center py-10">
                    <span class="loading loading-spinner loading-md text-primary"></span>
                </div>

                {{-- Results table --}}
                <div id="search-table-container" class="hidden overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr>
                                <th>Document Number</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Discipline</th>
                                <th>Type</th>
                                <th>Origin</th>
                                <th>Status</th>
                                <th>Uploaded</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="search-results-tbody">
                        </tbody>
                    </table>
                </div>

                {{-- Empty state --}}
                <div id="search-empty" class="hidden text-center py-12 text-base-content/50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <p class="font-medium">No documents found</p>
                    <p class="text-sm mt-1">No documents match the given criteria.</p>
                </div>

                {{-- Pagination --}}
                <div id="search-pagination" class="hidden flex flex-col sm:flex-row items-center justify-between gap-3 px-4 py-3 border-t border-base-200">
                    <div class="text-sm text-base-content/60" id="search-pagination-info"></div>
                    <div class="join" id="search-pagination-controls"></div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(function () {
    var currentPage = 1;
    var searchTimer = null;

    // Load origin codes
    $.ajax({
        url: '{{ route('companies.index') }}',
        method: 'GET',
        success: function (response) {
            var companies = Array.isArray(response) ? response : (response.data || []);
            companies.forEach(function (company) {
                $('#search-origin').append(
                    $('<option>').val(company.origin_code).text(company.origin_code + ' — ' + company.legal_name)
                );
            });
        }
    });

    // Debounced search on keyword input
    $('#search-query').on('input', function () {
        clearTimeout(searchTimer);
        $('#search-spinner').removeClass('hidden');
        searchTimer = setTimeout(function () {
            currentPage = 1;
            executeSearch();
        }, 1000);
    });

    // Filter changes trigger search
    $('#search-discipline, #search-type, #search-origin, #search-status, #search-per-page').on('change', function () {
        currentPage = 1;
        executeSearch();
    });

    // Date range validation
    $('#search-date-from, #search-date-to').on('change', function () {
        var from = $('#search-date-from').val();
        var to = $('#search-date-to').val();
        if (from && to && from > to) {
            $('#date-range-error').removeClass('hidden');
            return;
        }
        $('#date-range-error').addClass('hidden');
        currentPage = 1;
        executeSearch();
    });

    // Manual search button
    $('#btn-search').on('click', function () {
        var from = $('#search-date-from').val();
        var to = $('#search-date-to').val();
        if (from && to && from > to) {
            $('#date-range-error').removeClass('hidden');
            return;
        }
        $('#date-range-error').addClass('hidden');
        currentPage = 1;
        executeSearch();
    });

    // Reset
    $('#btn-reset-search').on('click', function () {
        $('#search-query').val('');
        $('#search-discipline').val('');
        $('#search-type').val('');
        $('#search-origin').val('');
        $('#search-status').val('');
        $('#search-date-from').val('');
        $('#search-date-to').val('');
        $('#search-per-page').val('10');
        $('#date-range-error').addClass('hidden');
        $('#search-results-section').addClass('hidden');
        currentPage = 1;
    });

    function getSearchParams() {
        var params = { page: currentPage, per_page: $('#search-per-page').val() };
        var query = $('#search-query').val().trim();
        var discipline = $('#search-discipline').val();
        var type = $('#search-type').val();
        var origin = $('#search-origin').val();
        var status = $('#search-status').val();
        var dateFrom = $('#search-date-from').val();
        var dateTo = $('#search-date-to').val();

        if (query) params.query = query;
        if (discipline) params.discipline_code = discipline;
        if (type) params.document_type_code = type;
        if (origin) params.origin_code = origin;
        if (status) params.status = status;
        if (dateFrom) params.date_from = dateFrom;
        if (dateTo) params.date_to = dateTo;

        return params;
    }

    function executeSearch() {
        $('#search-results-section').removeClass('hidden');
        $('#search-loading').removeClass('hidden');
        $('#search-table-container').addClass('hidden');
        $('#search-empty').addClass('hidden');
        $('#search-pagination').addClass('hidden');
        $('#search-spinner').removeClass('hidden');

        var $btn = $('#btn-search');
        $btn.addClass('btn-disabled').html('<span class="loading loading-spinner loading-sm"></span> Searching…');

        $.ajax({
            url: '{{ route('search.results') }}',
            method: 'GET',
            data: getSearchParams(),
            success: function (response) {
                $('#search-loading').addClass('hidden');
                $('#search-spinner').addClass('hidden');
                $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg> Search');

                var items = response.data || [];
                var meta = response.meta || {};

                $('#search-results-info').text((meta.total_count || 0) + ' result(s) found');

                if (items.length === 0) {
                    $('#search-empty').removeClass('hidden');
                    return;
                }

                renderSearchResults(items);
                renderSearchPagination(meta);
                $('#search-table-container').removeClass('hidden');
                $('#search-pagination').removeClass('hidden');
            },
            error: function (xhr) {
                $('#search-loading').addClass('hidden');
                $('#search-spinner').addClass('hidden');
                $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg> Search');

                var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Search failed. Please try again.';
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: msg,
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                });
            }
        });
    }

    function renderSearchResults(items) {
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
                '<td class="font-mono text-sm">' + $('<span>').text(doc.document_number || '—').html() + '</td>' +
                '<td class="max-w-xs truncate">' + $('<span>').text(doc.title || '—').html() + '</td>' +
                '<td><span class="badge badge-ghost badge-sm">' + $('<span>').text(categoryLabel).html() + '</span></td>' +
                '<td>' + $('<span>').text(doc.discipline_code || '—').html() + '</td>' +
                '<td>' + $('<span>').text(doc.document_type_code || '—').html() + '</td>' +
                '<td>' + $('<span>').text(doc.origin_code || '—').html() + '</td>' +
                '<td><span class="badge ' + badgeClass + ' badge-sm">' + statusLabel + '</span></td>' +
                '<td class="text-sm text-base-content/60">' + $('<span>').text(doc.uploaded_at ? doc.uploaded_at.substring(0, 10) : '—').html() + '</td>' +
                '<td><a href="/documents/' + doc.id + '" class="btn btn-ghost btn-xs">View</a></td>' +
                '</tr>';
        });
        $('#search-results-tbody').html(rows);
    }

    function renderSearchPagination(meta) {
        var total = meta.total_count || 0;
        var perPage = meta.per_page || 10;
        var currentPg = meta.current_page || 1;
        var totalPages = meta.total_pages || 1;
        var from = ((currentPg - 1) * perPage) + 1;
        var to = Math.min(currentPg * perPage, total);

        $('#search-pagination-info').text('Showing ' + from + '–' + to + ' of ' + total + ' documents');

        var controls = '';
        controls += '<button class="join-item btn btn-sm" id="search-btn-prev" ' + (currentPg <= 1 ? 'disabled' : '') + '>«</button>';

        var startPage = Math.max(1, currentPg - 2);
        var endPage = Math.min(totalPages, startPage + 4);
        for (var p = startPage; p <= endPage; p++) {
            controls += '<button class="join-item btn btn-sm ' + (p === currentPg ? 'btn-active' : '') + '" data-page="' + p + '">' + p + '</button>';
        }

        controls += '<button class="join-item btn btn-sm" id="search-btn-next" ' + (currentPg >= totalPages ? 'disabled' : '') + '>»</button>';
        $('#search-pagination-controls').html(controls);

        $('#search-btn-prev').on('click', function () {
            if (currentPage > 1) { currentPage--; executeSearch(); }
        });
        $('#search-btn-next').on('click', function () {
            if (currentPage < totalPages) { currentPage++; executeSearch(); }
        });
        $('[data-page]').on('click', function () {
            currentPage = parseInt($(this).data('page'));
            executeSearch();
        });
    }
});
</script>
@endpush
