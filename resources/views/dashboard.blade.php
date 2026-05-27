@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumbs')<li class="text-base-content/60">Dashboard</li>@endsection

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    {{-- ── Hero header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-base-content tracking-tight">
                Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }},
                <span class="text-primary">{{ Str::words(auth()->user()->name, 1, '') }}</span> 👋
            </h1>
            <p class="text-sm text-base-content/50 mt-1">Here's what's happening with your documents today.</p>
        </div>
        @canAction('upload', null)
        <a href="{{ route('documents.create') }}"
           class="btn btn-primary btn-sm gap-2 shadow-sm shadow-primary/30 hover:shadow-md hover:shadow-primary/40 transition-shadow">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            Upload Document
        </a>
        @endCanAction
    </div>

    {{-- ── Stat cards ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

        {{-- Total --}}
        <div class="card bg-base-100 shadow-sm stat-card-primary card-hover">
            <div class="card-body p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-base-content/50 uppercase tracking-wide">Total Documents</p>
                        <p class="text-3xl font-bold text-base-content mt-1.5" id="stat-total">
                            <span class="loading loading-dots loading-xs text-primary"></span>
                        </p>
                        <p class="text-xs text-base-content/40 mt-1">All time</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pending --}}
        <div class="card bg-base-100 shadow-sm stat-card-warning card-hover">
            <div class="card-body p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-base-content/50 uppercase tracking-wide">Pending Review</p>
                        <p class="text-3xl font-bold text-base-content mt-1.5" id="stat-pending">
                            <span class="loading loading-dots loading-xs text-warning"></span>
                        </p>
                        <p class="text-xs text-base-content/40 mt-1">Awaiting approval</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Approved --}}
        <div class="card bg-base-100 shadow-sm stat-card-success card-hover">
            <div class="card-body p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-base-content/50 uppercase tracking-wide">Approved</p>
                        <p class="text-3xl font-bold text-base-content mt-1.5" id="stat-approved">
                            <span class="loading loading-dots loading-xs text-success"></span>
                        </p>
                        <p class="text-xs text-base-content/40 mt-1">Verified &amp; published</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- This month --}}
        <div class="card bg-base-100 shadow-sm stat-card-info card-hover">
            <div class="card-body p-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-base-content/50 uppercase tracking-wide">This Month</p>
                        <p class="text-3xl font-bold text-base-content mt-1.5" id="stat-month">
                            <span class="loading loading-dots loading-xs text-info"></span>
                        </p>
                        <p class="text-xs text-base-content/40 mt-1">{{ now()->format('F Y') }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-info/10 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-info" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Recent documents ── --}}
    <div class="card bg-base-100 shadow-sm">
        <div class="card-body p-0">

            {{-- Card header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-base-200">
                <div>
                    <h2 class="font-semibold text-base-content text-sm">Recent Documents</h2>
                    <p class="text-xs text-base-content/40 mt-0.5">Latest uploads across all subsidiaries</p>
                </div>
                <a href="{{ route('documents.index') }}" class="btn btn-ghost btn-xs gap-1 text-primary">
                    View all
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            {{-- Loading --}}
            <div id="recent-docs-loading" class="flex flex-col items-center justify-center py-16 gap-3">
                <span class="loading loading-spinner loading-md text-primary"></span>
                <p class="text-xs text-base-content/40">Loading documents…</p>
            </div>

            {{-- Table --}}
            <div id="recent-docs-container" class="hidden overflow-x-auto">
                <table class="table table-sm w-full">
                    <thead>
                        <tr class="text-xs text-base-content/40 uppercase tracking-wide border-b border-base-200">
                            <th class="font-medium py-3 px-6">Document</th>
                            <th class="font-medium py-3">Category</th>
                            <th class="font-medium py-3">Status</th>
                            <th class="font-medium py-3">Uploaded</th>
                            <th class="py-3"></th>
                        </tr>
                    </thead>
                    <tbody id="recent-docs-tbody" class="divide-y divide-base-200"></tbody>
                </table>
            </div>

            {{-- Empty --}}
            <div id="recent-docs-empty" class="hidden flex flex-col items-center justify-center py-16 gap-3">
                <div class="w-14 h-14 rounded-2xl bg-base-200 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-base-content/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="text-center">
                    <p class="text-sm font-medium text-base-content/60">No documents yet</p>
                    <p class="text-xs text-base-content/40 mt-1">Upload your first document to get started</p>
                </div>
                @canAction('upload', null)
                <a href="{{ route('documents.create') }}" class="btn btn-primary btn-sm mt-1">Upload Document</a>
                @endCanAction
            </div>

        </div>
    </div>

    {{-- ── Quick actions ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @canAction('upload', null)
        <a href="{{ route('documents.create') }}" class="card bg-gradient-to-br from-primary to-secondary text-primary-content shadow-sm hover:shadow-lg hover:shadow-primary/20 transition-all duration-200 card-hover">
            <div class="card-body p-5 flex-row items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm">Upload Document</p>
                    <p class="text-xs opacity-70 mt-0.5">Add a new document</p>
                </div>
            </div>
        </a>
        @endCanAction

        <a href="{{ route('search.index') }}" class="card bg-base-100 shadow-sm hover:shadow-md transition-all duration-200 card-hover border border-base-200">
            <div class="card-body p-5 flex-row items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm text-base-content">Search Documents</p>
                    <p class="text-xs text-base-content/40 mt-0.5">Find by code or title</p>
                </div>
            </div>
        </a>

        @canAction('approve', null)
        <a href="{{ route('approvals.index') }}" class="card bg-base-100 shadow-sm hover:shadow-md transition-all duration-200 card-hover border border-base-200">
            <div class="card-body p-5 flex-row items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm text-base-content">Review Queue</p>
                    <p class="text-xs text-base-content/40 mt-0.5">Pending approvals</p>
                </div>
            </div>
        </a>
        @endCanAction
    </div>

</div>
@endsection

@push('scripts')
<script>
$(function () {
    $.ajax({
        url: '{{ route('documents.index') }}',
        method: 'GET',
        data: { per_page: 6, page: 1 },
        success: function (res) {
            if (!res.success) { showEmpty(); return; }
            var items = res.data, meta = res.meta;

            // Stats
            $('#stat-total').text(meta.total || 0);
            var pending = 0, approved = 0, thisMonth = 0;
            var now = new Date(), m = now.getMonth(), y = now.getFullYear();
            items.forEach(function (d) {
                if (d.status === 'pending')  pending++;
                if (d.status === 'approved') approved++;
                if (d.uploaded_at) {
                    var dt = new Date(d.uploaded_at);
                    if (dt.getMonth() === m && dt.getFullYear() === y) thisMonth++;
                }
            });
            $('#stat-pending').text(pending);
            $('#stat-approved').text(approved);
            $('#stat-month').text(thisMonth);

            $('#recent-docs-loading').addClass('hidden');
            if (!items.length) { showEmpty(); return; }

            var rows = '';
            items.forEach(function (d) {
                var badge = d.status === 'approved' ? 'badge-success' : (d.status === 'pending' ? 'badge-warning' : 'badge-error');
                var label = d.status ? d.status.charAt(0).toUpperCase() + d.status.slice(1) : '—';
                var cat   = d.document_category ? d.document_category.charAt(0).toUpperCase() + d.document_category.slice(1) : '—';
                rows += '<tr class="hover:bg-base-200/50 transition-colors">' +
                    '<td class="px-6 py-3">' +
                        '<div>' +
                            '<p class="font-mono text-xs font-semibold text-primary">' + $('<s>').text(d.document_number || '—').html() + '</p>' +
                            '<p class="text-xs text-base-content/60 mt-0.5 truncate max-w-[200px]">' + $('<s>').text(d.title || '—').html() + '</p>' +
                        '</div>' +
                    '</td>' +
                    '<td class="py-3"><span class="badge badge-ghost badge-sm text-xs">' + cat + '</span></td>' +
                    '<td class="py-3"><span class="badge ' + badge + ' badge-sm text-xs badge-pill">' + label + '</span></td>' +
                    '<td class="py-3 text-xs text-base-content/40">' + (d.uploaded_at ? d.uploaded_at.substring(0,10) : '—') + '</td>' +
                    '<td class="py-3 pr-4"><a href="/documents/' + d.id + '" class="btn btn-ghost btn-xs text-primary gap-1">View <svg xmlns=\'http://www.w3.org/2000/svg\' class=\'h-3 w-3\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\' stroke-width=\'2\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'M9 5l7 7-7 7\'/></svg></a></td>' +
                    '</tr>';
            });
            $('#recent-docs-tbody').html(rows);
            $('#recent-docs-container').removeClass('hidden');
        },
        error: function () { showEmpty(); }
    });

    function showEmpty() {
        $('#recent-docs-loading').addClass('hidden');
        $('#stat-total, #stat-pending, #stat-approved, #stat-month').text('0');
        $('#recent-docs-empty').removeClass('hidden');
    }
});
</script>
@endpush
