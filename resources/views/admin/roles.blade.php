@extends('layouts.app')

@section('title', 'Manajemen Role')
@section('breadcrumb', 'Admin / Role')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Manajemen Role</h2>
        <button onclick="showCreateRoleModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">+ Tambah Role</button>
    </div>

    <div id="roles-list" class="divide-y divide-gray-100"></div>
</div>

<!-- Create/Edit Role Modal -->
<div id="role-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-lg">
        <h3 id="role-modal-title" class="text-lg font-semibold mb-4">Tambah Role</h3>
        <form id="role-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Role</label>
                <input type="text" name="name" id="role-name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Permissions (Aksi)</label>
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['upload','view','download','approve','delete'] as $action)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="actions[]" value="{{ $action }}" class="rounded border-gray-300">
                        {{ ucfirst($action) }}
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Origin Codes (comma-separated, or * for all)</label>
                <input type="text" name="origin_codes" id="role-origins" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="YTKC, NSTT or *">
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeRoleModal()" class="px-4 py-2 text-sm text-gray-600">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editingRoleId = null;

$(document).ready(function() { loadRoles(); });

function loadRoles() {
    $.get('{{ route("roles.index") }}', function(data) {
        let html = '';
        data.forEach(role => {
            const systemBadge = role.is_system ? '<span class="ml-2 px-2 py-0.5 bg-purple-100 text-purple-700 rounded text-xs">System</span>' : '';
            html += `<div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                <div>
                    <p class="text-sm font-medium text-gray-900">${role.name}${systemBadge}</p>
                    <p class="text-xs text-gray-500">${JSON.stringify(role.permissions)}</p>
                </div>
                <div class="flex gap-2">
                    <button onclick="editRole(${role.id}, '${role.name}')" class="text-blue-600 text-xs hover:underline">Edit</button>
                    ${!role.is_system ? `<button onclick="deleteRole(${role.id}, '${role.name}')" class="text-red-600 text-xs hover:underline">Hapus</button>` : ''}
                </div>
            </div>`;
        });
        $('#roles-list').html(html || '<p class="px-6 py-8 text-center text-gray-500">Belum ada role.</p>');
    });
}

window.showCreateRoleModal = function() { editingRoleId = null; $('#role-modal-title').text('Tambah Role'); $('#role-form')[0].reset(); $('#role-modal').removeClass('hidden'); };
window.closeRoleModal = function() { $('#role-modal').addClass('hidden'); };

window.editRole = function(id, name) {
    editingRoleId = id;
    $('#role-modal-title').text('Edit Role');
    $('#role-name').val(name);
    $('#role-modal').removeClass('hidden');
};

window.deleteRole = function(id, name) {
    Swal.fire({ title: `Hapus role "${name}"?`, icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Hapus', cancelButtonText: 'Batal' })
    .then(result => {
        if (result.isConfirmed) {
            $.ajax({ url: `/admin/roles/${id}`, method: 'DELETE', headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: () => { Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Role dihapus.', showConfirmButton: false, timer: 3000 }); loadRoles(); },
                error: (xhr) => { Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal menghapus.', showConfirmButton: false, timer: 5000 }); }
            });
        }
    });
};

$('#role-form').on('submit', function(e) {
    e.preventDefault();
    const actions = $('input[name="actions[]"]:checked').map(function() { return this.value; }).get();
    const origins = $('#role-origins').val().split(',').map(s => s.trim()).filter(Boolean);
    const permissions = {};
    actions.forEach(a => { permissions[a] = origins; });

    const data = { name: $('#role-name').val(), permissions: permissions };
    const url = editingRoleId ? `/admin/roles/${editingRoleId}` : '{{ route("roles.store") }}';
    const method = editingRoleId ? 'PUT' : 'POST';

    $.ajax({ url, method, data: JSON.stringify(data), contentType: 'application/json', headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: () => { closeRoleModal(); Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Role disimpan.', showConfirmButton: false, timer: 3000 }); loadRoles(); },
        error: (xhr) => { Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal menyimpan.', showConfirmButton: false, timer: 5000 }); }
    });
});
</script>
@endpush
