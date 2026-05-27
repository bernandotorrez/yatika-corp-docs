@extends('layouts.app')

@section('title', 'Manajemen Perusahaan')
@section('breadcrumb', 'Admin / Perusahaan')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900">Registry Perusahaan</h2>
        <button onclick="showCreateCompanyModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">+ Tambah Perusahaan</button>
    </div>

    <div id="companies-list" class="divide-y divide-gray-100"></div>
</div>

<!-- Create Company Modal -->
<div id="company-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Tambah Perusahaan</h3>
        <form id="company-form" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Origin Code</label>
                <input type="text" name="origin_code" id="company-code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase" placeholder="2-4 huruf kapital" required maxlength="4">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                <input type="text" name="legal_name" id="company-name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeCompanyModal()" class="px-4 py-2 text-sm text-gray-600">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() { loadCompanies(); });

function loadCompanies() {
    $.get('{{ route("companies.index") }}', function(data) {
        let html = '';
        data.forEach(c => {
            const statusBadge = c.status === 'active'
                ? '<span class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-xs">Active</span>'
                : '<span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-xs">Inactive</span>';
            html += `<div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                <div>
                    <p class="text-sm font-medium text-gray-900">${c.origin_code} - ${c.legal_name}</p>
                    <p class="text-xs text-gray-500 mt-1">${statusBadge}</p>
                </div>
                <div class="flex gap-2">
                    ${c.status === 'active' ? `<button onclick="deactivateCompany(${c.id}, '${c.origin_code}')" class="text-red-600 text-xs hover:underline">Deaktivasi</button>` : ''}
                </div>
            </div>`;
        });
        $('#companies-list').html(html || '<p class="px-6 py-8 text-center text-gray-500">Belum ada perusahaan terdaftar.</p>');
    });
}

window.showCreateCompanyModal = function() { $('#company-form')[0].reset(); $('#company-modal').removeClass('hidden'); };
window.closeCompanyModal = function() { $('#company-modal').addClass('hidden'); };

window.deactivateCompany = function(id, code) {
    Swal.fire({ title: `Deaktivasi ${code}?`, text: 'Upload baru tidak akan bisa dilakukan untuk subsidiary ini.', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Deaktivasi', cancelButtonText: 'Batal' })
    .then(result => {
        if (result.isConfirmed) {
            $.ajax({ url: `/admin/companies/${id}/deactivate`, method: 'POST', headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: () => { Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Perusahaan dinonaktifkan.', showConfirmButton: false, timer: 3000 }); loadCompanies(); },
                error: (xhr) => { Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal.', showConfirmButton: false, timer: 5000 }); }
            });
        }
    });
};

$('#company-form').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: '{{ route("companies.store") }}',
        method: 'POST',
        data: { origin_code: $('#company-code').val().toUpperCase(), legal_name: $('#company-name').val() },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: () => { closeCompanyModal(); Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Perusahaan ditambahkan.', showConfirmButton: false, timer: 3000 }); loadCompanies(); },
        error: (xhr) => { Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: xhr.responseJSON?.error || 'Gagal menyimpan.', showConfirmButton: false, timer: 5000 }); }
    });
});
</script>
@endpush
