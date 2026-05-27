@extends('layouts.app')

@section('title', 'Sistem & Area Operasional')
@section('breadcrumb', 'Admin / Master Data / Sistem & Area')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Sistem & Area Operasional</h2>
            <p class="text-sm text-gray-500">Kelola kode sistem/area untuk dokumen teknis (Smelter Plant, Auxiliaries, dll.)</p>
        </div>
        <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">+ Tambah Kode Area</button>
    </div>

    <!-- Filter by category -->
    <div class="px-6 py-3 border-b border-gray-100 flex items-center gap-3">
        <span class="text-sm text-gray-600">Filter:</span>
        <select id="filter-category" class="text-sm border border-gray-300 rounded-lg px-3 py-1.5">
            <option value="">Semua Kategori</option>
            <option value="Main Plant">Main Plant</option>
            <option value="Auxiliaries">Auxiliaries</option>
            <option value="General">General</option>
        </select>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left font-medium text-gray-600">Kode</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-600">Deskripsi</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-600">Kategori</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-6 py-3 text-left font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody id="data-body" class="divide-y divide-gray-100"></tbody>
        </table>
    </div>
    <div id="empty-state" class="hidden px-6 py-12 text-center text-gray-500">Belum ada data sistem/area.</div>
</div>

<!-- Modal -->
<div id="crud-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 id="modal-title" class="text-lg font-semibold mb-4">Tambah Kode Sistem/Area</h3>
        <form id="crud-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode (4 digit angka)</label>
                <input type="text" id="modal-code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required maxlength="4" placeholder="e.g. 4400">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="text" id="modal-description" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required placeholder="e.g. Electric Furnace">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select id="modal-category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Main Plant">Main Plant</option>
                    <option value="Auxiliaries">Auxiliaries</option>
                    <option value="General">General</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editingId = null;
let allData = [];
const baseUrl = '/admin/master/system-area-codes';

$(document).ready(function() { loadData(); });

$('#filter-category').on('change', function() { renderTable(); });

function loadData() {
    $.get(baseUrl + '?all=1', function(data) {
        allData = data;
        renderTable();
    });
}

function renderTable() {
    const filter = $('#filter-category').val();
    const filtered = filter ? allData.filter(i => i.category === filter) : allData;

    if (!filtered.length) { $('#empty-state').removeClass('hidden'); $('#data-body').html(''); return; }
    $('#empty-state').addClass('hidden');

    let html = '';
    filtered.forEach(item => {
        const badge = item.is_active
            ? '<span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs">Aktif</span>'
            : '<span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">Nonaktif</span>';
        const catBadge = item.category
            ? `<span class="px-2 py-0.5 bg-blue-50 text-blue-700 rounded text-xs">${item.category}</span>`
            : '<span class="text-gray-400 text-xs">-</span>';
        html += `<tr class="hover:bg-gray-50">
            <td class="px-6 py-3 font-mono font-medium">${item.code}</td>
            <td class="px-6 py-3">${item.description}</td>
            <td class="px-6 py-3">${catBadge}</td>
            <td class="px-6 py-3">${badge}</td>
            <td class="px-6 py-3">
                <div class="flex items-center gap-3">
                    <button onclick="editItem(${item.id}, '${item.code}', '${item.description.replace(/'/g, "\\'")}', '${item.category || ''}')" class="text-blue-600 hover:text-blue-800 text-xs font-medium">Edit</button>
                    <button onclick="toggleItem(${item.id})" class="text-yellow-600 hover:text-yellow-800 text-xs font-medium">${item.is_active ? 'Nonaktifkan' : 'Aktifkan'}</button>
                    <button onclick="deleteItem(${item.id}, '${item.code}')" class="text-red-600 hover:text-red-800 text-xs font-medium">Hapus</button>
                </div>
            </td>
        </tr>`;
    });
    $('#data-body').html(html);
}

function openModal(id = null, code = '', description = '', category = '') {
    editingId = id;
    $('#modal-title').text(id ? 'Edit Kode Sistem/Area' : 'Tambah Kode Sistem/Area');
    $('#modal-code').val(code);
    $('#modal-description').val(description);
    $('#modal-category').val(category);
    $('#crud-modal').removeClass('hidden');
}
function closeModal() { $('#crud-modal').addClass('hidden'); editingId = null; $('#crud-form')[0].reset(); }

window.editItem = function(id, code, desc, cat) { openModal(id, code, desc, cat); };

window.toggleItem = function(id) {
    $.post(baseUrl + '/' + id + '/toggle', { _token: $('meta[name="csrf-token"]').attr('content') }, function() {
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status diubah.', showConfirmButton: false, timer: 3000 });
        loadData();
    }).fail(xhr => Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal.', showConfirmButton: false, timer: 5000 }));
};

window.deleteItem = function(id, code) {
    Swal.fire({ title: `Hapus kode "${code}"?`, text: 'Pastikan kode ini tidak digunakan oleh dokumen.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Hapus', cancelButtonText: 'Batal' })
    .then(r => { if (r.isConfirmed) {
        $.ajax({ url: baseUrl + '/' + id, method: 'DELETE', headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: () => { Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Berhasil dihapus.', showConfirmButton: false, timer: 3000 }); loadData(); },
            error: xhr => Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal menghapus.', showConfirmButton: false, timer: 5000 })
        });
    }});
};

$('#crud-form').on('submit', function(e) {
    e.preventDefault();
    const data = { code: $('#modal-code').val(), description: $('#modal-description').val(), category: $('#modal-category').val() };
    const url = editingId ? baseUrl + '/' + editingId : baseUrl;
    const method = editingId ? 'PUT' : 'POST';
    $.ajax({ url, method, data: JSON.stringify(data), contentType: 'application/json', headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: () => { closeModal(); Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Data disimpan.', showConfirmButton: false, timer: 3000 }); loadData(); },
        error: xhr => Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal menyimpan.', showConfirmButton: false, timer: 5000 })
    });
});
</script>
@endpush
