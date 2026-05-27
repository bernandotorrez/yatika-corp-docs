<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogService
{
    /**
     * Record an audit log entry.
     */
    public function log(
        string $action,
        string $entityType,
        ?int $entityId,
        string $description,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): AuditLog {
        $user = Auth::user();

        return AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Shortcut: log create action.
     */
    public function logCreate(string $entityType, int $entityId, string $description, ?array $newValues = null): AuditLog
    {
        return $this->log('create', $entityType, $entityId, $description, null, $newValues);
    }

    /**
     * Shortcut: log update action.
     */
    public function logUpdate(string $entityType, int $entityId, string $description, ?array $oldValues = null, ?array $newValues = null): AuditLog
    {
        return $this->log('update', $entityType, $entityId, $description, $oldValues, $newValues);
    }

    /**
     * Shortcut: log delete action.
     */
    public function logDelete(string $entityType, int $entityId, string $description, ?array $oldValues = null): AuditLog
    {
        return $this->log('delete', $entityType, $entityId, $description, $oldValues, null);
    }

    /**
     * Shortcut: log approve action.
     */
    public function logApprove(int $documentId, string $documentNumber): AuditLog
    {
        return $this->log('approve', 'Document', $documentId, "Approved document {$documentNumber}");
    }

    /**
     * Shortcut: log reject action.
     */
    public function logReject(int $documentId, string $documentNumber, string $reason): AuditLog
    {
        return $this->log('reject', 'Document', $documentId, "Rejected document {$documentNumber}", null, ['reason' => $reason]);
    }

    /**
     * Shortcut: log login.
     */
    public function logLogin(): AuditLog
    {
        return $this->log('login', 'User', Auth::id(), 'User logged in');
    }

    /**
     * Shortcut: log logout.
     */
    public function logLogout(): AuditLog
    {
        return $this->log('logout', 'User', Auth::id(), 'User logged out');
    }

    /**
     * Get audit logs with filters and pagination.
     */
    public function getLogs(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = AuditLog::query()->orderBy('created_at', 'desc');

        if (!empty($filters['action'])) {
            $query->action($filters['action']);
        }

        if (!empty($filters['entity_type'])) {
            $query->forEntity($filters['entity_type'], $filters['entity_id'] ?? null);
        }

        if (!empty($filters['user_id'])) {
            $query->byUser($filters['user_id']);
        }

        if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
            $query->dateRange($filters['date_from'] ?? null, $filters['date_to'] ?? null);
        }

        return $query->paginate($perPage);
    }
}
