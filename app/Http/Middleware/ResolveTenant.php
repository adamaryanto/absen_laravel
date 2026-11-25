<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->attributes->get('tenant_slug');
        if ($slug) {
            $tenant = Tenant::where('slug', $slug)->where('is_active', true)->first();
            if ($tenant) {
                Tenant::set($tenant->id);

                return $this->finish($request, $next);
            }
        }

        $routeName = $request->route()?->getName();
        $routeTenant = $request->route('tenant');

        if (in_array($routeName, ['tenant.dashboard', 'tenant.enter'], true) && $routeTenant instanceof Tenant) {
            Tenant::set($routeTenant->id);

            return $this->finish($request, $next);
        }

        $user = Auth::user();

        if (! $user) {
            Tenant::set(null);

            return $this->finish($request, $next);
        }

        if ($user->is_platform_admin) {
            $tenantId = $request->session()->get('tenant_id');
            $selected = $tenantId
                ? Tenant::whereKey($tenantId)->where('is_active', true)->first()
                : null;

            if (! $selected) {
                $selected = Tenant::where('is_active', true)->orderBy('id')->first();
            }

            Tenant::set($selected ? (int) $selected->id : 0);

            return $this->finish($request, $next);
        }

        Tenant::set($user->tenant_id ? (int) $user->tenant_id : null);

        return $this->finish($request, $next);
    }

    private function finish(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user) {
            $routeName = $request->route()?->getName();

            foreach (config('permissions.routes', []) as $pattern => $permission) {
                if ($routeName && $request->routeIs($pattern)) {
                    abort_unless(
                        $user->hasPermission($permission),
                        403,
                        'Peran Anda tidak punya akses ke halaman ini.',
                    );

                    break;
                }
            }
        }

        return $next($request);
    }
}
