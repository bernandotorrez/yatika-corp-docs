<?php

namespace App\Services;

use App\Models\Document;
use App\Models\User;
use App\Repositories\Interfaces\ApprovalRepositoryInterface;
use App\Services\Interfaces\ApprovalServiceInterface;
use App\Services\Interfaces\RBACServiceInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ApprovalService implements ApprovalServiceInterface
{
    public function __construct(
        private readonly ApprovalRepositoryInterface $approvalRepository,
        private readonly RBACServiceInterface $rbacService
    ) {}

    /**
     * Approve a pending document.
     *
     * @throws AccessDeniedHttpException If approver lacks permission
     * @throws InvalidArgumentException If document not found or not pending
     */
    public function approve(int $documentId, int $approverId): void
    {
        $document = Document::findOrFail($documentId);
        $approver = User::findOrFail($approverId);

        $this->assertApproverPermission($approver, $document);
        $this->assertDocumentIsPending($document);

        // Update document status to approved
        $document->update(['status' => 'approved']);

        // Record the approval action
        $this->approvalRepository->recordApproval([
            'document_id' => $documentId,
            'approver_id' => $approverId,
            'actioned_at' => now(),
        ]);
    }

    /**
     * Reject a pending document with a reason.
     *
     * @throws AccessDeniedHttpException If approver lacks permission
     * @throws InvalidArgumentException If document not found, not pending, or reason invalid
     */
    public function reject(int $documentId, int $approverId, string $reason): void
    {
        $this->validateRejectionReason($reason);

        $document = Document::findOrFail($documentId);
        $approver = User::findOrFail($approverId);

        $this->assertApproverPermission($approver, $document);
        $this->assertDocumentIsPending($document);

        // Status remains pending on rejection
        $this->approvalRepository->recordRejection([
            'document_id' => $documentId,
            'approver_id' => $approverId,
            'rejection_reason' => $reason,
            'actioned_at' => now(),
        ]);
    }

    /**
     * Get the pending document queue for an approver, ordered by upload date ascending.
     *
     * @throws AccessDeniedHttpException If user lacks approve permission
     */
    public function getPendingQueue(int $approverId): Collection
    {
        $approver = User::findOrFail($approverId);

        // Check that user has approve permission at all
        if (!$this->rbacService->checkPermission($approver, 'approve')) {
            throw new AccessDeniedHttpException('Insufficient permissions to access the approval queue.');
        }

        // Get the origin codes this approver can approve for
        $permissionSet = $this->rbacService->getUserPermissions($approver);
        $originCodes = $permissionSet['approve'] ?? [];

        if (empty($originCodes)) {
            return collect();
        }

        return $this->approvalRepository->getPendingDocuments($originCodes);
    }

    /**
     * Validate that the rejection reason meets length requirements (10-500 characters).
     *
     * @throws InvalidArgumentException
     */
    private function validateRejectionReason(string $reason): void
    {
        $length = mb_strlen($reason);

        if ($length < 10 || $length > 500) {
            throw new InvalidArgumentException(
                'Rejection reason must be between 10 and 500 characters.'
            );
        }
    }

    /**
     * Assert that the approver has permission to approve documents for the given document's origin code.
     *
     * @throws AccessDeniedHttpException
     */
    private function assertApproverPermission(User $approver, Document $document): void
    {
        if (!$this->rbacService->checkPermission($approver, 'approve', $document->origin_code)) {
            throw new AccessDeniedHttpException('Insufficient permissions to approve or reject this document.');
        }
    }

    /**
     * Assert that the document has pending status.
     *
     * @throws InvalidArgumentException
     */
    private function assertDocumentIsPending(Document $document): void
    {
        if ($document->status !== 'pending') {
            throw new InvalidArgumentException('Only pending documents can be approved or rejected.');
        }
    }
}
