@extends('layouts.app')

@section('title', 'Daftar Dokumen')
@section('breadcrumb', 'Dokumen / Daftar')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <!-- Toolbar -->
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <select id="filter-status" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
            </select>
            <select id="filter-discipline" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Disiplin</option>
            </select>
            <select id="filter-per-page" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
                <option value="10">10 per halaman</option>
                <option value="25">25 per halaman</option>
                <option value="50">50 per halaman</option>
                <option value="100">100 per halaman</option>
            </select>
        </div>
        @canAction('upload')
        <a href="{{ route('documents.upload.form') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
            + Upload Dokumen
        </a>
        @endCanAction
    </div>

    <!-- Loading indicator -->
    <div id="loading-indicator" class="hidden px-6 py-4 text-center text-gray-500">
        <svg class="animate-spin h-6 w-6 mx-auto text-blue-600" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
        <p class="mt-2 text-sm">Memuat data...</p>
    </div>

    <!-- Document table -->
    <div id="documents-table" class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="px-6 py-3 font-medium text-gray-600">No. Dokumen</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Judul</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Disiplin</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Tipe</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Origin</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Status</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Tanggal Upload</th>
                    <th class="px-6 py-3 font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody id="documents-body" class="divide-y divide-gray-100">
            </tbody>
        </table>
    </div>

    <!-- Empty state -->
    <div id="empty-state" class="hidden px-6 py-12 text-center">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>
        <p class="mt-4 text-gray-500">Tidak ada dokumen ditemukan.</p>
    </div>

    <!-- Pagination -->
    <div id="pagination-controls" class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <div id="pagination-info" class="text-sm text-gray-600"></div>
        <div id="pagination-buttons" class="flex items-center gap-2"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let perPage = 10;

    // Load discipline codes from master data
    $.get('/admin/master/discipline-codes', function(data) {
        data.forEach(item => {
            $('#filter-discipline').append(`<option value="${item.code}">${item.code}</option>`);
        });
    });

    function loadDocuments(page) {
        currentPage = page || 1;
        perPage = $('#filter-per-page').val();
        const status = $('#filter-status').val();
        const discipline = $('#filter-discipline').val();

        // Show loading within 200ms
        const loadTimer = setTimeout(() => $('#loading-indicator').removeClass('hidden'), 200);
        $('#documents-body').html('');
        $('#empty-state').addClass('hidden');

        $.ajax({
            url: '{{ route("documents.index") }}',
            data: { page: currentPage, per_page: perPage, status: status, discipline_code: discipline },
            dataType: 'json',
            success: function(response) {
                clearTimeout(loadTimer);
                setTimeout(() => $('#loading-indicator').addClass('hidden'), 500);

                if (response.data && response.data.length > 0) {
                    renderDocuments(response.data);
                    renderPagination(response.meta);
                    $('#empty-state').addClass('hidden');
                } else {
                    $('#empty-state').removeClass('hidden');
                    $('#pagination-info').text('');
                    $('#pagination-buttons').html('');
                }
            },
            error: function() {
                clearTimeout(loadTimer);
                $('#loading-indicator').addClass('hidden');
                Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Gagal memuat data dokumen.', showConfirmButton: false, timer: 5000 });
            }
        });
    }

    function renderDocuments(docs) {
        let html = '';
        docs.forEach(doc => {
            const statusBadge = doc.status === 'approved'
                ? '<span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Approved</span>'
                : '<span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pending</span>';
            html += `<tr class="hover:bg-gray-50">
                <td class="px-6 py-3 font-mono text-xs">${doc.document_number}</td>
                <td class="px-6 py-3">${doc.title}</td>
                <td class="px-6 py-3">${doc.discipline_code}</td>
                <td class="px-6 py-3">${doc.document_type_code}</td>
                <td class="px-6 py-3">${doc.origin_code}</td>
                <td class="px-6 py-3">${statusBadge}</td>
                <td class="px-6 py-3 text-gray-500">${new Date(doc.uploaded_at).toLocaleDateString('id-ID')}</td>
                <td class="px-6 py-3">
                    <div class="flex items-center gap-2">
                        <a href="/documents/${doc.id}/download" class="text-blue-600 hover:text-blue-800 text-xs">Download</a>
                        <button onclick="deleteDocument(${doc.id})" class="text-red-600 hover:text-red-800 text-xs">Hapus</button>
                    </div>
                </td>
            </tr>`;
        });
        $('#documents-body').html(html);
    }

    function renderPagination(meta) {
        $('#pagination-info').text(`Halaman ${meta.current_page} dari ${meta.last_page} (${meta.total} dokumen)`);
        let btns = '';
        if (meta.current_page > 1) btns += `<button onclick="loadPage(${meta.current_page - 1})" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">Prev</button>`;
        if (meta.current_page < meta.last_page) btns += `<button onclick="loadPage(${meta.current_page + 1})" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">Next</button>`;
        $('#pagination-buttons').html(btns);
    }

    window.loadPage = function(page) { loadDocuments(page); };
    window.deleteDocument = function(id) {
        Swal.fire({
            title: 'Hapus Dokumen?',
            text: 'Dokumen yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/documents/${id}`,
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function() {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Dokumen berhasil dihapus.', showConfirmButton: false, timer: 3000 });
                        loadDocuments(currentPage);
                    },
                    error: function() {
                        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Gagal menghapus dokumen.', showConfirmButton: false, timer: 5000 });
                    }
                });
            }
        });
    };

    $('#filter-status, #filter-discipline').on('change', () => loadDocuments(1));
    $('#filter-per-page').on('change', () => loadDocuments(1));

    loadDocuments(1);
});
</script>
@endpush
