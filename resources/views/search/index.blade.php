@extends('layouts.app')

@section('title', 'Pencarian Dokumen')
@section('breadcrumb', 'Pencarian')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Pencarian Dokumen</h2>
    </div>

    <!-- Search Filters -->
    <div class="px-6 py-4 border-b border-gray-200 grid grid-cols-2 md:grid-cols-4 gap-3">
        <input type="text" id="search-input" class="border border-gray-300 rounded-lg px-3 py-2 text-sm col-span-2" placeholder="Cari dokumen...">
        <select id="search-discipline" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">Semua Disiplin</option>
        </select>
        <select id="search-status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
        </select>
        <input type="date" id="search-date-from" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <input type="date" id="search-date-to" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <select id="search-per-page" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
    </div>

    <!-- Results -->
    <div id="search-loading" class="hidden px-6 py-4 text-center text-sm text-gray-500">Mencari...</div>
    <div id="search-results" class="divide-y divide-gray-100"></div>
    <div id="search-empty" class="hidden px-6 py-12 text-center text-gray-500">Tidak ada dokumen ditemukan untuk kriteria pencarian ini.</div>

    <!-- Pagination -->
    <div id="search-pagination" class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <span id="search-pagination-info" class="text-sm text-gray-600"></span>
        <div id="search-pagination-buttons" class="flex gap-2"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let searchTimer = null;
let searchPage = 1;

$(document).ready(function() {
    // Load discipline codes from master data
    $.get('/admin/master/discipline-codes', function(data) {
        data.forEach(item => {
            $('#search-discipline').append(`<option value="${item.code}">${item.code} - ${item.description}</option>`);
        });
    });

    // 1-second debounce on search input
    $('#search-input').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => doSearch(1), 1000);
    });

    $('#search-discipline, #search-status, #search-date-from, #search-date-to, #search-per-page').on('change', () => doSearch(1));
});

function doSearch(page) {
    searchPage = page;
    const loadTimer = setTimeout(() => $('#search-loading').removeClass('hidden'), 200);
    $('#search-results').html('');
    $('#search-empty').addClass('hidden');

    $.ajax({
        url: '{{ route("search") }}',
        data: {
            discipline_code: $('#search-discipline').val(),
            status: $('#search-status').val(),
            date_from: $('#search-date-from').val(),
            date_to: $('#search-date-to').val(),
            per_page: $('#search-per-page').val(),
            page: searchPage
        },
        success: function(response) {
            clearTimeout(loadTimer);
            setTimeout(() => $('#search-loading').addClass('hidden'), 500);

            if (response.data && response.data.length > 0) {
                let html = '';
                response.data.forEach(doc => {
                    html += `<div class="px-6 py-3 flex items-center justify-between hover:bg-gray-50">
                        <div>
                            <p class="font-mono text-xs text-gray-900">${doc.document_number}</p>
                            <p class="text-sm">${doc.title}</p>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs ${doc.status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'}">${doc.status}</span>
                    </div>`;
                });
                $('#search-results').html(html);
                $('#search-pagination-info').text(`Halaman ${response.meta.current_page} dari ${response.meta.total_pages} (${response.meta.total_count} hasil)`);

                let btns = '';
                if (response.meta.current_page > 1) btns += `<button onclick="doSearch(${response.meta.current_page-1})" class="px-3 py-1 border rounded text-sm">Prev</button>`;
                if (response.meta.current_page < response.meta.total_pages) btns += `<button onclick="doSearch(${response.meta.current_page+1})" class="px-3 py-1 border rounded text-sm">Next</button>`;
                $('#search-pagination-buttons').html(btns);
            } else {
                $('#search-empty').removeClass('hidden');
                $('#search-pagination-info').text('');
                $('#search-pagination-buttons').html('');
            }
        },
        error: function() {
            clearTimeout(loadTimer);
            $('#search-loading').addClass('hidden');
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Pencarian gagal.', showConfirmButton: false, timer: 5000 });
        }
    });
}
</script>
@endpush
