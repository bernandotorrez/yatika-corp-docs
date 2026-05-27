<?php

namespace App\Exceptions;

use InvalidArgumentException;

class InvalidCodeException extends InvalidArgumentException
{
    public function __construct(string $segment, string $code)
    {
        parent::__construct(
            "Invalid {$segment} code: '{$code}'."
        );
    }
}
