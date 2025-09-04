<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleOrPermissionMiddleware
{
    public function handle(Request $request, Closure $next, string $rolesOrPermissions)
    {
        $user = Auth::guard('admin')->user();

        $items = explode('|', $rolesOrPermissions); // يمكن فصل الأدوار أو الصلاحيات باستخدام '|'

        foreach ($items as $item) {
            if ($user && ($user->hasRole($item) || $user->can($item))) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized. You do not have the required role or permission.');
    }
}
