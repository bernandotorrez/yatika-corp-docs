<?php

namespace App\Exceptions;

use RuntimeException;

class SequenceExhaustedException extends RuntimeException
{
    public function __construct(string $scopeKey, string $disciplineCode)
    {
        parent::__construct(
            "Sequence exhausted for scope '{$scopeKey}' and discipline '{$disciplineCode}'. Maximum number (999) reached."
        );
    }
}
