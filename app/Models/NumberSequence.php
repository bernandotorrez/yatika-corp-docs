<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NumberSequence extends Model
{
    use HasFactory;

    const UPDATED_AT = 'updated_at';
    const CREATED_AT = null;

    protected $fillable = [
        'scope_key',
        'discipline_code',
        'origin_code',
        'current_number',
    ];

    protected function casts(): array
    {
        return [
            'current_number' => 'integer',
        ];
    }
}
