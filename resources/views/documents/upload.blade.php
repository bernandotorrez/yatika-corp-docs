@extends('layouts.app')

@section('title', 'Upload Dokumen')
@section('breadcrumb', 'Dokumen / Upload')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Upload Dokumen Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Unggah file dan lengkapi metadata dokumen</p>
        </div>

        <form id="upload-form" class="px-6 py-6 space-y-5" enctype="multipart/form-data">
            @csrf
            <!-- File input -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">File Dokumen</label>
                <input type="file" name="file" id="file-input" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                <p class="text-xs text-gray-400 mt-1">Maks. 50 MB. Format: PDF, DOC, DOCX, JPG, PNG</p>
            </div>

            <!-- Category -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Dokumen</label>
                <select name="document_category" id="document-category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                    <option value="general">Dokumen Umum (4 segmen)</option>
                    <option value="technical">Dokumen Teknis (6 segmen)</option>
                </select>
            </div>

            <!-- Title -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen</label>
                <input type="text" name="title" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required placeholder="Masukkan judul dokumen">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Discipline -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Disiplin</label>
                    <select name="discipline_code" id="discipline-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                        <option value="">Pilih...</option>
                    </select>
                </div>
                <!-- Document Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Tipe Dokumen</label>
                    <select name="document_type_code" id="doctype-select" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                        <option value="">Pilih...</option>
                    </select>
                </div>
            </div>

            <!-- Origin Code -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Origin (Subsidiary)</label>
                <select name="origin_code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                    <option value="">Pilih...</option>
                </select>
            </div>

            <!-- Technical fields (hidden by default) -->
            <div id="technical-fields" class="hidden space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Proyek</label>
                        <input type="text" name="project_code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="e.g. RKEF">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Sistem/Area</label>
                        <input type="text" name="system_area_code" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="e.g. 4400">
                    </div>
                </div>
            </div>

            <!-- AI Suggestion Area -->
            <div id="ai-suggestion" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-2">Saran Klasifikasi AI</h4>
                <p id="ai-suggestion-text" class="text-sm text-blue-700"></p>
                <div class="mt-2 flex gap-2">
                    <button type="button" id="accept-ai" class="text-xs bg-blue-600 text-white px-3 py-1 rounded">Terima</button>
                    <button type="button" id="reject-ai" class="text-xs bg-gray-300 text-gray-700 px-3 py-1 rounded">Abaikan</button>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('documents.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" id="submit-btn" class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                    Upload Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Toggle technical fields
    $('#document-category').on('change', function() {
        if ($(this).val() === 'technical') {
            $('#technical-fields').removeClass('hidden');
        } else {
            $('#technical-fields').addClass('hidden');
        }
    });

    // Load companies for origin_code select
    $.get('/admin/companies', function(data) {
        const select = $('select[name="origin_code"]');
        data.forEach(c => {
            if (c.status === 'active') {
                select.append(`<option value="${c.origin_code}">${c.origin_code} - ${c.legal_name}</option>`);
            }
        });
    });

    // Load discipline codes from master data
    $.get('/admin/master/discipline-codes', function(data) {
        const select = $('#discipline-select');
        data.forEach(item => {
            select.append(`<option value="${item.code}">${item.code} - ${item.description}</option>`);
        });
    });

    // Load document type codes from master data
    $.get('/admin/master/document-type-codes', function(data) {
        const select = $('#doctype-select');
        data.forEach(item => {
            select.append(`<option value="${item.code}">${item.code} - ${item.description}</option>`);
        });
    });

    // Form submission
    $('#upload-form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const loadTimer = setTimeout(() => $('#submit-btn').prop('disabled', true).text('Mengupload...'), 200);

        $.ajax({
            url: '{{ route("documents.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                clearTimeout(loadTimer);
                $('#submit-btn').prop('disabled', false).text('Upload Dokumen');
                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Dokumen berhasil diupload.', showConfirmButton: false, timer: 3000 });

                // Show AI suggestion if available
                if (response.data && response.data.ai_classification) {
                    const ai = response.data.ai_classification;
                    if (ai.suggested_discipline && ai.suggested_type) {
                        $('#ai-suggestion-text').text(`Disiplin: ${ai.suggested_discipline}, Tipe: ${ai.suggested_type}`);
                        $('#ai-suggestion').removeClass('hidden');
                    }
                }
            },
            error: function(xhr) {
                clearTimeout(loadTimer);
                $('#submit-btn').prop('disabled', false).text('Upload Dokumen');
                let msg = 'Gagal mengupload dokumen.';
                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat().join(', ');
                }
                Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: msg, showConfirmButton: false, timer: 5000 });
            }
        });
    });
});
</script>
@endpush
