<?php

namespace App\Http\Middleware;

use App\Models\AccessModuleModel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
class CheckRolePermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userAuth = auth()->user();
        if (!$userAuth) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $rolePermissionId = $userAuth->role_permission_id;
        if (!$rolePermissionId) {
            return response()->json(['error' => 'Forbidden'], 403);
        }
        $moduleActionMapping = [
            'create' => 'allow_create',
            'update' => 'allow_update',
            'delete' => 'allow_delete',
            'get' => 'allow_view',
            'get-current' => 'allow_view',
        ];
        $explodeModuleName = explode('.', $request->route()->getName());
        $moduleCode = $explodeModuleName[0] ?? null;
        $moduleAction = $explodeModuleName[1] ?? null;

        $moduleAccess = AccessModuleModel::where('code', $moduleCode)
            ->whereJsonContains('is_enabled', $rolePermissionId)
            ->whereJsonContains($moduleActionMapping[$moduleAction], $rolePermissionId)
            ->first();

        if (!$moduleAccess) {
            return response()->json(['error' => 'Forbidden'], 403);
        }
        return $next($request);
    }
}
