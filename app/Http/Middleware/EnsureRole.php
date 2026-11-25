<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $hasExactRole = $user && in_array($user->role, $roles, true);
        $hasAdminAccess = $user
            && $user->isAdmin()
            && array_intersect($roles, ['admin_hr', 'owner']) !== [];

        if (! $hasExactRole && ! $hasAdminAccess) {
            abort(403, 'Anda tidak punya akses ke halaman ini.');
        }

        return $next($request);
    }
}
