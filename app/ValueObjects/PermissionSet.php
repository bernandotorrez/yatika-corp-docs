<?php

namespace App\ValueObjects;

/**
 * Value object representing the resolved permissions for a user.
 *
 * Permissions are structured as action => array of origin codes.
 * A wildcard "*" in the origin codes means all origin codes are permitted.
 */
class PermissionSet
{
    /**
     * @param array<string, array<string>> $permissions Action => Origin_Codes mapping
     */
    public function __construct(
        private readonly array $permissions = []
    ) {}

    /**
     * Check if this permission set grants access for a given action and origin code.
     */
    public function isAllowed(string $action, ?string $originCode = null): bool
    {
        if (!isset($this->permissions[$action])) {
            return false;
        }

        $allowedCodes = $this->permissions[$action];

        // Wildcard means all origin codes are permitted
        if (in_array('*', $allowedCodes, true)) {
            return true;
        }

        // If no origin code specified, just check if the action exists with any codes
        if ($originCode === null) {
            return !empty($allowedCodes);
        }

        return in_array($originCode, $allowedCodes, true);
    }

    /**
     * Get all origin codes permitted for a given action.
     *
     * @return array<string>
     */
    public function getOriginCodesForAction(string $action): array
    {
        return $this->permissions[$action] ?? [];
    }

    /**
     * Get all unique origin codes across all actions.
     *
     * @return array<string>
     */
    public function getAllOriginCodes(): array
    {
        $codes = [];

        foreach ($this->permissions as $originCodes) {
            foreach ($originCodes as $code) {
                if ($code === '*') {
                    return ['*'];
                }
                $codes[$code] = true;
            }
        }

        return array_keys($codes);
    }

    /**
     * Get the raw permissions array.
     *
     * @return array<string, array<string>>
     */
    public function toArray(): array
    {
        return $this->permissions;
    }

    /**
     * Merge another PermissionSet into this one using union strategy.
     */
    public function merge(PermissionSet $other): self
    {
        $merged = $this->permissions;

        foreach ($other->toArray() as $action => $originCodes) {
            if (!isset($merged[$action])) {
                $merged[$action] = $originCodes;
            } else {
                // If either has wildcard, result is wildcard
                if (in_array('*', $merged[$action], true) || in_array('*', $originCodes, true)) {
                    $merged[$action] = ['*'];
                } else {
                    $merged[$action] = array_values(array_unique(
                        array_merge($merged[$action], $originCodes)
                    ));
                }
            }
        }

        return new self($merged);
    }
}
