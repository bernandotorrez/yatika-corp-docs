<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_number',
        'document_category',
        'discipline_code',
        'discipline_code_id',
        'document_type_code',
        'document_type_code_id',
        'origin_code',
        'project_code',
        'system_area_code',
        'system_area_code_id',
        'sequence_number',
        'title',
        'file_path',
        'file_mime_type',
        'file_size_bytes',
        'status',
        'uploaded_by',
        'uploaded_at',
        'processing_status',
        'processing_failed_stage',
        'processing_error',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size_bytes' => 'integer',
            'uploaded_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'origin_code', 'origin_code');
    }

    public function disciplineCodeRelation(): BelongsTo
    {
        return $this->belongsTo(DisciplineCode::class, 'discipline_code_id');
    }

    public function documentTypeCodeRelation(): BelongsTo
    {
        return $this->belongsTo(DocumentTypeCode::class, 'document_type_code_id');
    }

    public function systemAreaCodeRelation(): BelongsTo
    {
        return $this->belongsTo(SystemAreaCode::class, 'system_area_code_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(Approval::class);
    }

    public function aiClassification(): HasOne
    {
        return $this->hasOne(AIClassification::class);
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(DocumentChunk::class);
    }
}
