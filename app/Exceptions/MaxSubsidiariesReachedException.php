<?php

namespace App\Exceptions;

use RuntimeException;

class MaxSubsidiariesReachedException extends RuntimeException
{
    public function __construct(int $max = 50)
    {
        parent::__construct(
            "Maximum number of registered subsidiaries ({$max}) has been reached."
        );
    }
}
