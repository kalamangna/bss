<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        $hasConfiguredPermissions = $user?->role?->permissions()->exists();
        $allowed = $hasConfiguredPermissions
            ? collect($permissions)->contains(fn (string $permission) => $user->role->hasPermission($permission))
            : in_array('domain.manage', $permissions, true);

        if (! $user || ! $user->status || ! $user->role || ! $allowed) {
            abort(403);
        }

        return $next($request);
    }
}