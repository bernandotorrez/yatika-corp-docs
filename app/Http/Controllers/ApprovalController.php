<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApproveDocumentRequest;
use App\Http\Requests\RejectDocumentRequest;
use App\Services\AuditLogService;
use App\Services\Interfaces\ApprovalServiceInterface;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class ApprovalController extends Controller
{
    public function __construct(
        private readonly ApprovalServiceInterface $approvalService,
        private readonly AuditLogService $auditLogService,
    ) {}

    /**
     * Get pending approval queue for the current user.
     * Returns a Blade view for browser requests, JSON for AJAX/API requests.
     */
    public function index(\Illuminate\Http\Request $request): JsonResponse|\Illuminate\View\View
    {
        // Return the Blade view for normal browser navigation
        if (! $request->expectsJson() && ! $request->ajax()) {
            return view('approvals.index');
        }

        try {
            $queue = $this->approvalService->getPendingQueue(auth()->id());

            return response()->json($queue);
        } catch (AccessDeniedHttpException $e) {
            return response()->json(['message' => 'Forbidden'], 403);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Approve a document.
     */
    public function approve(ApproveDocumentRequest $request): JsonResponse
    {
        try {
            $this->approvalService->approve($request->document_id, auth()->id());

            $document = \App\Models\Document::find($request->document_id);
            $this->auditLogService->logApprove($request->document_id, $document->document_number ?? '');

            return response()->json(['message' => 'Document approved successfully.'], 200);
        } catch (AccessDeniedHttpException $e) {
            return response()->json(['message' => 'Forbidden'], 403);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Reject a document.
     */
    public function reject(RejectDocumentRequest $request): JsonResponse
    {
        try {
            $this->approvalService->reject($request->document_id, auth()->id(), $request->reason);

            $document = \App\Models\Document::find($request->document_id);
            $this->auditLogService->logReject($request->document_id, $document->document_number ?? '', $request->reason);

            return response()->json(['message' => 'Document rejected successfully.'], 200);
        } catch (AccessDeniedHttpException $e) {
            return response()->json(['message' => 'Forbidden'], 403);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
