@extends('layouts.app')

@section('title', 'Persetujuan Dokumen')
@section('breadcrumb', 'Persetujuan / Antrian')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Antrian Persetujuan</h2>
        <p class="text-sm text-gray-500">Dokumen menunggu tindakan Anda, diurutkan dari yang tertua</p>
    </div>

    <div id="loading-indicator" class="hidden px-6 py-4 text-center text-gray-500">
        <p class="text-sm">Memuat antrian...</p>
    </div>

    <div id="approval-queue" class="divide-y divide-gray-100"></div>

    <div id="empty-state" class="hidden px-6 py-12 text-center">
        <p class="text-gray-500">Tidak ada dokumen yang menunggu persetujuan.</p>
    </div>
</div>

<!-- Rejection Modal -->
<div id="reject-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Alasan Penolakan</h3>
        <textarea id="reject-reason" class="w-full border border-gray-300 rounded-lg p-3 text-sm" rows="4" placeholder="Masukkan alasan penolakan (min. 10 karakter)"></textarea>
        <div class="flex justify-end gap-3 mt-4">
            <button onclick="closeRejectModal()" class="px-4 py-2 text-sm text-gray-600">Batal</button>
            <button onclick="submitRejection()" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm">Tolak Dokumen</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let rejectDocId = null;

$(document).ready(function() { loadQueue(); });

function loadQueue() {
    const loadTimer = setTimeout(() => $('#loading-indicator').removeClass('hidden'), 200);

    $.ajax({
        url: '{{ route("approvals.index") }}',
        dataType: 'json',
        success: function(data) {
            clearTimeout(loadTimer);
            setTimeout(() => $('#loading-indicator').addClass('hidden'), 500);

            if (data.length === 0) {
                $('#empty-state').removeClass('hidden');
                return;
            }

            let html = '';
            data.forEach(doc => {
                html += `<div class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                    <div>
                        <p class="font-mono text-sm text-gray-900">${doc.document_number}</p>
                        <p class="text-sm text-gray-600">${doc.title}</p>
                        <p class="text-xs text-gray-400">${new Date(doc.uploaded_at).toLocaleDateString('id-ID')}</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="approveDoc(${doc.id})" class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs font-medium hover:bg-green-700">Setujui</button>
                        <button onclick="openRejectModal(${doc.id})" class="px-3 py-1.5 bg-red-600 text-white rounded-lg text-xs font-medium hover:bg-red-700">Tolak</button>
                    </div>
                </div>`;
            });
            $('#approval-queue').html(html);
        },
        error: function() {
            clearTimeout(loadTimer);
            $('#loading-indicator').addClass('hidden');
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Gagal memuat antrian persetujuan.', showConfirmButton: false, timer: 5000 });
        }
    });
}

window.approveDoc = function(id) {
    $.ajax({
        url: '{{ route("approvals.approve") }}',
        method: 'POST',
        data: { document_id: id },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function() {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Dokumen berhasil disetujui.', showConfirmButton: false, timer: 3000 });
            loadQueue();
        },
        error: function(xhr) {
            const msg = xhr.status === 403 ? 'Anda tidak memiliki izin.' : 'Gagal menyetujui dokumen.';
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 5000 });
        }
    });
};

window.openRejectModal = function(id) { rejectDocId = id; $('#reject-modal').removeClass('hidden'); };
window.closeRejectModal = function() { rejectDocId = null; $('#reject-modal').addClass('hidden'); $('#reject-reason').val(''); };
window.submitRejection = function() {
    const reason = $('#reject-reason').val();
    if (reason.length < 10) {
        Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: 'Alasan harus minimal 10 karakter.', showConfirmButton: false, timer: 5000 });
        return;
    }
    $.ajax({
        url: '{{ route("approvals.reject") }}',
        method: 'POST',
        data: { document_id: rejectDocId, reason: reason },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        success: function() {
            closeRejectModal();
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Dokumen berhasil ditolak.', showConfirmButton: false, timer: 3000 });
            loadQueue();
        },
        error: function(xhr) {
            const msg = xhr.status === 403 ? 'Anda tidak memiliki izin.' : 'Gagal menolak dokumen.';
            Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 5000 });
        }
    });
};
</script>
@endpush
