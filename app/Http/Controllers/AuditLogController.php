<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService
    ) {}

    /**
     * Show the audit log page.
     */
    public function index()
    {
        return view('admin.audit-logs');
    }

    /**
     * Get audit logs as JSON (for AJAX).
     */
    public function data(Request $request): JsonResponse
    {
        $filters = [
            'action' => $request->query('action'),
            'entity_type' => $request->query('entity_type'),
            'entity_id' => $request->query('entity_id'),
            'user_id' => $request->query('user_id'),
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
        ];

        $perPage = (int) ($request->query('per_page', 25));
        $logs = $this->auditLogService->getLogs(array_filter($filters), $perPage);

        return response()->json([
            'data' => $logs->items(),
            'meta' => [
                'current_page' => $logs->currentPage(),
                'total_pages' => $logs->lastPage(),
                'total_count' => $logs->total(),
                'per_page' => $logs->perPage(),
            ],
        ]);
    }

    /**
     * Get list of users for filter dropdown.
     */
    public function users(): JsonResponse
    {
        $users = User::select('id', 'name', 'email')->orderBy('name')->get();
        return response()->json($users);
    }
}
