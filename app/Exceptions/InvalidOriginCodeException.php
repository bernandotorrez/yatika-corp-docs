<?php

namespace App\Exceptions;

use InvalidArgumentException;

class InvalidOriginCodeException extends InvalidArgumentException
{
    public function __construct(string $code)
    {
        parent::__construct(
            "Invalid origin code: '{$code}'. Origin code must be 2-4 uppercase letters."
        );
    }
}
