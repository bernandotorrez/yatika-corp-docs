<?php

namespace App\Repositories;

use App\Models\Approval;
use App\Models\Document;
use App\Repositories\Interfaces\ApprovalRepositoryInterface;
use Illuminate\Support\Collection;

class ApprovalRepository implements ApprovalRepositoryInterface
{
    /**
     * Get pending documents filtered by origin codes, ordered by upload date ascending.
     */
    public function getPendingDocuments(array $originCodes): Collection
    {
        $query = Document::where('status', 'pending');

        // If wildcard is present, no origin code filtering needed
        if (!in_array('*', $originCodes, true)) {
            $query->whereIn('origin_code', $originCodes);
        }

        return $query->with('uploader:id,name')->orderBy('uploaded_at', 'asc')->get();
    }

    /**
     * Record an approval action.
     */
    public function recordApproval(array $data): Approval
    {
        return Approval::create([
            'document_id' => $data['document_id'],
            'approver_id' => $data['approver_id'],
            'action' => 'approved',
            'rejection_reason' => null,
            'actioned_at' => $data['actioned_at'],
        ]);
    }

    /**
     * Record a rejection action.
     */
    public function recordRejection(array $data): Approval
    {
        return Approval::create([
            'document_id' => $data['document_id'],
            'approver_id' => $data['approver_id'],
            'action' => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'actioned_at' => $data['actioned_at'],
        ]);
    }
}
