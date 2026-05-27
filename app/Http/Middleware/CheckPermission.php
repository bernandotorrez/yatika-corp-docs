<?php

namespace App\Http\Middleware;

use App\Services\Interfaces\RBACServiceInterface;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function __construct(
        private readonly RBACServiceInterface $rbacService
    ) {}

    /**
     * Handle an incoming request.
     *
     * Usage: middleware('permission:upload') or middleware('permission:view')
     * The origin_code is resolved from the route parameter or request input.
     */
    public function handle(Request $request, Closure $next, string $action): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            return redirect()->route('login');
        }

        // Resolve origin_code from route parameter, request input, or query string
        $originCode = $request->route('origin_code')
            ?? $request->input('origin_code')
            ?? $request->query('origin_code');

        $hasPermission = $this->rbacService->checkPermission($user, $action, $originCode);

        if (!$hasPermission) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Insufficient permissions. You do not have access to perform this action.',
                ], 403);
            }

            abort(403, 'Insufficient permissions. You do not have access to perform this action.');
        }

        return $next($request);
    }
}
