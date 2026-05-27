<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    /**
     * Valid Discipline Codes - loaded from master data.
     */
    public static function getDisciplineCodes(): array
    {
        return \App\Models\DisciplineCode::where('is_active', true)->pluck('code')->toArray();
    }

    /**
     * Valid Document Type Codes - loaded from master data.
     */
    public static function getDocumentTypeCodes(): array
    {
        return \App\Models\DocumentTypeCode::where('is_active', true)->pluck('code')->toArray();
    }

    /**
     * Valid MIME types for document upload.
     */
    public const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
    ];

    /**
     * Maximum file size in kilobytes (50 MB).
     */
    public const MAX_FILE_SIZE_KB = 51200;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,jpg,jpeg,png',
                'mimetypes:' . implode(',', self::ALLOWED_MIME_TYPES),
                'max:' . self::MAX_FILE_SIZE_KB,
            ],
            'discipline_code' => [
                'required',
                'string',
                'exists:discipline_codes,code',
            ],
            'document_type_code' => [
                'required',
                'string',
                'exists:document_type_codes,code',
            ],
            'origin_code' => [
                'required',
                'string',
                'exists:companies,origin_code',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'document_category' => [
                'required',
                'string',
                'in:general,technical',
            ],
            'project_code' => [
                'nullable',
                'required_if:document_category,technical',
                'string',
                'exists:projects,code',
            ],
            'system_area_code' => [
                'nullable',
                'required_if:document_category,technical',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.mimetypes' => 'The file must be a PDF, Word document (DOC/DOCX), or image (JPG, PNG).',
            'file.max' => 'The file must not exceed 50 MB.',
            'discipline_code.in' => 'The selected discipline code is invalid.',
            'document_type_code.in' => 'The selected document type code is invalid.',
            'origin_code.exists' => 'The selected origin code does not correspond to a registered company.',
        ];
    }
}
