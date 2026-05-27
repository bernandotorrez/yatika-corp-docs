<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIClassification extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'suggested_discipline',
        'suggested_type',
        'extracted_metadata',
        'user_action',
    ];

    protected function casts(): array
    {
        return [
            'extracted_metadata' => 'array',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
