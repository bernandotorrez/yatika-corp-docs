@extends('layouts.app')

@section('title', 'Audit Log')
@section('breadcrumb', 'Admin / Audit Log')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Audit Log</h2>
        <p class="text-sm text-gray-500">Riwayat semua aktivitas pada sistem (siapa, apa, kapan)</p>
    </div>

    <!-- Filters -->
    <div class="px-6 py-4 border-b border-gray-100 grid grid-cols-2 md:grid-cols-5 gap-3">
        <select id="filter-action" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua Aksi</option>
            <option value="create">Create</option>
            <option value="update">Update</option>
            <option value="delete">Delete</option>
            <option value="approve">Approve</option>
            <option value="reject">Reject</option>
            <option value="login">Login</option>
            <option value="logout">Logout</option>
            <option value="toggle">Toggle</option>
            <option value="deactivate">Deactivate</option>
        </select>
        <select id="filter-entity" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua Entitas</option>
            <option value="Document">Document</option>
            <option value="Company">Company</option>
            <option value="Role">Role</option>
            <option value="User">User</option>
            <option value="DisciplineCode">Kode Disiplin</option>
            <option value="DocumentTypeCode">Tipe Dokumen</option>
            <option value="SystemAreaCode">Sistem/Area</option>
        </select>
        <select id="filter-user" class="text-sm border border-gray-300 rounded-lg px-3 py-2">
            <option value="">Semua User</option>
        </select>
        <input type="date" id="filter-date-from" class="text-sm border border-gray-300 rounded-lg px-3 py-2" placeholder="Dari tanggal">
        <input type="date" id="filter-date-to" class="text-sm border border-gray-300 rounded-lg px-3 py-2" placeholder="Sampai tanggal">
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600 w-40">Waktu</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600 w-32">User</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600 w-24">Aksi</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600 w-28">Entitas</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Deskripsi</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600 w-28">IP Address</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600 w-16">Detail</th>
                </tr>
            </thead>
            <tbody id="log-body" class="divide-y divide-gray-100"></tbody>
        </table>
    </div>

    <div id="empty-state" class="hidden px-6 py-12 text-center text-gray-500">
        Tidak ada log aktivitas ditemukan.
    </div>

    <!-- Pagination -->
    <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
        <span id="pagination-info" class="text-sm text-gray-600"></span>
        <div id="pagination-buttons" class="flex gap-2"></div>
    </div>
</div>

<!-- Detail Modal -->
<div id="detail-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-lg max-h-[80vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Detail Audit Log</h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
        </div>
        <div id="detail-content" class="space-y-3 text-sm"></div>
        <div class="mt-6 flex justify-end">
            <button onclick="closeDetailModal()" class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;

$(document).ready(function() {
    loadUsers();
    loadLogs(1);

    $('#filter-action, #filter-entity, #filter-user, #filter-date-from, #filter-date-to').on('change', function() {
        loadLogs(1);
    });
});

function loadUsers() {
    $.get('{{ route("admin.audit-logs.users") }}', function(data) {
        data.forEach(u => {
            $('#filter-user').append(`<option value="${u.id}">${u.name} (${u.email})</option>`);
        });
    });
}

function loadLogs(page) {
    currentPage = page;
    const params = {
        page: page,
        per_page: 25,
        action: $('#filter-action').val(),
        entity_type: $('#filter-entity').val(),
        user_id: $('#filter-user').val(),
        date_from: $('#filter-date-from').val(),
        date_to: $('#filter-date-to').val(),
    };

    // Remove empty params
    Object.keys(params).forEach(k => { if (!params[k]) delete params[k]; });

    $.get('{{ route("admin.audit-logs.data") }}', params, function(response) {
        if (!response.data.length) {
            $('#empty-state').removeClass('hidden');
            $('#log-body').html('');
            $('#pagination-info').text('');
            $('#pagination-buttons').html('');
            return;
        }

        $('#empty-state').addClass('hidden');
        let html = '';
        response.data.forEach(log => {
            const actionBadge = getActionBadge(log.action);
            const time = new Date(log.created_at).toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });

            html += `<tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-500 text-xs">${time}</td>
                <td class="px-4 py-3 font-medium">${log.user_name}</td>
                <td class="px-4 py-3">${actionBadge}</td>
                <td class="px-4 py-3 text-gray-600">${log.entity_type}</td>
                <td class="px-4 py-3 text-gray-700">${log.description}</td>
                <td class="px-4 py-3 text-gray-400 text-xs font-mono">${log.ip_address || '-'}</td>
                <td class="px-4 py-3">
                    <button onclick='showDetail(${JSON.stringify(log)})' class="text-blue-600 hover:text-blue-800 text-xs">Lihat</button>
                </td>
            </tr>`;
        });
        $('#log-body').html(html);

        // Pagination
        const meta = response.meta;
        $('#pagination-info').text(`Halaman ${meta.current_page} dari ${meta.total_pages} (${meta.total_count} log)`);
        let btns = '';
        if (meta.current_page > 1) btns += `<button onclick="loadLogs(${meta.current_page - 1})" class="px-3 py-1 border rounded text-xs hover:bg-gray-100">Prev</button>`;
        if (meta.current_page < meta.total_pages) btns += `<button onclick="loadLogs(${meta.current_page + 1})" class="px-3 py-1 border rounded text-xs hover:bg-gray-100">Next</button>`;
        $('#pagination-buttons').html(btns);
    });
}

function getActionBadge(action) {
    const colors = {
        create: 'bg-green-100 text-green-700',
        update: 'bg-blue-100 text-blue-700',
        delete: 'bg-red-100 text-red-700',
        approve: 'bg-emerald-100 text-emerald-700',
        reject: 'bg-orange-100 text-orange-700',
        login: 'bg-purple-100 text-purple-700',
        logout: 'bg-gray-100 text-gray-700',
        toggle: 'bg-yellow-100 text-yellow-700',
        deactivate: 'bg-red-100 text-red-600',
    };
    const cls = colors[action] || 'bg-gray-100 text-gray-700';
    return `<span class="px-2 py-0.5 rounded-full text-xs font-medium ${cls}">${action}</span>`;
}

window.showDetail = function(log) {
    let html = `
        <div class="grid grid-cols-2 gap-2">
            <div><span class="text-gray-500">ID:</span> <span class="font-mono">#${log.id}</span></div>
            <div><span class="text-gray-500">Waktu:</span> ${new Date(log.created_at).toLocaleString('id-ID')}</div>
            <div><span class="text-gray-500">User:</span> <span class="font-medium">${log.user_name}</span></div>
            <div><span class="text-gray-500">Aksi:</span> ${getActionBadge(log.action)}</div>
            <div><span class="text-gray-500">Entitas:</span> ${log.entity_type}</div>
            <div><span class="text-gray-500">Entity ID:</span> ${log.entity_id || '-'}</div>
            <div class="col-span-2"><span class="text-gray-500">IP:</span> <span class="font-mono text-xs">${log.ip_address || '-'}</span></div>
            <div class="col-span-2"><span class="text-gray-500">Deskripsi:</span> ${log.description}</div>
        </div>`;

    if (log.old_values) {
        html += `<div class="mt-4">
            <p class="text-xs font-medium text-gray-500 mb-1">Nilai Sebelum (Old Values):</p>
            <pre class="bg-red-50 border border-red-200 rounded p-3 text-xs overflow-x-auto">${JSON.stringify(log.old_values, null, 2)}</pre>
        </div>`;
    }

    if (log.new_values) {
        html += `<div class="mt-3">
            <p class="text-xs font-medium text-gray-500 mb-1">Nilai Sesudah (New Values):</p>
            <pre class="bg-green-50 border border-green-200 rounded p-3 text-xs overflow-x-auto">${JSON.stringify(log.new_values, null, 2)}</pre>
        </div>`;
    }

    if (log.user_agent) {
        html += `<div class="mt-3">
            <p class="text-xs text-gray-400">User Agent: ${log.user_agent}</p>
        </div>`;
    }

    $('#detail-content').html(html);
    $('#detail-modal').removeClass('hidden');
};

window.closeDetailModal = function() { $('#detail-modal').addClass('hidden'); };
</script>
@endpush
