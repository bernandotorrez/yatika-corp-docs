<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentChunk extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'sequence_number',
        'total_chunks',
        'content',
        'token_count',
        'embedding_status',
        'embedding',
        'embedding_attempts',
        'last_embedding_attempt_at',
    ];

    protected function casts(): array
    {
        return [
            'last_embedding_attempt_at' => 'datetime',
            'embedding_attempts' => 'integer',
            'token_count' => 'integer',
            'sequence_number' => 'integer',
            'total_chunks' => 'integer',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}
