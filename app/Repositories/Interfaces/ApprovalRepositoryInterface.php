<?php

namespace App\Repositories\Interfaces;

use App\Models\Approval;
use Illuminate\Support\Collection;

interface ApprovalRepositoryInterface
{
    /**
     * Get pending documents filtered by origin codes.
     */
    public function getPendingDocuments(array $originCodes): Collection;

    /**
     * Record an approval action.
     */
    public function recordApproval(array $data): Approval;

    /**
     * Record a rejection action.
     */
    public function recordRejection(array $data): Approval;
}
