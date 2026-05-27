@extends('layouts.app')

@section('title', 'Master Data - Kode Referensi')
@section('breadcrumb', 'Admin / Master Data')

@section('content')
<!-- Tab Navigation -->
<div class="mb-6">
    <nav class="flex gap-1 bg-white rounded-xl p-1 shadow-sm border border-gray-200 inline-flex">
        <button onclick="switchTab('discipline')" id="tab-discipline" class="tab-btn px-4 py-2 rounded-lg text-sm font-medium bg-blue-600 text-white transition">
            Kode Disiplin
        </button>
        <button onclick="switchTab('doctype')" id="tab-doctype" class="tab-btn px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">
            Tipe Dokumen
        </button>
        <button onclick="switchTab('area')" id="tab-area" class="tab-btn px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-100 transition">
            Sistem / Area
        </button>
    </nav>
</div>

<!-- Discipline Codes Panel -->
<div id="panel-discipline" class="tab-panel">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Kode Disiplin</h2>
                <p class="text-sm text-gray-500">Kelola kode disiplin untuk klasifikasi dokumen</p>
            </div>
            <button onclick="openModal('discipline')" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">+ Tambah</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Kode</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Deskripsi</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Status</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody id="discipline-body" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Document Type Codes Panel -->
<div id="panel-doctype" class="tab-panel hidden">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Tipe Dokumen</h2>
                <p class="text-sm text-gray-500">Kelola kode tipe dokumen</p>
            </div>
            <button onclick="openModal('doctype')" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">+ Tambah</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Kode</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Deskripsi</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Status</th>
                        <th class="px-6 py-3 text-left font-medium text-gray-600">Aksi</th>
                    </tr>
                </thead>
                <tbody id="doctype-body" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- System Area Codes Panel -->
<div id="panel-area" class="tab-panel hidden">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Kode Sistem / Area</h2>
                <p class="text-sm text-gray-500">Kelola kode sistem dan area untuk dokumen teknis (Smelter Plant)</p>
            </div>
            <button onclick="openModal('area')" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">+ Tambah</button>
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
                <tbody id="area-body" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Universal Create/Edit Modal -->
<div id="master-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 id="modal-title" class="text-lg font-semibold mb-4">Tambah Kode</h3>
        <form id="master-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode</label>
                <input type="text" id="modal-code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <input type="text" id="modal-description" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
            </div>
            <div id="modal-category-group" class="hidden">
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
let currentTab = 'discipline';
let editingId = null;
let editingType = null;

const apiMap = {
    discipline: {
        list: '{{ route("master.discipline-codes.index") }}',
        store: '{{ route("master.discipline-codes.store") }}',
        update: '/admin/master/discipline-codes/',
        destroy: '/admin/master/discipline-codes/',
        toggle: '/admin/master/discipline-codes/',
    },
    doctype: {
        list: '{{ route("master.document-type-codes.index") }}',
        store: '{{ route("master.document-type-codes.store") }}',
        update: '/admin/master/document-type-codes/',
        destroy: '/admin/master/document-type-codes/',
        toggle: '/admin/master/document-type-codes/',
    },
    area: {
        list: '{{ route("master.system-area-codes.index") }}',
        store: '{{ route("master.system-area-codes.store") }}',
        update: '/admin/master/system-area-codes/',
        destroy: '/admin/master/system-area-codes/',
        toggle: '/admin/master/system-area-codes/',
    }
};

$(document).ready(function() {
    loadData('discipline');
    loadData('doctype');
    loadData('area');
});

function switchTab(tab) {
    currentTab = tab;
    $('.tab-panel').addClass('hidden');
    $(`#panel-${tab}`).removeClass('hidden');
    $('.tab-btn').removeClass('bg-blue-600 text-white').addClass('text-gray-600 hover:bg-gray-100');
    $(`#tab-${tab}`).addClass('bg-blue-600 text-white').removeClass('text-gray-600 hover:bg-gray-100');
}

function loadData(type) {
    $.get(apiMap[type].list + '?all=1', function(data) {
        let html = '';
        data.forEach(item => {
            const statusBadge = item.is_active
                ? '<span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs">Aktif</span>'
                : '<span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs">Nonaktif</span>';
            const categoryCol = type === 'area' ? `<td class="px-6 py-3 text-gray-500">${item.category || '-'}</td>` : '';

            html += `<tr class="hover:bg-gray-50">
                <td class="px-6 py-3 font-mono font-medium">${item.code}</td>
                <td class="px-6 py-3">${item.description}</td>
                ${categoryCol}
                <td class="px-6 py-3">${statusBadge}</td>
                <td class="px-6 py-3">
                    <div class="flex items-center gap-2">
                        <button onclick="editItem('${type}', ${item.id}, '${item.code}', '${escapeHtml(item.description)}', '${item.category || ''}')" class="text-blue-600 hover:text-blue-800 text-xs">Edit</button>
                        <button onclick="toggleItem('${type}', ${item.id})" class="text-yellow-600 hover:text-yellow-800 text-xs">${item.is_active ? 'Nonaktifkan' : 'Aktifkan'}</button>
                        <button onclick="deleteItem('${type}', ${item.id}, '${item.code}')" class="text-red-600 hover:text-red-800 text-xs">Hapus</button>
                    </div>
                </td>
            </tr>`;
        });
        $(`#${type}-body`).html(html || `<tr><td colspan="${type === 'area' ? 5 : 4}" class="px-6 py-8 text-center text-gray-500">Belum ada data.</td></tr>`);
    });
}

function escapeHtml(str) {
    return str.replace(/'/g, "\\'").replace(/"/g, '&quot;');
}

function openModal(type, id = null, code = '', description = '', category = '') {
    editingType = type;
    editingId = id;
    $('#modal-title').text(id ? 'Edit Kode' : 'Tambah Kode');
    $('#modal-code').val(code);
    $('#modal-description').val(description);
    $('#modal-category').val(category);

    if (type === 'area') {
        $('#modal-category-group').removeClass('hidden');
    } else {
        $('#modal-category-group').addClass('hidden');
    }

    $('#master-modal').removeClass('hidden');
}

function closeModal() {
    $('#master-modal').addClass('hidden');
    editingId = null;
    editingType = null;
    $('#master-form')[0].reset();
}

window.editItem = function(type, id, code, description, category) {
    openModal(type, id, code, description, category);
};

window.toggleItem = function(type, id) {
    $.ajax({
        url: apiMap[type].toggle + id + '/toggle',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function() {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status berhasil diubah.', showConfirmButton: false, timer: 3000 });
            loadData(type);
        },
        error: function(xhr) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal mengubah status.', showConfirmButton: false, timer: 5000 });
        }
    });
};

window.deleteItem = function(type, id, code) {
    Swal.fire({
        title: `Hapus kode "${code}"?`,
        text: 'Data yang dihapus tidak dapat dikembalikan. Pastikan kode ini tidak digunakan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            $.ajax({
                url: apiMap[type].destroy + id,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function() {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Kode berhasil dihapus.', showConfirmButton: false, timer: 3000 });
                    loadData(type);
                },
                error: function(xhr) {
                    Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal menghapus kode.', showConfirmButton: false, timer: 5000 });
                }
            });
        }
    });
};

$('#master-form').on('submit', function(e) {
    e.preventDefault();

    const data = {
        code: $('#modal-code').val(),
        description: $('#modal-description').val(),
    };

    if (editingType === 'area') {
        data.category = $('#modal-category').val();
    }

    let url, method;
    if (editingId) {
        url = apiMap[editingType].update + editingId;
        method = 'PUT';
    } else {
        url = apiMap[editingType].store;
        method = 'POST';
    }

    $.ajax({
        url: url,
        method: method,
        data: JSON.stringify(data),
        contentType: 'application/json',
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function() {
            closeModal();
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Data berhasil disimpan.', showConfirmButton: false, timer: 3000 });
            loadData(editingType || currentTab);
        },
        error: function(xhr) {
            const msg = xhr.responseJSON?.error || xhr.responseJSON?.message || 'Gagal menyimpan data.';
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 5000 });
        }
    });
});
</script>
@endpush
