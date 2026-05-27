<?php

namespace App\Exceptions;

use RuntimeException;

class SystemRoleProtectionException extends RuntimeException
{
    public function __construct(string $message = 'Cannot delete or reduce permissions of a system-defined role.')
    {
        parent::__construct($message);
    }
}
