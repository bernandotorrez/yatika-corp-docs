<?php

namespace App\Services\Interfaces;

use Illuminate\Support\Collection;

interface ApprovalServiceInterface
{
    /**
     * Approve a pending document.
     */
    public function approve(int $documentId, int $approverId): void;

    /**
     * Reject a pending document with a reason.
     */
    public function reject(int $documentId, int $approverId, string $reason): void;

    /**
     * Get the pending document queue for an approver.
     */
    public function getPendingQueue(int $approverId): Collection;
}
