<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RewriteTenantPath
{
    public function handle(Request $request, Closure $next): Response
    {
        $segments = explode('/', trim($request->path(), '/'));

        if (count($segments) < 2 || $segments[0] === '') {
            return $next($request);
        }

        $slug = $segments[0];
        $tenant = Tenant::where('slug', $slug)->where('is_active', true)->first();

        if (! $tenant) {
            return $next($request);
        }

        $uri = '/'.implode('/', array_slice($segments, 1));
        $query = $request->getQueryString();
        if ($query) {
            $uri .= '?'.$query;
        }

        $server = $request->server->all();
        unset($server['REQUEST_URI'], $server['PATH_INFO']);

        $rewritten = Request::create(
            $uri,
            $request->getMethod(),
            $request->all(),
            $request->cookies->all(),
            $request->files->all(),
            $server,
            $request->getContent(),
        );

        $rewritten->attributes->set('tenant_slug', $slug);
        app()->instance('request', $rewritten);

        return $next($rewritten);
    }
}
