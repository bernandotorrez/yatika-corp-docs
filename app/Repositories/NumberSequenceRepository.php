<?php

namespace App\Repositories;

use App\Exceptions\SequenceExhaustedException;
use App\Models\NumberSequence;
use App\Repositories\Interfaces\NumberSequenceRepositoryInterface;
use Illuminate\Support\Facades\DB;

class NumberSequenceRepository implements NumberSequenceRepositoryInterface
{
    /**
     * Get the next sequential number for a given scope and discipline.
     * Uses pessimistic locking to prevent duplicates.
     */
    public function getNextNumber(string $scope, string $discipline, string $originCode): int
    {
        return DB::transaction(function () use ($scope, $discipline, $originCode) {
            $sequence = NumberSequence::where('scope_key', $scope)
                ->where('discipline_code', $discipline)
                ->where('origin_code', $originCode)
                ->lockForUpdate()
                ->first();

            if ($sequence && $sequence->current_number >= 999) {
                throw new SequenceExhaustedException($scope, $discipline);
            }

            $nextNumber = $sequence ? $sequence->current_number + 1 : 1;

            NumberSequence::updateOrCreate(
                [
                    'scope_key' => $scope,
                    'discipline_code' => $discipline,
                    'origin_code' => $originCode,
                ],
                [
                    'current_number' => $nextNumber,
                ]
            );

            return $nextNumber;
        });
    }

    /**
     * Get the current maximum number for a given scope and discipline.
     */
    public function getCurrentMax(string $scope, string $discipline, string $originCode): int
    {
        $sequence = NumberSequence::where('scope_key', $scope)
            ->where('discipline_code', $discipline)
            ->where('origin_code', $originCode)
            ->first();

        return $sequence ? $sequence->current_number : 0;
    }
}
