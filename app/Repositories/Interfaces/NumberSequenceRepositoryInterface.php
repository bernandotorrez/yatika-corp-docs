<?php

namespace App\Repositories\Interfaces;

use App\Models\NumberSequence;

interface NumberSequenceRepositoryInterface
{
    /**
     * Get the next sequential number for a given scope and discipline.
     * Uses pessimistic locking to prevent duplicates.
     */
    public function getNextNumber(string $scope, string $discipline, string $originCode): int;

    /**
     * Get the current maximum number for a given scope and discipline.
     */
    public function getCurrentMax(string $scope, string $discipline, string $originCode): int;
}
