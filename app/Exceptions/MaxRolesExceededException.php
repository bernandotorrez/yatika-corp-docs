<?php

namespace App\Exceptions;

use RuntimeException;

class MaxRolesExceededException extends RuntimeException
{
    public function __construct(int $max = 10)
    {
        parent::__construct("Cannot assign more than {$max} roles to a single user.");
    }
}
