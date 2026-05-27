@extends('layouts.app')

@section('title', 'Upload Document')

@section('breadcrumbs')
    <li><a href="{{ route('documents.index') }}">Documents</a></li>
    <li>Upload</li>
@endsection

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Page header --}}
    <div>
        <h1 class="text-2xl font-bold text-base-content">Upload Document</h1>
        <p class="text-base-content/60 text-sm mt-1">Fill in the details below to upload a new document.</p>
    </div>

    {{-- AI Suggestion alert (hidden by default, shown after file analysis) --}}
    <div id="ai-suggestion-alert" class="hidden">
        <div role="alert" class="alert alert-info">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <p class="font-semibold">AI Classification Suggestion</p>
                <p class="text-sm mt-1" id="ai-suggestion-text"></p>
            </div>
            <div class="flex gap-2">
                <button type="button" id="btn-accept-ai" class="btn btn-sm btn-success">Accept</button>
                <button type="button" id="btn-reject-ai" class="btn btn-sm btn-ghost">Dismiss</button>
            </div>
        </div>
    </div>

    {{-- Upload form --}}
    <div class="card bg-base-100 shadow-md">
        <div class="card-body">

            <form id="upload-form" enctype="multipart/form-data" novalidate>
                @csrf

                {{-- Document Category --}}
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Document Category <span class="text-error">*</span></span>
                    </label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="document_category" value="general" class="radio radio-primary" checked />
                            <span class="label-text">General (4-segment)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="document_category" value="technical" class="radio radio-primary" />
                            <span class="label-text">Technical (6-segment)</span>
                        </label>
                    </div>
                </div>

                {{-- Technical-only fields (hidden by default) --}}
                <div id="technical-fields" class="hidden space-y-4 mb-4 p-4 bg-base-200 rounded-box">
                    <p class="text-sm font-medium text-base-content/70">Technical Document Fields</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text">Project Code</span>
                            </label>
                            <input type="text" name="project_code" id="project_code"
                                class="input input-bordered w-full" placeholder="e.g. RKEF" maxlength="10" />
                            <div class="field-error text-error text-xs mt-1 hidden" data-field="project_code"></div>
                        </div>
                        <div class="form-control">
                            <label class="label">
                                <span class="label-text">System / Area Code</span>
                            </label>
                            <input type="text" name="system_area_code" id="system_area_code"
                                class="input input-bordered w-full" placeholder="e.g. 4400" maxlength="4" />
                            <div class="field-error text-error text-xs mt-1 hidden" data-field="system_area_code"></div>
                        </div>
                    </div>
                </div>

                {{-- File upload --}}
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Document File <span class="text-error">*</span></span>
                        <span class="label-text-alt text-base-content/50">PDF, DOC, DOCX, JPG, PNG — max 50 MB</span>
                    </label>
                    <input type="file" name="file" id="file-input"
                        class="file-input file-input-bordered w-full"
                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" />
                    <div class="field-error text-error text-xs mt-1 hidden" data-field="file"></div>
                </div>

                {{-- Title --}}
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Title <span class="text-error">*</span></span>
                    </label>
                    <input type="text" name="title" id="title"
                        class="input input-bordered w-full" placeholder="Document title" maxlength="255" />
                    <div class="field-error text-error text-xs mt-1 hidden" data-field="title"></div>
                </div>

                {{-- Discipline Code + Document Type Code --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Discipline Code <span class="text-error">*</span></span>
                        </label>
                        <select name="discipline_code" id="discipline_code" class="select select-bordered w-full">
                            <option value="">Select Discipline</option>
                            @foreach(['AP','AU','CD','CS','EL','EN','GE','GM','HS','IC','ME','NC','PE','PL','PM','QA','TD','VD'] as $code)
                            <option value="{{ $code }}">{{ $code }}</option>
                            @endforeach
                        </select>
                        <div class="field-error text-error text-xs mt-1 hidden" data-field="discipline_code"></div>
                    </div>

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-medium">Document Type Code <span class="text-error">*</span></span>
                        </label>
                        <select name="document_type_code" id="document_type_code" class="select select-bordered w-full">
                            <option value="">Select Type</option>
                            @foreach(['BR','CA','CC','CE','CH','CL','CM','CT','DE','DG','DR','DS','EV','FO','IN','LP','LS','MA','MM','OS','PC','PL','PR','PT','RE','RP','RQ','SL','SP','ST','TS'] as $code)
                            <option value="{{ $code }}">{{ $code }}</option>
                            @endforeach
                        </select>
                        <div class="field-error text-error text-xs mt-1 hidden" data-field="document_type_code"></div>
                    </div>
                </div>

                {{-- Origin Code --}}
                <div class="form-control mb-4">
                    <label class="label">
                        <span class="label-text font-medium">Origin Code <span class="text-error">*</span></span>
                    </label>
                    <select name="origin_code" id="origin_code" class="select select-bordered w-full">
                        <option value="">Select Origin</option>
                        {{-- Populated via AJAX --}}
                    </select>
                    <div class="field-error text-error text-xs mt-1 hidden" data-field="origin_code"></div>
                </div>

                {{-- Description / Notes --}}
                <div class="form-control mb-6">
                    <label class="label">
                        <span class="label-text font-medium">Description / Notes</span>
                        <span class="label-text-alt text-base-content/50">Optional</span>
                    </label>
                    <textarea name="description" id="description" rows="4"
                        class="textarea textarea-bordered w-full" placeholder="Additional notes or description…" maxlength="2000"></textarea>
                    <div class="field-error text-error text-xs mt-1 hidden" data-field="description"></div>
                </div>

                {{-- Submit --}}
                <div class="card-actions">
                    <button type="submit" id="btn-submit" class="btn btn-primary w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        Upload Document
                    </button>
                    <a href="{{ route('documents.index') }}" class="btn btn-ghost w-full">Cancel</a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(function () {
    var aiSuggestion = null;

    // Load origin codes
    $.ajax({
        url: '{{ route('companies.index') }}',
        method: 'GET',
        success: function (response) {
            var companies = Array.isArray(response) ? response : (response.data || []);
            companies.forEach(function (company) {
                if (company.status === 'active' || !company.status) {
                    $('#origin_code').append(
                        $('<option>').val(company.origin_code).text(company.origin_code + ' — ' + company.legal_name)
                    );
                }
            });
        }
    });

    // Toggle technical fields
    $('input[name="document_category"]').on('change', function () {
        if ($(this).val() === 'technical') {
            $('#technical-fields').removeClass('hidden');
        } else {
            $('#technical-fields').addClass('hidden');
        }
    });

    // Accept AI suggestion
    $('#btn-accept-ai').on('click', function () {
        if (aiSuggestion) {
            if (aiSuggestion.discipline_code) {
                $('#discipline_code').val(aiSuggestion.discipline_code);
            }
            if (aiSuggestion.document_type_code) {
                $('#document_type_code').val(aiSuggestion.document_type_code);
            }
            if (aiSuggestion.title) {
                $('#title').val(aiSuggestion.title);
            }
        }
        $('#ai-suggestion-alert').addClass('hidden');
    });

    // Dismiss AI suggestion
    $('#btn-reject-ai').on('click', function () {
        $('#ai-suggestion-alert').addClass('hidden');
        aiSuggestion = null;
    });

    // Form submission
    $('#upload-form').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        var $btn = $('#btn-submit');
        $btn.addClass('btn-disabled').html('<span class="loading loading-spinner loading-sm"></span> Uploading…');

        var formData = new FormData(this);

        $.ajax({
            url: '{{ route('documents.store') }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg> Upload Document');

                if (response.success) {
                    // Show AI suggestion if available
                    var doc = response.data;
                    if (doc && doc.ai_classification && doc.ai_classification.suggested_discipline) {
                        aiSuggestion = {
                            discipline_code: doc.ai_classification.suggested_discipline,
                            document_type_code: doc.ai_classification.suggested_type,
                        };
                        var suggestionText = 'Suggested Discipline: <strong>' + $('<span>').text(aiSuggestion.discipline_code).html() + '</strong>';
                        if (aiSuggestion.document_type_code) {
                            suggestionText += ', Type: <strong>' + $('<span>').text(aiSuggestion.document_type_code).html() + '</strong>';
                        }
                        $('#ai-suggestion-text').html(suggestionText);
                        $('#ai-suggestion-alert').removeClass('hidden');
                    }

                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Document uploaded successfully.',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    }).then(function () {
                        window.location.href = '{{ route('documents.index') }}';
                    });
                } else {
                    showErrorToast(response.message || 'Upload failed.');
                }
            },
            error: function (xhr) {
                $btn.removeClass('btn-disabled').html('<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg> Upload Document');

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    showValidationErrors(xhr.responseJSON.errors);
                    showErrorToast('Please fix the validation errors.');
                } else if (xhr.status === 403) {
                    showErrorToast('Insufficient permissions to upload documents.');
                } else {
                    var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Server error. Please try again.';
                    showErrorToast(msg);
                }
            }
        });
    });

    function clearErrors() {
        $('.field-error').addClass('hidden').text('');
        $('.input, .select, .textarea, .file-input').removeClass('input-error select-error textarea-error');
    }

    function showValidationErrors(errors) {
        Object.keys(errors).forEach(function (field) {
            var $error = $('[data-field="' + field + '"]');
            if ($error.length) {
                $error.text(errors[field][0]).removeClass('hidden');
            }
        });
    }

    function showErrorToast(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: message,
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
        });
    }
});
</script>
@endpush
