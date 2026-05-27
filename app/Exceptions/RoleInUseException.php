<?php

namespace App\Exceptions;

use RuntimeException;

class RoleInUseException extends RuntimeException
{
    public function __construct(string $roleName = '')
    {
        $message = $roleName
            ? "Cannot delete role '{$roleName}' because it is currently assigned to one or more users."
            : 'Cannot delete role because it is currently assigned to one or more users.';

        parent::__construct($message);
    }
}
