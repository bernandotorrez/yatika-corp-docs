<?php

namespace App\Http\Controllers;

use App\Exceptions\RoleInUseException;
use App\Exceptions\SystemRoleProtectionException;
use App\Http\Requests\StoreRoleRequest;
use App\Models\Company;
use App\Models\Role;
use App\Services\AuditLogService;
use App\Services\Interfaces\RBACServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class RoleController extends Controller
{
    public function __construct(
        private readonly RBACServiceInterface $rbacService,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json(Role::all());
        }

        return view('roles.index', [
            'roles'     => Role::all(),
            'companies' => Company::where('status', 'active')->get(),
        ]);
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        try {
            $role = $this->rbacService->createRole($request->name, $request->permissions);
            $this->auditLogService->logCreate('Role', $role->id, "Created role '{$role->name}'", ['name' => $role->name, 'permissions' => $role->permissions]);
            return response()->json($role, 201);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $role = $this->rbacService->updateRole($id, $request->only(['name', 'permissions']));

            return response()->json($role);
        } catch (SystemRoleProtectionException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $role = Role::findOrFail($id);
            $roleName = $role->name;
            $this->rbacService->deleteRole($id);
            $this->auditLogService->logDelete('Role', $id, "Deleted role '{$roleName}'", ['name' => $roleName]);
            return response()->json(['message' => 'Role deleted successfully.']);
        } catch (SystemRoleProtectionException $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        } catch (RoleInUseException $e) {
            return response()->json(['error' => $e->getMessage()], 409);
        }
    }
}
